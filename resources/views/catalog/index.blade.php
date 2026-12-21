@extends('layouts.app')

@section('title', 'Katalog Game')
@section('page_title', 'Katalog Game')
@section('page_subtitle', 'Koleksi terkurasi lokal dan sinkronisasi RAWG Video Games Database')

@section('topbar_left_extra')
    <a href="{{ route('catalog.rawg') }}" class="mac-btn mac-btn-soft mac-rawg-mobile-btn">
        <i class="hgi hgi-stroke hgi-globe-02" aria-hidden="true"></i>
        <span>RAWG API</span>
    </a>
@endsection

@section('toolbar_actions')
    <button type="button" class="mac-search-icon-btn" id="mobile-search-toggle" aria-label="Cari game" aria-expanded="{{ $search ? 'true' : 'false' }}">
        <i class="hgi hgi-stroke hgi-search-01" aria-hidden="true"></i>
    </button>
    <form action="{{ route('catalog.index') }}" method="GET" class="mac-search-pill">
        <i class="hgi hgi-stroke hgi-search-01" aria-hidden="true"></i>
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul, developer, publisher...">
        @if($genreSlug)<input type="hidden" name="genre" value="{{ $genreSlug }}">@endif
        @if($platformSlug)<input type="hidden" name="platform" value="{{ $platformSlug }}">@endif
        @if($sort)<input type="hidden" name="sort" value="{{ $sort }}">@endif
    </form>
    <a href="{{ route('catalog.rawg') }}" class="mac-btn mac-btn-soft mac-rawg-desktop-btn">
        <i class="hgi hgi-stroke hgi-globe-02" aria-hidden="true"></i>
        <span>Cari di RAWG API</span>
    </a>
@endsection

