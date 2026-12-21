<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModerationController extends Controller
{
    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', ''));

        $wishlistsQuery = Wishlist::query()->with(['user', 'game'])->latest();
        if ($status !== '' && array_key_exists($status, Wishlist::STATUSES)) {
            $wishlistsQuery->where('status', $status);
        }

        $wishlists = $wishlistsQuery->paginate(12, ['*'], 'wishlists_page')->withQueryString();
        $reviews = Review::query()->with(['user', 'game'])->latest()->paginate(10, ['*'], 'reviews_page')->withQueryString();

        return view('admin.moderation.index', compact('wishlists', 'reviews', 'status'));
    }

    public function destroyWishlist(Wishlist $wishlist): RedirectResponse
    {
        $wishlist->delete();

        return back()->with('success', 'Entri wishlist pengguna berhasil dihapus.');
    }

    public function toggleReview(Review $review): RedirectResponse
    {
        $review->update(['is_approved' => ! $review->is_approved]);

        $state = $review->is_approved ? 'ditampilkan' : 'disembunyikan';

        return back()->with('success', "Ulasan pengguna berhasil {$state}.");
    }

    public function destroyReview(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Ulasan pengguna berhasil dihapus permanen.');
    }
}
