<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use App\Services\RawgApiService;
use App\Services\TranslationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function home(Request $request, RawgApiService $rawg, TranslationService $translator): View
    {
        $isGuest = ! $request->user();
        $isGuest2026View = false;

        if ($isGuest) {
            if (Game::query()->where('is_published', true)->whereYear('release_date', 2026)->count() < 6 && $rawg->hasApiKey()) {
                $rawg->syncPopularGamesForYear(2026, 12);
            }
            $isGuest2026View = Game::query()->where('is_published', true)->whereYear('release_date', 2026)->exists();
        }

        $featuredGame = Game::query()
            ->where('is_published', true)
            ->when($isGuest2026View, fn ($q) => $q->whereYear('release_date', 2026))
            ->with(['genres', 'platforms'])
            ->orderByDesc('is_featured')
            ->orderByDesc('metacritic')
            ->orderByDesc('rating')
            ->first();

        if ($featuredGame && $featuredGame->source === 'rawg' && empty($featuredGame->summary_id)) {
            $rawg->enrichGameIfNeeded($featuredGame);
            $featuredGame->refresh();
            $translator->translateGameIfNeeded($featuredGame);
            $featuredGame->refresh();
        }

        $popularGames = Game::query()
            ->where('is_published', true)
            ->when($isGuest2026View, fn ($q) => $q->whereYear('release_date', 2026))
            ->with(['genres', 'platforms'])
            ->withCount(['wishlists', 'reviews'])
            ->orderByDesc('is_featured')
            ->orderByDesc('metacritic')
            ->orderByDesc('rating')
            ->limit(8)
            ->get();

        $latestGames = Game::query()
            ->where('is_published', true)
            ->with(['genres', 'platforms'])
            ->withCount(['wishlists', 'reviews'])
            ->orderByDesc('release_date')
            ->orderByDesc('created_at')
            ->limit(4)
            ->get();

        $genres = Genre::query()
            ->withCount('games')
            ->orderByDesc('games_count')
            ->limit(10)
            ->get();

        $stats = [
            'games' => Game::query()->where('is_published', true)->count(),
            'genres' => Genre::query()->count(),
            'platforms' => Platform::query()->count(),
            'wishlists' => \App\Models\Wishlist::query()->count(),
        ];

        $userWishlistIds = $request->user()
            ? $request->user()->wishlists()->pluck('game_id')->all()
            : [];

        return view('home', compact(
            'featuredGame',
            'popularGames',
            'latestGames',
            'genres',
            'stats',
            'userWishlistIds',
            'isGuest2026View',
        ));
    }

    public function index(Request $request, RawgApiService $rawg, TranslationService $translator): View
    {
        $search = trim((string) $request->query('q', ''));
        $genreSlug = trim((string) $request->query('genre', ''));
        $platformSlug = trim((string) $request->query('platform', ''));
        $sort = (string) $request->query('sort', 'featured');

        $isGuest = ! $request->user();
        $isGuest2026View = false;

        if ($isGuest) {
            if (Game::query()->where('is_published', true)->whereYear('release_date', 2026)->count() < 6 && $rawg->hasApiKey()) {
                $rawg->syncPopularGamesForYear(2026, 12);
            }
            $isGuest2026View = Game::query()->where('is_published', true)->whereYear('release_date', 2026)->exists();
        }

        $query = Game::query()
            ->where('is_published', true)
            ->when($isGuest2026View, fn ($q) => $q->whereYear('release_date', 2026))
            ->with(['genres', 'platforms'])
            ->withCount(['wishlists', 'reviews']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('developer', 'like', "%{$search}%")
                    ->orWhere('publisher', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%");
            });
        }

        if ($genreSlug !== '') {
            $query->whereHas('genres', fn ($q) => $q->where('slug', $genreSlug));
        }

        if ($platformSlug !== '') {
            $query->whereHas('platforms', fn ($q) => $q->where('slug', $platformSlug));
        }

        match ($sort) {
            'metacritic' => $query->orderByDesc('metacritic')->orderByDesc('rating'),
            'rating' => $query->orderByDesc('rating')->orderByDesc('metacritic'),
            'latest', 'newest' => $query->orderByDesc('release_date'),
            'popular' => $query->orderByDesc('wishlists_count')->orderByDesc('rating'),
            default => $isGuest2026View
                ? $query->orderByDesc('is_featured')->orderByDesc('rating')->orderByDesc('metacritic')->orderByDesc('release_date')
                : $query->orderByDesc('is_featured')->orderByDesc('metacritic')->orderByDesc('created_at'),
        };

        $games = $query->paginate(12)->withQueryString();
        $featuredGame = ($search === '' && $genreSlug === '' && $platformSlug === '')
            ? Game::query()
                ->where('is_published', true)
                ->when($isGuest2026View, fn ($q) => $q->whereYear('release_date', 2026))
                ->with(['genres', 'platforms'])
                ->orderByDesc('is_featured')
                ->orderByDesc('metacritic')
                ->orderByDesc('rating')
                ->first()
            : null;

        if ($featuredGame && $featuredGame->source === 'rawg' && empty($featuredGame->summary_id)) {
            $rawg->enrichGameIfNeeded($featuredGame);
            $featuredGame->refresh();
            $translator->translateGameIfNeeded($featuredGame);
            $featuredGame->refresh();
        }

        $genres = Genre::query()->withCount('games')->orderBy('name')->get();
        $platforms = Platform::query()->withCount('games')->orderBy('name')->get();

        $userWishlistIds = $request->user()
            ? $request->user()->wishlists()->pluck('game_id')->all()
            : [];

        return view('catalog.index', compact(
            'games',
            'featuredGame',
            'genres',
            'platforms',
            'userWishlistIds',
            'search',
            'genreSlug',
            'platformSlug',
            'sort',
            'isGuest2026View',
        ));
    }

    public function show(Request $request, Game $game, RawgApiService $rawg, TranslationService $translator): View
    {
        if (! $game->is_published && (! $request->user() || ! $request->user()->isAdmin())) {
            abort(404);
        }

        $rawg->enrichGameIfNeeded($game);
        $game->refresh();

        $translator->translateGameIfNeeded($game);
        $game->refresh();

        $game->load([
            'genres',
            'platforms',
            'reviews' => fn ($q) => $q->where('is_approved', true)->with('user')->latest(),
        ])->loadCount('wishlists');

        $wishlistItem = $request->user()
            ? $request->user()->wishlists()->where('game_id', $game->id)->first()
            : null;

        $userReview = $request->user()
            ? $request->user()->reviews()->where('game_id', $game->id)->first()
            : null;

        $relatedGames = Game::query()
            ->where('is_published', true)
            ->where('id', '!=', $game->id)
            ->whereHas('genres', fn ($q) => $q->whereIn('genres.id', $game->genres->pluck('id')))
            ->with(['genres'])
            ->limit(4)
            ->get();

        return view('catalog.show', compact('game', 'wishlistItem', 'userReview', 'relatedGames'));
    }

    public function exploreRawg(Request $request, RawgApiService $rawg): View
    {
        $search = trim((string) $request->query('q', ''));
        $genre = trim((string) $request->query('genre', ''));
        $ordering = (string) $request->query('ordering', '-metacritic');
        $page = max(1, (int) $request->query('page', 1));

        $response = $rawg->searchGames([
            'search' => $search,
            'genres' => $genre,
            'ordering' => $ordering,
            'page' => $page,
            'page_size' => 12,
        ]);

        $localByRawgId = Game::query()
            ->whereNotNull('rawg_id')
            ->pluck('slug', 'rawg_id')
            ->all();

        $genres = Genre::query()->orderBy('name')->get();

        return view('catalog.explore-rawg', [
            'results' => $response['results'],
            'mode' => $response['mode'],
            'totalCount' => $response['count'],
            'hasNext' => ! empty($response['next']),
            'hasPrev' => ! empty($response['previous']) && $page > 1,
            'errorMessage' => $response['error'],
            'hasApiKey' => $rawg->hasApiKey(),
            'localByRawgId' => $localByRawgId,
            'genres' => $genres,
            'search' => $search,
            'genre' => $genre,
            'ordering' => $ordering,
            'page' => $page,
        ]);
    }
}
