<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use App\Services\RawgApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GameController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $source = trim((string) $request->query('source', ''));

        $query = Game::query()
            ->with(['genres', 'platforms'])
            ->withCount(['wishlists', 'reviews'])
            ->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('developer', 'like', "%{$search}%")
                    ->orWhere('publisher', 'like', "%{$search}%");
            });
        }

        if (in_array($source, ['local', 'rawg'], true)) {
            $query->where('source', $source);
        }

        $games = $query->paginate(12)->withQueryString();

        return view('admin.games.index', compact('games', 'search', 'source'));
    }

    public function create(): View
    {
        $genres = Genre::query()->orderBy('name')->get();
        $platforms = Platform::query()->orderBy('name')->get();

        return view('admin.games.form', [
            'game' => new Game(['is_published' => true, 'rating' => 4.0, 'playtime' => 15]),
            'genres' => $genres,
            'platforms' => $platforms,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateGame($request);
        $slugBase = Str::slug($validated['title']);
        $slug = $this->uniqueSlug($slugBase);

        $game = Game::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'summary' => $validated['summary'] ?? null,
            'description' => $validated['description'] ?? null,
            'cover_image' => ($validated['cover_image'] ?? null) ?: '/images/covers/default-cover.svg',
            'release_date' => $validated['release_date'] ?? null,
            'metacritic' => $validated['metacritic'] ?? null,
            'rating' => $validated['rating'] ?? 0,
            'playtime' => $validated['playtime'] ?? 0,
            'developer' => $validated['developer'] ?? null,
            'publisher' => $validated['publisher'] ?? null,
            'esrb_rating' => $validated['esrb_rating'] ?? null,
            'website_url' => $validated['website_url'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published', true),
            'source' => 'local',
            'created_by' => $request->user()->id,
        ]);

        $game->genres()->sync($validated['genre_ids'] ?? []);
        $game->platforms()->sync($validated['platform_ids'] ?? []);

        return redirect()->route('admin.games.index')
            ->with('success', "Game \"{$game->title}\" berhasil ditambahkan ke katalog.");
    }

    public function edit(Game $game): View
    {
        $game->load(['genres', 'platforms']);
        $genres = Genre::query()->orderBy('name')->get();
        $platforms = Platform::query()->orderBy('name')->get();

        return view('admin.games.form', [
            'game' => $game,
            'genres' => $genres,
            'platforms' => $platforms,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Game $game): RedirectResponse
    {
        $validated = $this->validateGame($request);

        $game->update([
            'title' => $validated['title'],
            'summary' => $validated['summary'] ?? null,
            'description' => $validated['description'] ?? null,
            'cover_image' => ($validated['cover_image'] ?? null) ?: $game->cover_image,
            'release_date' => $validated['release_date'] ?? null,
            'metacritic' => $validated['metacritic'] ?? null,
            'rating' => $validated['rating'] ?? 0,
            'playtime' => $validated['playtime'] ?? 0,
            'developer' => $validated['developer'] ?? null,
            'publisher' => $validated['publisher'] ?? null,
            'esrb_rating' => $validated['esrb_rating'] ?? null,
            'website_url' => $validated['website_url'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
        ]);

        $game->genres()->sync($validated['genre_ids'] ?? []);
        $game->platforms()->sync($validated['platform_ids'] ?? []);

        return redirect()->route('admin.games.index')
            ->with('success', "Perubahan pada \"{$game->title}\" berhasil disimpan.");
    }

    public function destroy(Game $game): RedirectResponse
    {
        $title = $game->title;
        $game->delete();

        return redirect()->route('admin.games.index')
            ->with('success', "Game \"{$title}\" telah dihapus dari katalog.");
    }

    public function importRawg(Request $request, RawgApiService $rawg): RedirectResponse
    {
        $validated = $request->validate([
            'rawg_id' => ['required', 'integer', 'min:1'],
        ]);

        $game = $rawg->importGameByRawgId((int) $validated['rawg_id'], $request->user()->id);

        if (! $game) {
            return back()->with('error', 'Gagal mengimpor game dari RAWG API. Pastikan ID valid atau API Key aktif.');
        }

        return back()->with('success', "Game \"{$game->title}\" berhasil diimpor dari RAWG API ke katalog lokal.");
    }

    private function validateGame(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'summary' => ['nullable', 'string', 'max:320'],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'string', 'max:500'],
            'release_date' => ['nullable', 'date'],
            'metacritic' => ['nullable', 'integer', 'min:0', 'max:100'],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'playtime' => ['nullable', 'integer', 'min:0', 'max:2000'],
            'developer' => ['nullable', 'string', 'max:150'],
            'publisher' => ['nullable', 'string', 'max:150'],
            'esrb_rating' => ['nullable', 'string', 'max:60'],
            'website_url' => ['nullable', 'url', 'max:300'],
            'genre_ids' => ['nullable', 'array'],
            'genre_ids.*' => ['integer', 'exists:genres,id'],
            'platform_ids' => ['nullable', 'array'],
            'platform_ids.*' => ['integer', 'exists:platforms,id'],
        ]);
    }

    private function uniqueSlug(string $base): string
    {
        $slug = $base !== '' ? $base : 'game';
        $i = 1;
        while (Game::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
