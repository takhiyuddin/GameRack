<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use App\Models\User;
use App\Models\Wishlist;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GameVaultTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.rawg.key' => '']);
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')->assertOk()->assertSee('GameRack')->assertSee('Elden Ring');
        $this->get('/katalog')->assertOk()->assertSee('Katalog Game')->assertSee('Elden Ring');
        $this->get('/games/elden-ring')->assertOk()->assertSee('FromSoftware');
        $this->get('/explore-rawg')->assertOk()->assertSee('Eksplorasi RAWG');
        $this->get('/tentang-kami')
            ->assertOk()
            ->assertSee('Tentang Kami')
            ->assertSee('25.12.3506')
            ->assertSee('Syifa Eka Pratiwi')
            ->assertSee('https://backloggd.com');
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_authenticated_user_can_view_and_update_profile(): void
    {
        $this->get('/profile')->assertRedirect('/login');

        $user = User::query()->where('email', 'user@gamevault.test')->firstOrFail();

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertSee('Profil Saya')
            ->assertSee($user->name);

        $this->actingAs($user)
            ->put('/profile', [
                'name' => 'Raka Pratama Updated',
                'email' => $user->email,
                'bio' => 'Penggemar RPG dan Soulslike.',
                'avatar_color' => '#5856D6',
            ])
            ->assertRedirect('/profile');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Raka Pratama Updated',
            'bio' => 'Penggemar RPG dan Soulslike.',
            'avatar_color' => '#5856D6',
        ]);
    }

    public function test_regular_user_cannot_access_admin_panel(): void
    {
        $user = User::query()->where('email', 'user@gamevault.test')->firstOrFail();

        $this->actingAs($user)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_user_can_perform_full_wishlist_and_review_crud(): void
    {
        $user = User::query()->where('email', 'user@gamevault.test')->firstOrFail();
        $game = Game::query()->where('slug', 'hades')->firstOrFail();

        // Create Wishlist
        $this->actingAs($user)
            ->post('/wishlist', [
                'game_id' => $game->id,
                'status' => 'want_to_play',
                'priority' => 'high',
                'target_price' => 150000,
                'notes' => 'Beli saat Steam Sale',
            ])
            ->assertRedirect();

        $wishlist = Wishlist::query()
            ->where('user_id', $user->id)
            ->where('game_id', $game->id)
            ->firstOrFail();

        // Read Wishlist
        $this->actingAs($user)
            ->get('/wishlist')
            ->assertOk()
            ->assertSee('Hades');

        // Update Wishlist
        $this->actingAs($user)
            ->put("/wishlist/{$wishlist->id}", [
                'status' => 'playing',
                'priority' => 'medium',
                'target_price' => 120000,
                'notes' => 'Sedang mencoba senjata baru',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('wishlists', [
            'id' => $wishlist->id,
            'status' => 'playing',
            'priority' => 'medium',
        ]);

        // Create Review
        $this->actingAs($user)
            ->post("/games/{$game->slug}/reviews", [
                'rating' => 5,
                'comment' => 'Gameplay roguelike sangat responsif dan memuaskan.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'game_id' => $game->id,
            'rating' => 5,
        ]);

        // Delete Wishlist
        $this->actingAs($user)
            ->delete("/wishlist/{$wishlist->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('wishlists', ['id' => $wishlist->id]);
    }

    public function test_admin_can_access_all_backend_pages_and_run_crud(): void
    {
        $admin = User::query()->where('email', 'admin@gamevault.test')->firstOrFail();
        $genre = Genre::query()->firstOrFail();
        $platform = Platform::query()->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Dashboard Administrator');
        $this->actingAs($admin)->get('/admin/games')->assertOk();
        $this->actingAs($admin)->get('/admin/games/create')->assertOk();
        $this->actingAs($admin)->get('/admin/genres')->assertOk();
        $this->actingAs($admin)->get('/admin/platforms')->assertOk();
        $this->actingAs($admin)->get('/admin/moderation')->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/admin/settings')->assertOk();

        // Create Game
        $this->actingAs($admin)
            ->post('/admin/games', [
                'title' => 'Hollow Knight: Silksong',
                'summary' => 'Petualangan Hornet di kerajaan Pharloom.',
                'description' => 'Sekuel aksi-petualangan 2D buatan Team Cherry.',
                'developer' => 'Team Cherry',
                'publisher' => 'Team Cherry',
                'metacritic' => 94,
                'rating' => 4.8,
                'playtime' => 30,
                'is_published' => '1',
                'genre_ids' => [$genre->id],
                'platform_ids' => [$platform->id],
            ])
            ->assertRedirect('/admin/games');

        $created = Game::query()->where('title', 'Hollow Knight: Silksong')->firstOrFail();

        // Update Game
        $this->actingAs($admin)
            ->put("/admin/games/{$created->id}", [
                'title' => 'Hollow Knight: Silksong Edition',
                'metacritic' => 95,
                'rating' => 4.9,
                'playtime' => 35,
                'is_published' => '1',
                'genre_ids' => [$genre->id],
                'platform_ids' => [$platform->id],
            ])
            ->assertRedirect('/admin/games');

        $this->assertDatabaseHas('games', [
            'id' => $created->id,
            'title' => 'Hollow Knight: Silksong Edition',
            'metacritic' => 95,
        ]);

        // Delete Game
        $this->actingAs($admin)
            ->delete("/admin/games/{$created->id}")
            ->assertRedirect('/admin/games');

        $this->assertDatabaseMissing('games', ['id' => $created->id]);

        // Create Genre & Platform
        $this->actingAs($admin)
            ->post('/admin/genres', [
                'name' => 'Racing',
                'color' => '#FF9500',
                'description' => 'Balapan kendaraan.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('genres', ['slug' => 'racing']);

        $this->actingAs($admin)
            ->post('/admin/platforms', [
                'name' => 'Steam Deck',
                'manufacturer' => 'Valve',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('platforms', ['slug' => 'steam-deck']);

        // Import Game from RAWG preview mode
        $this->actingAs($admin)
            ->post('/admin/games/import-rawg', ['rawg_id' => 3498])
            ->assertRedirect();

        $this->assertDatabaseHas('games', ['rawg_id' => 3498, 'title' => 'Grand Theft Auto V']);

        // Update Settings
        $this->actingAs($admin)
            ->put('/admin/settings', [
                'site_name' => 'GameVault Pro',
                'site_tagline' => 'Katalog Game & Wishlist',
                'rawg_api_key' => '',
                'items_per_page' => 12,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('settings', ['key' => 'site_name', 'value' => 'GameVault Pro']);
    }
}
