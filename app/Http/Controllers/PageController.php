<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use App\Models\Wishlist;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        $team = [
            [
                'name' => "Taqiyuddin 'Afif",
                'nim' => '25.12.3506',
                'role' => 'Registrasi, Login, dan Database',
                'initials' => 'TA',
                'color' => '#007AFF',
            ],
            [
                'name' => 'Wiranata',
                'nim' => '25.12.3508',
                'role' => 'Katalog dan Detail Game',
                'initials' => 'WR',
                'color' => '#5856D6',
            ],
            [
                'name' => 'Arif Priambudi',
                'nim' => '25.12.3527',
                'role' => 'Beranda dan RAWG API',
                'initials' => 'AP',
                'color' => '#0D9488',
            ],
            [
                'name' => 'Nanda Gustika',
                'nim' => '25.12.3497',
                'role' => 'Wishlist dan Profil',
                'initials' => 'NG',
                'color' => '#D97706',
            ],
            [
                'name' => 'Syifa Eka Pratiwi',
                'nim' => '25.12.3535',
                'role' => 'Tentang Kami dan Desain Tampilan',
                'initials' => 'SE',
                'color' => '#AF52DE',
            ],
        ];

        $references = [
            [
                'name' => 'RAWG Video Games Database',
                'url' => 'https://rawg.io',
                'description' => 'Sumber utama data katalog game, rating, Metacritic, platform, dan integrasi REST API.',
            ],
            [
                'name' => 'Backloggd',
                'url' => 'https://backloggd.com',
                'description' => 'Referensi pengelolaan koleksi game, status bermain, wishlist, dan profil pemain.',
            ],
            [
                'name' => 'Steam Store',
                'url' => 'https://store.steampowered.com',
                'description' => 'Referensi struktur katalog, halaman detail game, filter genre, dan ulasan pengguna.',
            ],
        ];

        $stats = [
            'games' => Game::query()->where('is_published', true)->count(),
            'genres' => Genre::query()->count(),
            'platforms' => Platform::query()->count(),
            'wishlists' => Wishlist::query()->count(),
        ];

        return view('pages.about', compact('team', 'references', 'stats'));
    }
}
