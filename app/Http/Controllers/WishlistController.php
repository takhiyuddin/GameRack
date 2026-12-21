<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Wishlist;
use App\Services\RawgApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', ''));
        $priority = trim((string) $request->query('priority', ''));

        $baseQuery = $request->user()->wishlists();
        $counts = [
            'all' => (clone $baseQuery)->count(),
            'want_to_play' => (clone $baseQuery)->where('status', 'want_to_play')->count(),
            'playing' => (clone $baseQuery)->where('status', 'playing')->count(),
            'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
            'on_hold' => (clone $baseQuery)->where('status', 'on_hold')->count(),
        ];

        $query = $request->user()
            ->wishlists()
            ->with(['game.genres', 'game.platforms'])
            ->latest();

        if ($status !== '' && array_key_exists($status, Wishlist::STATUSES)) {
            $query->where('status', $status);
        }

        if ($priority !== '' && array_key_exists($priority, Wishlist::PRIORITIES)) {
            $query->where('priority', $priority);
        }

        $wishlists = $query->paginate(8)->withQueryString();

        return view('wishlist.index', compact('wishlists', 'counts', 'status', 'priority'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'game_id' => ['required', 'exists:games,id'],
            'status' => ['nullable', Rule::in(array_keys(Wishlist::STATUSES))],
            'priority' => ['nullable', Rule::in(array_keys(Wishlist::PRIORITIES))],
            'target_price' => ['nullable', 'integer', 'min:0', 'max:50000000'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        Wishlist::query()->updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'game_id' => $validated['game_id'],
            ],
            [
                'status' => $validated['status'] ?? 'want_to_play',
                'priority' => $validated['priority'] ?? 'medium',
                'target_price' => $validated['target_price'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ],
        );

        return back()->with('success', 'Game berhasil ditambahkan ke Wishlist Anda.');
    }

    public function storeFromRawg(Request $request, RawgApiService $rawg): RedirectResponse
    {
        $validated = $request->validate([
            'rawg_id' => ['required', 'integer', 'min:1'],
        ]);

        $game = Game::query()->where('rawg_id', $validated['rawg_id'])->first();

        if (! $game) {
            $game = $rawg->importGameByRawgId((int) $validated['rawg_id'], $request->user()->id);
        }

        if (! $game) {
            return back()->with('error', 'Gagal mengambil detail game dari RAWG API.');
        }

        Wishlist::query()->firstOrCreate(
            [
                'user_id' => $request->user()->id,
                'game_id' => $game->id,
            ],
            [
                'status' => 'want_to_play',
                'priority' => 'medium',
            ],
        );

        return redirect()->route('wishlist.index')
            ->with('success', "{$game->title} disinkronkan dari RAWG dan ditambahkan ke Wishlist.");
    }

    public function update(Request $request, Wishlist $wishlist): RedirectResponse
    {
        if ($wishlist->user_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Wishlist::STATUSES))],
            'priority' => ['required', Rule::in(array_keys(Wishlist::PRIORITIES))],
            'target_price' => ['nullable', 'integer', 'min:0', 'max:50000000'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $wishlist->update($validated);

        return back()->with('success', 'Perubahan wishlist berhasil disimpan.');
    }

    public function destroy(Request $request, Wishlist $wishlist): RedirectResponse
    {
        if ($wishlist->user_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            abort(403);
        }

        $title = $wishlist->game?->title ?? 'Game';
        $wishlist->delete();

        return back()->with('success', "{$title} dihapus dari Wishlist.");
    }
}