@section('content')
    @if($featuredGame)
        <section class="mac-hero" data-aos="fade-up" data-aos-duration="480">
            <div>
                <div class="mac-eyebrow" style="margin-bottom:6px;">{{ $isGuest2026View ? 'Populer 2026' : 'Pilihan Utama' }}</div>
                <h2 style="font-size:26px; font-weight:700; letter-spacing:-0.03em; margin:0 0 8px 0;">
                    {{ $featuredGame->title }}
                </h2>
                <div style="display:flex; align-items:center; gap:14px; margin-bottom:12px; flex-wrap:wrap;">
                    <x-star-rating :rating="$featuredGame->rating" size="md" :decimals="2" />
                    @if($featuredGame->metacritic)
                        <span class="mac-meta-inline">
                            <span>Metacritic</span>
                            <span class="mac-metacritic mac-metacritic-{{ $featuredGame->metacriticTone() }}">{{ $featuredGame->metacritic }}</span>
                        </span>
                    @endif
                </div>
                <p style="color:var(--mac-text-secondary); margin:0 0 14px 0; font-size:14px;">
                    {{ $featuredGame->localizedSummary('id') }}
                </p>
                <div style="display:flex; gap:6px; flex-wrap:wrap; margin-bottom:16px;">
                    @foreach($featuredGame->genres as $g)
                        <span class="mac-badge">{{ $g->name }}</span>
                    @endforeach
                    @foreach($featuredGame->platforms->take(3) as $p)
                        <span class="mac-badge">{{ $p->name }}</span>
                    @endforeach
                </div>
                <div class="mac-hero-actions">
                    <a href="{{ route('catalog.show', $featuredGame->slug) }}" class="mac-btn mac-btn-primary">
                        <i class="hgi hgi-stroke hgi-view" aria-hidden="true"></i>
                        <span>Lihat Detail Game</span>
                    </a>
                    @auth
                        @if(in_array($featuredGame->id, $userWishlistIds, true))
                            <a href="{{ route('wishlist.index') }}" class="mac-btn mac-btn-success">
                                <i class="hgi hgi-stroke hgi-bookmark-check-02" aria-hidden="true"></i>
                                <span>Sudah di Wishlist</span>
                            </a>
                        @else
                            <form action="{{ route('wishlist.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="game_id" value="{{ $featuredGame->id }}">
                                <button type="submit" class="mac-btn">
                                    <i class="hgi hgi-stroke hgi-bookmark-add-02" aria-hidden="true"></i>
                                    <span>Tambah ke Wishlist</span>
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="mac-btn">
                            <i class="hgi hgi-stroke hgi-login-01" aria-hidden="true"></i>
                            <span>Masuk untuk Wishlist</span>
                        </a>
                    @endauth
                </div>
            </div>
            <div class="mac-media-frame mac-hero-frame">
                <img src="{{ $featuredGame->cover_image ?: '/images/covers/default-cover.svg' }}" alt="{{ $featuredGame->title }}" onerror="this.src='/images/covers/default-cover.svg'">
            </div>
        </section>
    @endif

    {{-- Filter & Segmented Sort Bar --}}
    <section class="mac-filter-bar" data-aos="fade-up" data-aos-duration="420" data-aos-delay="50">
        <form action="{{ route('catalog.index') }}" method="GET" class="mac-filter-form">
            @if($search)<input type="hidden" name="q" value="{{ $search }}">@endif
            <select name="genre" class="mac-select mac-filter-select" onchange="this.form.submit()">
                <option value="">Semua Genre</option>
                @foreach($genres as $g)
                    <option value="{{ $g->slug }}" {{ $genreSlug === $g->slug ? 'selected' : '' }}>
                        {{ $g->name }} ({{ $g->games_count }})
                    </option>
                @endforeach
            </select>
            <select name="platform" class="mac-select mac-filter-select" onchange="this.form.submit()">
                <option value="">Semua Platform</option>
                @foreach($platforms as $p)
                    <option value="{{ $p->slug }}" {{ $platformSlug === $p->slug ? 'selected' : '' }}>
                        {{ $p->name }} ({{ $p->games_count }})
                    </option>
                @endforeach
            </select>
            <input type="hidden" name="sort" value="{{ $sort }}">
            @if($search || $genreSlug || $platformSlug)
                <a href="{{ route('catalog.index') }}" class="mac-btn mac-btn-sm">
                    <i class="hgi hgi-stroke hgi-filter-reset" aria-hidden="true"></i>
                    <span>Reset</span>
                </a>
            @endif
        </form>

        <div class="mac-segmented mac-segmented-icons" role="tablist" aria-label="Urutkan katalog game">
            @php
                $sorts = [
                    'featured' => ['label' => 'Unggulan', 'icon' => 'hgi-award-01'],
                    'metacritic' => ['label' => 'Metacritic', 'icon' => 'hgi-analytics-01'],
                    'rating' => ['label' => 'Rating', 'icon' => 'hgi-star'],
                    'latest' => ['label' => 'Terbaru', 'icon' => 'hgi-calendar-03'],
                    'popular' => ['label' => 'Populer', 'icon' => 'hgi-bookmark-02'],
                ];
            @endphp
            @foreach($sorts as $key => $item)
                <a href="{{ route('catalog.index', array_filter(['q' => $search, 'genre' => $genreSlug, 'platform' => $platformSlug, 'sort' => $key])) }}"
                   class="mac-segment mac-segment-icon {{ $sort === $key ? 'active' : '' }}"
                   title="{{ $item['label'] }}"
                   aria-label="{{ $item['label'] }}"
                   aria-current="{{ $sort === $key ? 'true' : 'false' }}">
                    <i class="hgi hgi-stroke {{ $item['icon'] }}" aria-hidden="true"></i>
                </a>
            @endforeach
        </div>
    </section>

    @if($isGuest2026View)
        <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; padding:2px 2px 0 2px;">
            <div>
                <h2 style="font-size:17px; font-weight:700; letter-spacing:-0.015em; margin:0;">Game Populer 2026</h2>
                <p style="font-size:12.5px; color:var(--mac-text-tertiary); margin:2px 0 0 0;">Daftar rilis terpopuler tahun 2026 dari RAWG API &middot; Masuk atau daftar untuk melihat katalog lengkap &amp; Wishlist</p>
            </div>
            <div style="display:flex; gap:6px;">
                <a href="{{ route('login') }}" class="mac-btn mac-btn-sm mac-btn-primary">Masuk</a>
                <a href="{{ route('register') }}" class="mac-btn mac-btn-sm">Daftar</a>
            </div>
        </div>
    @endif

    {{-- Game Grid --}}
    @if($games->isEmpty())
        <div class="mac-card mac-card-padded" style="text-align:center; padding:42px 20px;">
            <h3 style="margin:0 0 6px 0;">Tidak ada game yang cocok</h3>
            <p style="color:var(--mac-text-secondary); margin:0 0 14px 0;">Coba ubah kata kunci pencarian atau cari langsung di database global RAWG API.</p>
            <a href="{{ route('catalog.rawg', ['q' => $search]) }}" class="mac-btn mac-btn-primary">
                <i class="hgi hgi-stroke hgi-globe-02" aria-hidden="true"></i>
                <span>Cari "{{ $search ?: 'Game' }}" di RAWG API</span>
            </a>
        </div>
    @else
        <section class="mac-game-grid">
            @foreach($games as $game)
                <article class="mac-game-card" data-aos="fade-up" data-aos-duration="450" data-aos-delay="{{ ($loop->index % 4) * 50 }}">
                    <a href="{{ route('catalog.show', $game->slug) }}" class="mac-media-frame">
                        <img src="{{ $game->cover_image ?: '/images/covers/default-cover.svg' }}" alt="{{ $game->title }}" onerror="this.src='/images/covers/default-cover.svg'">
                    </a>
                    <div class="mac-game-body">
                        <div class="mac-game-meta">
                            <span>{{ $game->release_date ? $game->release_date->format('Y') : 'TBA' }} &middot; {{ $game->developer ?: 'Studio' }}</span>
                            @if($game->metacritic)
                                <span class="mac-metacritic mac-metacritic-{{ $game->metacriticTone() }}">{{ $game->metacritic }}</span>
                            @endif
                        </div>

                        <h3 class="mac-game-title">
                            <a href="{{ route('catalog.show', $game->slug) }}">{{ $game->title }}</a>
                        </h3>

                        <div style="display:flex; gap:5px; flex-wrap:wrap;">
                            @foreach($game->genres->take(3) as $g)
                                <span class="mac-badge">{{ $g->name }}</span>
                            @endforeach
                        </div>

                        <div class="mac-game-actions">
                            <div style="display:inline-flex; align-items:center; gap:6px;">
                                <x-star-rating :rating="$game->rating" size="sm" :decimals="1" />
                                <span style="font-size:11.5px; color:var(--mac-text-tertiary); font-variant-numeric:tabular-nums;">&middot; {{ $game->wishlists_count }}</span>
                            </div>

                            @auth
                                @if(in_array($game->id, $userWishlistIds, true))
                                    <a href="{{ route('wishlist.index') }}" class="mac-btn mac-btn-sm mac-btn-success">
                                        <i class="hgi hgi-stroke hgi-bookmark-check-02" aria-hidden="true"></i>
                                        <span>Tersimpan</span>
                                    </a>
                                @else
                                    <form action="{{ route('wishlist.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="game_id" value="{{ $game->id }}">
                                        <button type="submit" class="mac-btn mac-btn-sm mac-btn-soft">
                                            <i class="hgi hgi-stroke hgi-bookmark-add-02" aria-hidden="true"></i>
                                            <span>Wishlist</span>
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('catalog.show', $game->slug) }}" class="mac-btn mac-btn-sm">Detail</a>
                            @endauth
                        </div>
                    </div>
                </article>
            @endforeach
        </section>

        @if($games->hasPages())
            <div class="mac-pagination">
                <span>Menampilkan {{ $games->firstItem() }}–{{ $games->lastItem() }} dari {{ $games->total() }} game</span>
                <div style="display:flex; gap:6px;">
                    @if($games->onFirstPage())
                        <span class="mac-btn mac-btn-sm" style="opacity:0.45;">Sebelumnya</span>
                    @else
                        <a href="{{ $games->previousPageUrl() }}" class="mac-btn mac-btn-sm">Sebelumnya</a>
                    @endif
                    @if($games->hasMorePages())
                        <a href="{{ $games->nextPageUrl() }}" class="mac-btn mac-btn-sm">Berikutnya</a>
                    @else
                        <span class="mac-btn mac-btn-sm" style="opacity:0.45;">Berikutnya</span>
                    @endif
                </div>
            </div>
        @endif
    @endif
@endsection
