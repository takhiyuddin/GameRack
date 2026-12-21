<?php

namespace Database\Seeders;

use App\Models\ApiSyncLog;
use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use App\Models\Review;
use App\Models\Setting;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@gamevault.test'],
            [
                'name' => 'Administrator GameVault',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
                'avatar_color' => '#007AFF',
                'bio' => 'Pengelola utama katalog game dan integrasi RAWG API.',
            ],
        );

        $member = User::query()->updateOrCreate(
            ['email' => 'user@gamevault.test'],
            [
                'name' => 'Raka Pratama',
                'password' => Hash::make('user12345'),
                'role' => 'user',
                'avatar_color' => '#5856D6',
                'bio' => 'Penggemar RPG, Action-Adventure, dan game indie.',
            ],
        );

        $member2 = User::query()->updateOrCreate(
            ['email' => 'nadia@gamevault.test'],
            [
                'name' => 'Nadia Kusuma',
                'password' => Hash::make('user12345'),
                'role' => 'user',
                'avatar_color' => '#34C759',
                'bio' => 'Kolektor game strategi dan simulasi.',
            ],
        );

        $genresData = [
            ['rawg_id' => 4, 'name' => 'Action', 'slug' => 'action', 'color' => '#FF3B30', 'description' => 'Permainan bertempo cepat yang menekankan refleks dan koordinasi.'],
            ['rawg_id' => 3, 'name' => 'Adventure', 'slug' => 'adventure', 'color' => '#007AFF', 'description' => 'Eksplorasi dunia luas dengan fokus cerita dan teka-teki.'],
            ['rawg_id' => 5, 'name' => 'RPG', 'slug' => 'role-playing-games-rpg', 'color' => '#5856D6', 'description' => 'Pengembangan karakter mendalam dan alur cerita bercabang.'],
            ['rawg_id' => 10, 'name' => 'Strategy', 'slug' => 'strategy', 'color' => '#34C759', 'description' => 'Perencanaan taktis dan manajemen sumber daya.'],
            ['rawg_id' => 51, 'name' => 'Indie', 'slug' => 'indie', 'color' => '#FF9500', 'description' => 'Karya kreatif dari studio pengembang independen.'],
            ['rawg_id' => 7, 'name' => 'Puzzle', 'slug' => 'puzzle', 'color' => '#00C7BE', 'description' => 'Tantangan logika dan pemecahan masalah kreatif.'],
            ['rawg_id' => 2, 'name' => 'Shooter', 'slug' => 'shooter', 'color' => '#FF2D55', 'description' => 'Aksi tembak-menembak sudut pandang orang pertama maupun ketiga.'],
            ['rawg_id' => 14, 'name' => 'Simulation', 'slug' => 'simulation', 'color' => '#AF52DE', 'description' => 'Simulasi aktivitas dunia nyata maupun manajemen sistem.'],
        ];

        $genres = [];
        foreach ($genresData as $g) {
            $genres[$g['slug']] = Genre::query()->updateOrCreate(['slug' => $g['slug']], $g);
        }

        $platformsData = [
            ['rawg_id' => 4, 'name' => 'PC', 'slug' => 'pc', 'manufacturer' => 'Windows / Steam'],
            ['rawg_id' => 5, 'name' => 'macOS', 'slug' => 'macos', 'manufacturer' => 'Apple'],
            ['rawg_id' => 187, 'name' => 'PlayStation 5', 'slug' => 'playstation5', 'manufacturer' => 'Sony Interactive Entertainment'],
            ['rawg_id' => 186, 'name' => 'Xbox Series S/X', 'slug' => 'xbox-series-x', 'manufacturer' => 'Microsoft'],
            ['rawg_id' => 7, 'name' => 'Nintendo Switch', 'slug' => 'nintendo-switch', 'manufacturer' => 'Nintendo'],
            ['rawg_id' => 18, 'name' => 'PlayStation 4', 'slug' => 'playstation4', 'manufacturer' => 'Sony Interactive Entertainment'],
        ];

        $platforms = [];
        foreach ($platformsData as $p) {
            $platforms[$p['slug']] = Platform::query()->updateOrCreate(['slug' => $p['slug']], $p);
        }

        $gamesData = [
            [
                'rawg_id' => 326243,
                'title' => 'Elden Ring',
                'slug' => 'elden-ring',
                'summary' => 'Action RPG dunia terbuka karya FromSoftware dengan eksplorasi bebas di Lands Between.',
                'description' => 'Bangkitlah, Tarnished, dan tuntunlah dirimu oleh anugerah untuk menguasai kekuatan Elden Ring serta menjadi Elden Lord di Lands Between. Dunia luas yang terhubung mulus antara dataran terbuka dan dungeon kompleks penuh misteri.',
                'cover_image' => 'https://media.rawg.io/media/games/b29/b294fdd866dcdb643e7bab370a552855.jpg',
                'release_date' => '2022-02-25',
                'metacritic' => 96,
                'rating' => 4.41,
                'playtime' => 68,
                'developer' => 'FromSoftware',
                'publisher' => 'Bandai Namco Entertainment',
                'esrb_rating' => 'Mature',
                'website_url' => null,
                'is_featured' => true,
                'source' => 'rawg',
                'genres' => ['role-playing-games-rpg', 'action'],
                'platforms' => ['pc', 'playstation5', 'xbox-series-x'],
            ],
            [
                'rawg_id' => 3328,
                'title' => 'The Witcher 3: Wild Hunt',
                'slug' => 'the-witcher-3-wild-hunt',
                'summary' => 'Petualangan epik Geralt of Rivia mencari Ciri di dunia fantasi gelap yang kaya narasi.',
                'description' => 'Sebagai pemburu monster bayaran, Anda menjelajahi benua luas yang dilanda perang untuk menemukan Child of Prophecy. Setiap keputusan membawa konsekuensi nyata terhadap karakter dan wilayah di sekitar Anda.',
                'cover_image' => 'https://media.rawg.io/media/games/618/618c2031a07bbff6b4f611f10b6bcdbc.jpg',
                'release_date' => '2015-05-18',
                'metacritic' => 92,
                'rating' => 4.65,
                'playtime' => 46,
                'developer' => 'CD PROJEKT RED',
                'publisher' => 'CD PROJEKT RED',
                'esrb_rating' => 'Mature',
                'website_url' => null,
                'is_featured' => true,
                'source' => 'rawg',
                'genres' => ['role-playing-games-rpg', 'action', 'adventure'],
                'platforms' => ['pc', 'playstation5', 'nintendo-switch'],
            ],
            [
                'rawg_id' => 28,
                'title' => 'Red Dead Redemption 2',
                'slug' => 'red-dead-redemption-2',
                'summary' => 'Kisah sinematik Arthur Morgan dan geng Van der Linde di penghujung era Wild West.',
                'description' => 'Amerika, 1899. Akhir dari era koboi telah dimulai. Setelah perampokan di Blackwater gagal, Arthur Morgan dan geng Van der Linde terpaksa melarikan diri melintasi jantung Amerika yang keras.',
                'cover_image' => 'https://media.rawg.io/media/games/511/5118aff5091cb3efec399c808f8c598f.jpg',
                'release_date' => '2018-10-26',
                'metacritic' => 96,
                'rating' => 4.59,
                'playtime' => 52,
                'developer' => 'Rockstar Games',
                'publisher' => 'Rockstar Games',
                'esrb_rating' => 'Mature',
                'website_url' => null,
                'is_featured' => true,
                'source' => 'rawg',
                'genres' => ['action', 'adventure'],
                'platforms' => ['pc', 'playstation4', 'xbox-series-x'],
            ],
            [
                'rawg_id' => 22511,
                'title' => 'The Legend of Zelda: Breath of the Wild',
                'slug' => 'the-legend-of-zelda-breath-of-the-wild',
                'summary' => 'Eksplorasi Hyrule tanpa batas dengan sistem fisika interaktif dan ratusan shrine.',
                'description' => 'Masuki dunia penemuan, eksplorasi, dan petualangan di The Legend of Zelda: Breath of the Wild. Jelajahi padang rumput, hutan, dan puncak gunung untuk mengungkap nasib kerajaan Hyrule.',
                'cover_image' => 'https://media.rawg.io/media/games/cc1/cc196a5ad763955d6532cdba236f730c.jpg',
                'release_date' => '2017-03-03',
                'metacritic' => 97,
                'rating' => 4.56,
                'playtime' => 45,
                'developer' => 'Nintendo EPD',
                'publisher' => 'Nintendo',
                'esrb_rating' => 'Everyone 10+',
                'website_url' => null,
                'is_featured' => false,
                'source' => 'rawg',
                'genres' => ['adventure', 'action'],
                'platforms' => ['nintendo-switch'],
            ],
            [
                'rawg_id' => 41494,
                'title' => 'Cyberpunk 2077',
                'slug' => 'cyberpunk-2077',
                'summary' => 'Action RPG futuristik di metropolis Night City dengan kustomisasi karakter mendalam.',
                'description' => 'Bermainlah sebagai V, tentara bayaran siber yang mengejar implan unik kunci keabadian. Kustomisasi cyberware, keahlian, dan gaya bermain Anda sembari menjelajahi kota megapolitan yang hidup.',
                'cover_image' => 'https://media.rawg.io/media/games/26d/26d4437715bee60138dab4a7c8c59c92.jpg',
                'release_date' => '2020-12-10',
                'metacritic' => 86,
                'rating' => 4.21,
                'playtime' => 34,
                'developer' => 'CD PROJEKT RED',
                'publisher' => 'CD PROJEKT RED',
                'esrb_rating' => 'Mature',
                'website_url' => null,
                'is_featured' => false,
                'source' => 'rawg',
                'genres' => ['role-playing-games-rpg', 'action', 'shooter'],
                'platforms' => ['pc', 'playstation5', 'xbox-series-x'],
            ],
            [
                'rawg_id' => 58175,
                'title' => 'God of War',
                'slug' => 'god-of-war',
                'summary' => 'Perjalanan Kratos dan Atreus melintasi dunia mitologi Nordik.',
                'description' => 'Meninggalkan dendamnya terhadap para dewa Olympus, Kratos kini hidup di alam para dewa dan monster Nordik. Di dunia yang kejam ini, ia harus bertahan hidup dan mengajari putranya cara yang sama.',
                'cover_image' => 'https://media.rawg.io/media/games/4be/4be6a6ad0364751a96229c56bf69be59.jpg',
                'release_date' => '2018-04-20',
                'metacritic' => 94,
                'rating' => 4.57,
                'playtime' => 22,
                'developer' => 'Santa Monica Studio',
                'publisher' => 'Sony Interactive Entertainment',
                'esrb_rating' => 'Mature',
                'website_url' => null,
                'is_featured' => false,
                'source' => 'rawg',
                'genres' => ['action', 'adventure'],
                'platforms' => ['pc', 'playstation4', 'playstation5'],
            ],
            [
                'rawg_id' => 4200,
                'title' => 'Portal 2',
                'slug' => 'portal-2',
                'summary' => 'Teka-teki fisika ruang dan portal jenius dengan humor tajam dari Valve.',
                'description' => 'Portal 2 memperluas formula pemenang penghargaan dengan karakter baru, ruang uji coba yang lebih kompleks, mekanik gel fisika, serta mode kooperatif dua pemain.',
                'cover_image' => 'https://media.rawg.io/media/games/2ba/2bac0e87cf45e5b508f227d281c9252a.jpg',
                'release_date' => '2011-04-18',
                'metacritic' => 95,
                'rating' => 4.61,
                'playtime' => 11,
                'developer' => 'Valve Software',
                'publisher' => 'Valve',
                'esrb_rating' => 'Everyone 10+',
                'website_url' => null,
                'is_featured' => false,
                'source' => 'rawg',
                'genres' => ['puzzle', 'shooter'],
                'platforms' => ['pc', 'macos'],
            ],
            [
                'rawg_id' => 274755,
                'title' => 'Hades',
                'slug' => 'hades',
                'summary' => 'Roguelike action cepat dari Supergiant Games untuk melarikan diri dari Dunia Bawah.',
                'description' => 'Tantang dewa kematian saat Anda menebas jalan keluar dari Dunia Bawah mitologi Yunani. Kombinasikan berkah dari para dewa Olympus untuk menciptakan ribuan gaya bertarung unik.',
                'cover_image' => 'https://cdn.akamai.steamstatic.com/steam/apps/1145360/capsule_616x353.jpg',
                'release_date' => '2020-09-17',
                'metacritic' => 93,
                'rating' => 4.49,
                'playtime' => 24,
                'developer' => 'Supergiant Games',
                'publisher' => 'Supergiant Games',
                'esrb_rating' => 'Teen',
                'website_url' => null,
                'is_featured' => false,
                'source' => 'local',
                'genres' => ['indie', 'action', 'role-playing-games-rpg'],
                'platforms' => ['pc', 'macos', 'nintendo-switch', 'playstation5'],
            ],
            [
                'rawg_id' => 654,
                'title' => 'Stardew Valley',
                'slug' => 'stardew-valley',
                'summary' => 'Simulasi bertani dan kehidupan desa yang menenangkan dengan kebebasan penuh.',
                'description' => 'Anda mewarisi lahan pertanian tua milik kakek di Stardew Valley. Berbekal peralatan sederhana dan sedikit koin, mulailah hidup baru bertani, menambang, memancing, dan berteman dengan warga desa.',
                'cover_image' => 'https://cdn.akamai.steamstatic.com/steam/apps/413150/capsule_616x353.jpg',
                'release_date' => '2016-02-26',
                'metacritic' => 89,
                'rating' => 4.44,
                'playtime' => 58,
                'developer' => 'ConcernedApe',
                'publisher' => 'ConcernedApe',
                'esrb_rating' => 'Everyone 10+',
                'website_url' => null,
                'is_featured' => false,
                'source' => 'local',
                'genres' => ['simulation', 'indie', 'role-playing-games-rpg'],
                'platforms' => ['pc', 'macos', 'nintendo-switch'],
            ],
            [
                'rawg_id' => 10213,
                'title' => 'Civilization VI',
                'slug' => 'civilization-vi',
                'summary' => 'Bangun peradaban dari Zaman Batu hingga Era Informasi dalam strategi berbasis giliran.',
                'description' => 'Sid Meier\'s Civilization VI menghadirkan cara baru berinteraksi dengan dunia: kota berkembang secara fisik di peta, riset teknologi dan budaya membuka potensi baru, serta diplomasi pemimpin dunia yang dinamis.',
                'cover_image' => 'https://cdn.akamai.steamstatic.com/steam/apps/289070/capsule_616x353.jpg',
                'release_date' => '2016-10-21',
                'metacritic' => 88,
                'rating' => 4.18,
                'playtime' => 41,
                'developer' => 'Firaxis Games',
                'publisher' => '2K Games',
                'esrb_rating' => 'Everyone 10+',
                'website_url' => null,
                'is_featured' => false,
                'source' => 'local',
                'genres' => ['strategy', 'simulation'],
                'platforms' => ['pc', 'macos', 'nintendo-switch'],
            ],
        ];

        $seededGames = [];
        foreach ($gamesData as $item) {
            $genreSlugs = $item['genres'];
            $platformSlugs = $item['platforms'];
            unset($item['genres'], $item['platforms']);

            $game = Game::query()->updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, [
                    'is_published' => true,
                    'created_by' => $admin->id,
                ]),
            );

            $game->genres()->sync(collect($genreSlugs)->map(fn ($s) => $genres[$s]->id)->all());
            $game->platforms()->sync(collect($platformSlugs)->map(fn ($s) => $platforms[$s]->id)->all());
            $seededGames[$item['slug']] = $game;
        }

        Wishlist::query()->updateOrCreate(
            ['user_id' => $member->id, 'game_id' => $seededGames['elden-ring']->id],
            ['status' => 'playing', 'priority' => 'high', 'target_price' => 499000, 'notes' => 'Fokus eksplorasi Caelid dan persiapkan build katana.'],
        );
        Wishlist::query()->updateOrCreate(
            ['user_id' => $member->id, 'game_id' => $seededGames['cyberpunk-2077']->id],
            ['status' => 'want_to_play', 'priority' => 'medium', 'target_price' => 350000, 'notes' => 'Tunggu diskon musim dingin termasuk DLC Phantom Liberty.'],
        );
        Wishlist::query()->updateOrCreate(
            ['user_id' => $member->id, 'game_id' => $seededGames['the-witcher-3-wild-hunt']->id],
            ['status' => 'completed', 'priority' => 'low', 'target_price' => 180000, 'notes' => 'Sudah tamat cerita utama beserta ekspansi Blood and Wine.'],
        );
        Wishlist::query()->updateOrCreate(
            ['user_id' => $member2->id, 'game_id' => $seededGames['stardew-valley']->id],
            ['status' => 'playing', 'priority' => 'high', 'target_price' => 115000, 'notes' => 'Target menyelesaikan Community Center di tahun pertama.'],
        );
        Wishlist::query()->updateOrCreate(
            ['user_id' => $member2->id, 'game_id' => $seededGames['civilization-vi']->id],
            ['status' => 'want_to_play', 'priority' => 'medium', 'target_price' => 220000, 'notes' => 'Cocok dimainkan saat akhir pekan di MacBook.'],
        );

        Review::query()->updateOrCreate(
            ['user_id' => $member->id, 'game_id' => $seededGames['elden-ring']->id],
            ['rating' => 5, 'comment' => 'Desain dunia terbuka terbaik yang pernah saya mainkan. Setiap sudut menyimpan rahasia dan bos yang berkesan.', 'is_approved' => true],
        );
        Review::query()->updateOrCreate(
            ['user_id' => $member2->id, 'game_id' => $seededGames['stardew-valley']->id],
            ['rating' => 5, 'comment' => 'Sangat santai namun adiktif, berjalan mulus di macOS dan musik latarnya luar biasa.', 'is_approved' => true],
        );

        Setting::setValue('site_name', 'GameVault');
        Setting::setValue('site_tagline', 'Katalog Game & Wishlist Terintegrasi RAWG API');
        Setting::setValue('items_per_page', '12');

        if (ApiSyncLog::query()->count() === 0) {
            ApiSyncLog::create([
                'user_id' => $admin->id,
                'endpoint' => '/games',
                'query' => 'initial-seed',
                'imported_count' => 7,
                'status' => 'success',
                'message' => 'Sinkronisasi awal 7 judul game unggulan dari skema RAWG API.',
            ]);
        }
    }
}
