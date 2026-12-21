<?php

namespace App\Services;

use App\Models\ApiSyncLog;
use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class RawgApiService
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.rawg.base_url', 'https://api.rawg.io/api'), '/');
    }

    public function getApiKey(): ?string
    {
        try {
            $dbKey = Setting::getValue('rawg_api_key');
            if ($dbKey !== null && trim($dbKey) !== '') {
                return trim($dbKey);
            }
        } catch (Throwable) {
            // Fallback ke .env saat migrasi belum berjalan
        }

        $envKey = config('services.rawg.key');

        return is_string($envKey) && trim($envKey) !== '' ? trim($envKey) : null;
    }

    public function hasApiKey(): bool
    {
        return $this->getApiKey() !== null;
    }

    public function testConnection(?string $overrideKey = null): array
    {
        $key = $overrideKey !== null && trim($overrideKey) !== '' ? trim($overrideKey) : $this->getApiKey();

        if (! $key) {
            return [
                'ok' => false,
                'message' => 'RAWG API Key belum diisi. Dapatkan API Key gratis di rawg.io/apidocs.',
            ];
        }

        try {
            $response = Http::timeout(10)->get("{$this->baseUrl}/games", [
                'key' => $key,
                'page_size' => 1,
            ]);

            if ($response->successful()) {
                $count = $response->json('count', 0);

                return [
                    'ok' => true,
                    'message' => 'Terhubung ke RAWG API. Total arsip tersedia: '.number_format((int) $count, 0, ',', '.').' game.',
                ];
            }

            return [
                'ok' => false,
                'message' => 'RAWG API menolak permintaan (HTTP '.$response->status().'). Periksa kembali API Key Anda.',
            ];
        } catch (Throwable $e) {
            return [
                'ok' => false,
                'message' => 'Gagal menghubungi server RAWG API: '.$e->getMessage(),
            ];
        }
    }

    public function searchGames(array $filters = []): array
    {
        $key = $this->getApiKey();
        $page = max(1, (int) ($filters['page'] ?? 1));
        $pageSize = min(24, max(6, (int) ($filters['page_size'] ?? 12)));
        $search = trim((string) ($filters['search'] ?? ''));
        $ordering = (string) ($filters['ordering'] ?? '-added');
        $genres = trim((string) ($filters['genres'] ?? ''));

        if (! $key) {
            return [
                'mode' => 'preview',
                'results' => $this->previewGames($search, $genres),
                'count' => count($this->previewGames($search, $genres)),
                'next' => null,
                'previous' => null,
                'error' => null,
            ];
        }

        $params = array_filter([
            'key' => $key,
            'page' => $page,
            'page_size' => $pageSize,
            'search' => $search !== '' ? $search : null,
            'ordering' => $ordering !== '' ? $ordering : null,
            'genres' => $genres !== '' ? $genres : null,
        ], fn ($v) => $v !== null);

        $cacheKey = 'rawg_games_'.md5(json_encode($params));

        try {
            $payload = Cache::remember($cacheKey, now()->addMinutes(15), function () use ($params) {
                $response = Http::timeout(12)->get("{$this->baseUrl}/games", $params);
                if (! $response->successful()) {
                    throw new \RuntimeException('HTTP '.$response->status());
                }

                return $response->json();
            });

            return [
                'mode' => 'live',
                'results' => $payload['results'] ?? [],
                'count' => (int) ($payload['count'] ?? 0),
                'next' => $payload['next'] ?? null,
                'previous' => $payload['previous'] ?? null,
                'error' => null,
            ];
        } catch (Throwable $e) {
            return [
                'mode' => 'error',
                'results' => $this->previewGames($search, $genres),
                'count' => count($this->previewGames($search, $genres)),
                'next' => null,
                'previous' => null,
                'error' => 'Koneksi live RAWG API bermasalah ('.$e->getMessage().'). Menampilkan data pratinjau.',
            ];
        }
    }

    public function getGameDetail(int $rawgId): ?array
    {
        $key = $this->getApiKey();
        if (! $key) {
            foreach ($this->previewGames() as $item) {
                if ((int) $item['id'] === $rawgId) {
                    return $item;
                }
            }

            return null;
        }

        try {
            $response = Http::timeout(12)->get("{$this->baseUrl}/games/{$rawgId}", [
                'key' => $key,
            ]);

            if (! $response->successful()) {
                return null;
            }

            $detail = $response->json();

            $shotsResp = Http::timeout(10)->get("{$this->baseUrl}/games/{$rawgId}/screenshots", [
                'key' => $key,
                'page_size' => 6,
            ]);

            $detail['screenshots_list'] = $shotsResp->successful()
                ? collect($shotsResp->json('results', []))->pluck('image')->filter()->values()->all()
                : [];

            return $detail;
        } catch (Throwable) {
            return null;
        }
    }

    public function importGameByRawgId(int $rawgId, ?int $userId = null): ?Game
    {
        $detail = $this->getGameDetail($rawgId);

        if (! $detail) {
            ApiSyncLog::create([
                'user_id' => $userId,
                'endpoint' => "/games/{$rawgId}",
                'query' => (string) $rawgId,
                'imported_count' => 0,
                'status' => 'failed',
                'message' => "Game RAWG ID {$rawgId} tidak ditemukan.",
            ]);

            return null;
        }

        $title = (string) ($detail['name'] ?? 'Untitled Game');
        $slugBase = Str::slug((string) ($detail['slug'] ?? $title));
        $existing = Game::query()->where('rawg_id', $rawgId)->first();

        $slug = $existing?->slug ?? $this->uniqueGameSlug($slugBase);

        $descriptionRaw = Game::cleanDisplayText((string) ($detail['description_raw'] ?? strip_tags((string) ($detail['description'] ?? ''))));
        $summary = Str::limit(preg_replace('/\s+/', ' ', trim($descriptionRaw)), 280);

        $developer = collect($detail['developers'] ?? [])->pluck('name')->implode(', ') ?: ($detail['developer'] ?? null);
        $publisher = collect($detail['publishers'] ?? [])->pluck('name')->implode(', ') ?: ($detail['publisher'] ?? null);
        $esrb = $detail['esrb_rating']['name'] ?? null;

        $game = Game::query()->updateOrCreate(
            ['rawg_id' => $rawgId],
            [
                'title' => $title,
                'slug' => $slug,
                'summary' => $summary ?: "Game {$title} disinkronkan dari katalog RAWG API.",
                'description' => $descriptionRaw ?: $summary,
                'cover_image' => $detail['background_image'] ?? null,
                'release_date' => ! empty($detail['released']) ? $detail['released'] : null,
                'metacritic' => isset($detail['metacritic']) ? (int) $detail['metacritic'] : null,
                'rating' => (float) ($detail['rating'] ?? 0),
                'playtime' => (int) ($detail['playtime'] ?? 0),
                'developer' => $developer,
                'publisher' => $publisher,
                'esrb_rating' => $esrb,
                'website_url' => $detail['website'] ?? null,
                'screenshots' => $detail['screenshots_list'] ?? (! empty($detail['short_screenshots']) ? collect($detail['short_screenshots'])->pluck('image')->values()->all() : []),
                'is_published' => true,
                'source' => 'rawg',
                'created_by' => $existing?->created_by ?? $userId,
            ],
        );

        $genreIds = [];
        $palette = ['#007AFF', '#5856D6', '#34C759', '#FF9500', '#FF2D55', '#AF52DE', '#00C7BE'];
        foreach (($detail['genres'] ?? []) as $index => $g) {
            if (empty($g['name'])) {
                continue;
            }
            $genreSlug = Str::slug((string) ($g['slug'] ?? $g['name']));
            $genre = Genre::query()->firstOrCreate(
                ['slug' => $genreSlug],
                [
                    'rawg_id' => $g['id'] ?? null,
                    'name' => $g['name'],
                    'color' => $palette[$index % count($palette)],
                ],
            );
            $genreIds[] = $genre->id;
        }
        if ($genreIds !== []) {
            $game->genres()->sync($genreIds);
        }

        $platformIds = [];
        foreach (($detail['platforms'] ?? []) as $pWrap) {
            $p = $pWrap['platform'] ?? $pWrap;
            if (empty($p['name'])) {
                continue;
            }
            $platformSlug = Str::slug((string) ($p['slug'] ?? $p['name']));
            $platform = Platform::query()->firstOrCreate(
                ['slug' => $platformSlug],
                [
                    'rawg_id' => $p['id'] ?? null,
                    'name' => $p['name'],
                ],
            );
            $platformIds[] = $platform->id;
        }
        if ($platformIds !== []) {
            $game->platforms()->sync($platformIds);
        }

        ApiSyncLog::create([
            'user_id' => $userId,
            'endpoint' => "/games/{$rawgId}",
            'query' => $title,
            'imported_count' => 1,
            'status' => 'success',
            'message' => "Berhasil mengimpor {$title} ke katalog lokal.",
        ]);

        app(TranslationService::class)->translateGameIfNeeded($game);

        return $game->fresh(['genres', 'platforms']);
    }

    public function syncPopularGamesForYear(int $year = 2026, int $limit = 12): int
    {
        $key = $this->getApiKey();
        if (! $key) {
            return 0;
        }

        $cacheKey = "rawg_popular_year_synced_{$year}";
        if (Cache::has($cacheKey) && Game::query()->where('is_published', true)->whereYear('release_date', $year)->count() >= 6) {
            return 0;
        }

        try {
            $response = Http::timeout(12)->get("{$this->baseUrl}/games", [
                'key' => $key,
                'dates' => "{$year}-01-01,{$year}-12-31",
                'ordering' => '-added',
                'page_size' => min(20, max(12, $limit)),
            ]);

            if (! $response->successful()) {
                return 0;
            }

            $results = $response->json('results', []);
            if (! is_array($results) || $results === []) {
                return 0;
            }

            $imported = 0;
            $palette = ['#007AFF', '#5856D6', '#34C759', '#FF9500', '#FF2D55', '#AF52DE', '#00C7BE'];

            foreach ($results as $item) {
                if ($imported >= $limit) {
                    break;
                }
                if (empty($item['id']) || empty($item['name']) || empty($item['background_image'])) {
                    continue;
                }

                $rawgId = (int) $item['id'];
                $title = (string) $item['name'];
                $existing = Game::query()->where('rawg_id', $rawgId)->first();
                $slug = $existing?->slug ?? $this->uniqueGameSlug(Str::slug((string) ($item['slug'] ?? $title)));

                $genreNames = collect($item['genres'] ?? [])->pluck('name')->filter()->implode(', ');
                $platformNames = collect($item['platforms'] ?? [])->map(fn ($p) => $p['platform']['name'] ?? null)->filter()->take(3)->implode(', ');
                $released = ! empty($item['released']) ? (string) $item['released'] : "{$year}-01-01";

                $autoSummary = "Rilis populer {$year}"
                    .($genreNames !== '' ? " bergenre {$genreNames}" : '')
                    .($platformNames !== '' ? " untuk {$platformNames}" : '')
                    .'. Disinkronkan langsung dari RAWG Video Games Database.';

                $game = Game::query()->updateOrCreate(
                    ['rawg_id' => $rawgId],
                    [
                        'title' => $title,
                        'slug' => $slug,
                        'summary' => $existing?->summary ?: $autoSummary,
                        'description' => $existing?->description ?: $autoSummary,
                        'cover_image' => (string) $item['background_image'],
                        'release_date' => $released,
                        'metacritic' => isset($item['metacritic']) ? (int) $item['metacritic'] : $existing?->metacritic,
                        'rating' => (float) ($item['rating'] ?? $existing?->rating ?? 0),
                        'playtime' => (int) ($item['playtime'] ?? $existing?->playtime ?? 0),
                        'esrb_rating' => $item['esrb_rating']['name'] ?? $existing?->esrb_rating,
                        'screenshots' => ! empty($item['short_screenshots'])
                            ? collect($item['short_screenshots'])->pluck('image')->filter()->values()->all()
                            : ($existing?->screenshots ?? []),
                        'is_featured' => $existing?->is_featured ?? ($imported === 0),
                        'is_published' => true,
                        'source' => 'rawg',
                    ],
                );

                $genreIds = [];
                foreach (($item['genres'] ?? []) as $index => $g) {
                    if (empty($g['name'])) {
                        continue;
                    }
                    $genreSlug = Str::slug((string) ($g['slug'] ?? $g['name']));
                    $genre = Genre::query()->firstOrCreate(
                        ['slug' => $genreSlug],
                        [
                            'rawg_id' => $g['id'] ?? null,
                            'name' => $g['name'],
                            'color' => $palette[$index % count($palette)],
                        ],
                    );
                    $genreIds[] = $genre->id;
                }
                if ($genreIds !== []) {
                    $game->genres()->sync($genreIds);
                }

                $platformIds = [];
                foreach (($item['platforms'] ?? []) as $pWrap) {
                    $p = $pWrap['platform'] ?? $pWrap;
                    if (empty($p['name'])) {
                        continue;
                    }
                    $platformSlug = Str::slug((string) ($p['slug'] ?? $p['name']));
                    $platform = Platform::query()->firstOrCreate(
                        ['slug' => $platformSlug],
                        [
                            'rawg_id' => $p['id'] ?? null,
                            'name' => $p['name'],
                        ],
                    );
                    $platformIds[] = $platform->id;
                }
                if ($platformIds !== []) {
                    $game->platforms()->sync($platformIds);
                }

                $imported++;
            }

            if ($imported > 0) {
                Cache::put($cacheKey, true, now()->addHours(12));
                ApiSyncLog::create([
                    'user_id' => null,
                    'endpoint' => '/games',
                    'query' => "popular-{$year}",
                    'imported_count' => $imported,
                    'status' => 'success',
                    'message' => "Sinkronisasi otomatis {$imported} game populer tahun {$year} dari RAWG API.",
                ]);
            }

            return $imported;
        } catch (Throwable) {
            return 0;
        }
    }

    public function enrichGameIfNeeded(Game $game): void
    {
        if (! $game->rawg_id || $game->developer || ! $this->hasApiKey()) {
            return;
        }

        $detail = $this->getGameDetail((int) $game->rawg_id);
        if (! $detail) {
            return;
        }

        $descriptionRaw = Game::cleanDisplayText((string) ($detail['description_raw'] ?? strip_tags((string) ($detail['description'] ?? ''))));
        $summary = Str::limit(preg_replace('/\s+/', ' ', trim($descriptionRaw)), 280);
        $developer = collect($detail['developers'] ?? [])->pluck('name')->implode(', ') ?: null;
        $publisher = collect($detail['publishers'] ?? [])->pluck('name')->implode(', ') ?: null;

        $game->update([
            'summary' => $summary ?: $game->summary,
            'description' => $descriptionRaw ?: $game->description,
            'developer' => $developer ?: $game->developer,
            'publisher' => $publisher ?: $game->publisher,
            'esrb_rating' => $detail['esrb_rating']['name'] ?? $game->esrb_rating,
            'website_url' => $detail['website'] ?? $game->website_url,
            'metacritic' => isset($detail['metacritic']) ? (int) $detail['metacritic'] : $game->metacritic,
        ]);

        app(TranslationService::class)->translateGameIfNeeded($game);
    }

    private function uniqueGameSlug(string $base): string
    {
        $slug = $base !== '' ? $base : 'game';
        $counter = 1;
        while (Game::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function previewGames(string $search = '', string $genreFilter = ''): array
    {
        $items = [
            [
                'id' => 3498,
                'slug' => 'grand-theft-auto-v',
                'name' => 'Grand Theft Auto V',
                'released' => '2013-09-17',
                'rating' => 4.47,
                'metacritic' => 92,
                'playtime' => 74,
                'background_image' => 'https://media.rawg.io/media/games/20a/20aa03a10cda45239fe22d035c0ebe64.jpg',
                'genres' => [['id' => 4, 'name' => 'Action', 'slug' => 'action'], ['id' => 3, 'name' => 'Adventure', 'slug' => 'adventure']],
                'platforms' => [['platform' => ['id' => 4, 'name' => 'PC', 'slug' => 'pc']], ['platform' => ['id' => 187, 'name' => 'PlayStation 5', 'slug' => 'playstation5']]],
                'description_raw' => 'Los Santos adalah kota metropolis luas yang penuh aksi, kisah tiga protagonis kriminal, dan eksplorasi dunia terbuka dari Rockstar Games.',
                'developer' => 'Rockstar North',
                'publisher' => 'Rockstar Games',
            ],
            [
                'id' => 3328,
                'slug' => 'the-witcher-3-wild-hunt',
                'name' => 'The Witcher 3: Wild Hunt',
                'released' => '2015-05-18',
                'rating' => 4.65,
                'metacritic' => 92,
                'playtime' => 46,
                'background_image' => 'https://media.rawg.io/media/games/618/618c2031a07bbff6b4f611f10b6bcdbc.jpg',
                'genres' => [['id' => 5, 'name' => 'RPG', 'slug' => 'role-playing-games-rpg'], ['id' => 4, 'name' => 'Action', 'slug' => 'action']],
                'platforms' => [['platform' => ['id' => 4, 'name' => 'PC', 'slug' => 'pc']], ['platform' => ['id' => 7, 'name' => 'Nintendo Switch', 'slug' => 'nintendo-switch']]],
                'description_raw' => 'RPG dunia terbuka generasi baru yang mengisahkan Geralt of Rivia memburu Ciri di tengah peperangan dan ancaman Wild Hunt.',
                'developer' => 'CD PROJEKT RED',
                'publisher' => 'CD PROJEKT RED',
            ],
            [
                'id' => 4200,
                'slug' => 'portal-2',
                'name' => 'Portal 2',
                'released' => '2011-04-18',
                'rating' => 4.61,
                'metacritic' => 95,
                'playtime' => 11,
                'background_image' => 'https://media.rawg.io/media/games/2ba/2bac0e87cf45e5b508f227d281c9252a.jpg',
                'genres' => [['id' => 7, 'name' => 'Puzzle', 'slug' => 'puzzle'], ['id' => 2, 'name' => 'Shooter', 'slug' => 'shooter']],
                'platforms' => [['platform' => ['id' => 4, 'name' => 'PC', 'slug' => 'pc']], ['platform' => ['id' => 5, 'name' => 'macOS', 'slug' => 'macos']]],
                'description_raw' => 'Sekuel teka-teki fisika legendaris dari Valve dengan mekanik portal baru, dialog cerdas, dan mode co-op.',
                'developer' => 'Valve Software',
                'publisher' => 'Valve',
            ],
            [
                'id' => 326243,
                'slug' => 'elden-ring',
                'name' => 'Elden Ring',
                'released' => '2022-02-25',
                'rating' => 4.41,
                'metacritic' => 96,
                'playtime' => 68,
                'background_image' => 'https://media.rawg.io/media/games/b29/b294fdd866dcdb643e7bab370a552855.jpg',
                'genres' => [['id' => 5, 'name' => 'RPG', 'slug' => 'role-playing-games-rpg'], ['id' => 4, 'name' => 'Action', 'slug' => 'action']],
                'platforms' => [['platform' => ['id' => 4, 'name' => 'PC', 'slug' => 'pc']], ['platform' => ['id' => 187, 'name' => 'PlayStation 5', 'slug' => 'playstation5']]],
                'description_raw' => 'Action RPG dunia terbuka karya FromSoftware dan George R.R. Martin yang menantang pemain menaklukkan Lands Between.',
                'developer' => 'FromSoftware',
                'publisher' => 'Bandai Namco Entertainment',
            ],
            [
                'id' => 28,
                'slug' => 'red-dead-redemption-2',
                'name' => 'Red Dead Redemption 2',
                'released' => '2018-10-26',
                'rating' => 4.59,
                'metacritic' => 96,
                'playtime' => 21,
                'background_image' => 'https://media.rawg.io/media/games/511/5118aff5091cb3efec399c808f8c598f.jpg',
                'genres' => [['id' => 4, 'name' => 'Action', 'slug' => 'action'], ['id' => 3, 'name' => 'Adventure', 'slug' => 'adventure']],
                'platforms' => [['platform' => ['id' => 4, 'name' => 'PC', 'slug' => 'pc']], ['platform' => ['id' => 18, 'name' => 'PlayStation 4', 'slug' => 'playstation4']]],
                'description_raw' => 'Kisah epik Arthur Morgan dan geng Van der Linde di akhir era koboi Amerika Serikat tahun 1899.',
                'developer' => 'Rockstar Games',
                'publisher' => 'Rockstar Games',
            ],
            [
                'id' => 41494,
                'slug' => 'cyberpunk-2077',
                'name' => 'Cyberpunk 2077',
                'released' => '2020-12-10',
                'rating' => 4.21,
                'metacritic' => 86,
                'playtime' => 28,
                'background_image' => 'https://media.rawg.io/media/games/26d/26d4437715bee60138dab4a7c8c59c92.jpg',
                'genres' => [['id' => 5, 'name' => 'RPG', 'slug' => 'role-playing-games-rpg'], ['id' => 4, 'name' => 'Action', 'slug' => 'action']],
                'platforms' => [['platform' => ['id' => 4, 'name' => 'PC', 'slug' => 'pc']], ['platform' => ['id' => 187, 'name' => 'PlayStation 5', 'slug' => 'playstation5']]],
                'description_raw' => 'Petualangan aksi-RPG futuristik di Night City, kota metropolis yang terobsesi dengan kekuasaan, kemewahan, dan modifikasi tubuh.',
                'developer' => 'CD PROJEKT RED',
                'publisher' => 'CD PROJEKT RED',
            ],
            [
                'id' => 22511,
                'slug' => 'the-legend-of-zelda-breath-of-the-wild',
                'name' => 'The Legend of Zelda: Breath of the Wild',
                'released' => '2017-03-03',
                'rating' => 4.56,
                'metacritic' => 97,
                'playtime' => 45,
                'background_image' => 'https://media.rawg.io/media/games/cc1/cc196a5ad763955d6532cdba236f730c.jpg',
                'genres' => [['id' => 3, 'name' => 'Adventure', 'slug' => 'adventure'], ['id' => 4, 'name' => 'Action', 'slug' => 'action']],
                'platforms' => [['platform' => ['id' => 7, 'name' => 'Nintendo Switch', 'slug' => 'nintendo-switch']]],
                'description_raw' => 'Jelajahi kerajaan Hyrule yang luas tanpa batas dengan kebebasan penuh memanjat, meluncur, dan memecahkan ratusan shrine.',
                'developer' => 'Nintendo EPD',
                'publisher' => 'Nintendo',
            ],
            [
                'id' => 58175,
                'slug' => 'god-of-war-2',
                'name' => 'God of War',
                'released' => '2018-04-20',
                'rating' => 4.57,
                'metacritic' => 94,
                'playtime' => 13,
                'background_image' => 'https://media.rawg.io/media/games/4be/4be6a6ad0364751a96229c56bf69be59.jpg',
                'genres' => [['id' => 4, 'name' => 'Action', 'slug' => 'action'], ['id' => 3, 'name' => 'Adventure', 'slug' => 'adventure']],
                'platforms' => [['platform' => ['id' => 4, 'name' => 'PC', 'slug' => 'pc']], ['platform' => ['id' => 18, 'name' => 'PlayStation 4', 'slug' => 'playstation4']]],
                'description_raw' => 'Perjalanan emosional Kratos dan putranya Atreus melintasi alam mitologi Nordik untuk memenuhi permintaan terakhir sang ibu.',
                'developer' => 'Santa Monica Studio',
                'publisher' => 'Sony Interactive Entertainment',
            ],
        ];

        return array_values(array_filter($items, function ($item) use ($search, $genreFilter) {
            if ($search !== '' && ! str_contains(mb_strtolower($item['name']), mb_strtolower($search))) {
                return false;
            }
            if ($genreFilter !== '') {
                $slugs = array_map(fn ($g) => $g['slug'], $item['genres']);
                if (! in_array($genreFilter, $slugs, true)) {
                    return false;
                }
            }

            return true;
        }));
    }
}
