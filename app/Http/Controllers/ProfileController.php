<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public const AVATAR_COLORS = [
        '#007AFF' => 'Biru',
        '#5856D6' => 'Indigo',
        '#0D9488' => 'Teal',
        '#28A745' => 'Hijau',
        '#D97706' => 'Amber',
        '#D92D20' => 'Merah',
        '#AF52DE' => 'Ungu',
        '#18181B' => 'Grafit',
    ];

    public function edit(Request $request): View
    {
        $user = $request->user();

        $wishlistStats = [
            'total' => $user->wishlists()->count(),
            'want_to_play' => $user->wishlists()->where('status', 'want_to_play')->count(),
            'playing' => $user->wishlists()->where('status', 'playing')->count(),
            'completed' => $user->wishlists()->where('status', 'completed')->count(),
            'reviews' => $user->reviews()->count(),
        ];

        $recentWishlists = $user->wishlists()
            ->with('game')
            ->latest()
            ->limit(4)
            ->get();

        $recentReviews = $user->reviews()
            ->with('game')
            ->latest()
            ->limit(3)
            ->get();

        $avatarColors = self::AVATAR_COLORS;

        return view('profile.edit', compact(
            'user',
            'wishlistStats',
            'recentWishlists',
            'recentReviews',
            'avatarColors',
        ));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'bio' => ['nullable', 'string', 'max:500'],
            'avatar_color' => ['nullable', 'string', Rule::in(array_keys(self::AVATAR_COLORS))],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'bio' => $validated['bio'] ?? null,
            'avatar_color' => $validated['avatar_color'] ?? $user->avatar_color ?? '#007AFF',
        ]);

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('profile.edit')->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
