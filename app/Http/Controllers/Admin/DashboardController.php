<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApiSyncLog;
use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use App\Models\Review;
use App\Models\User;
use App\Models\Wishlist;
use App\Services\RawgApiService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(RawgApiService $rawg): View
    {
        $stats = [
            'games' => Game::query()->count(),
            'published_games' => Game::query()->where('is_published', true)->count(),
            'rawg_games' => Game::query()->where('source', 'rawg')->count(),
            'wishlists' => Wishlist::query()->count(),
            'genres' => Genre::query()->count(),
            'platforms' => Platform::query()->count(),
            'users' => User::query()->count(),
            'reviews' => Review::query()->count(),
        ];

        $topWishlisted = Game::query()
            ->withCount('wishlists')
            ->with('genres')
            ->orderByDesc('wishlists_count')
            ->orderByDesc('metacritic')
            ->limit(6)
            ->get();

        $recentSyncLogs = ApiSyncLog::query()
            ->with('user')
            ->latest()
            ->limit(6)
            ->get();

        $recentReviews = Review::query()
            ->with(['user', 'game'])
            ->latest()
            ->limit(5)
            ->get();

        $hasRawgKey = $rawg->hasApiKey();

        return view('admin.dashboard', compact(
            'stats',
            'topWishlisted',
            'recentSyncLogs',
            'recentReviews',
            'hasRawgKey',
        ));
    }
}
