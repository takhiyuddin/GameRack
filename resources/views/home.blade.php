@extends('layouts.app')

@section('title', 'Beranda')
@section('page_title', 'Beranda')

@section('topbar_left_extra')
    <a href="{{ route('catalog.rawg') }}" class="mac-btn mac-btn-soft mac-rawg-mobile-btn">
        <i class="hgi hgi-stroke hgi-globe-02" aria-hidden="true"></i>
        <span>RAWG API</span>
    </a>
@endsection

@section('toolbar_actions')
    <button type="button" class="mac-search-icon-btn" id="mobile-search-toggle" aria-label="Cari game" aria-expanded="false">
        <i class="hgi hgi-stroke hgi-search-01" aria-hidden="true"></i>
    </button>
    <form action="{{ route('catalog.index') }}" method="GET" class="mac-search-pill">
        <i class="hgi hgi-stroke hgi-search-01" aria-hidden="true"></i>
        <input type="text" name="q" placeholder="Cari game di katalog...">
    </form>
    <a href="{{ route('catalog.index') }}" class="mac-btn mac-btn-primary">
        <i class="hgi hgi-stroke hgi-grid-view" aria-hidden="true"></i>
        <span>Buka Katalog</span>
    </a>
@endsection

@section('content')
    @if($featuredGame)
        <section class="mac-hero" data-aos="fade-up" data-aos-duration="480">
            <div>
                <div class="mac-eyebrow" style="margin-bottom:6px;">{{ $isGuest2026View ? 'Sorotan Populer 2026' : 'Sorotan Utama' }}</div>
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
                        <a href="{{ route('catalog.index') }}" class="mac-btn">
                            <i class="hgi hgi-stroke hgi-grid-view" aria-hidden="true"></i>
                            <span>Jelajahi Katalog</span>
                        </a>
                    @endauth
                </div>
            </div>
            <div class="mac-media-frame mac-hero-frame">
                <img src="{{ $featuredGame->cover_image ?: '/images/covers/default-cover.svg' }}" alt="{{ $featuredGame->title }}" onerror="this.src='/images/covers/default-cover.svg'">
            </div>
        </section>
    @endif

    {{-- Ringkasan Statistik --}}
    <section class="mac-kpi-grid" data-aos="fade-up" data-aos-duration="420" data-aos-delay="40">
        <div class="mac-kpi-card">
            <div class="mac-kpi-label">Game di Katalog</div>
            <div class="mac-kpi-value">{{ number_format($stats['games']) }}</div>
            <div class="mac-kpi-sub">Terkurasi lokal &amp; RAWG API</div>
        </div>
        <div class="mac-kpi-card">
            <div class="mac-kpi-label">Kategori Genre</div>
            <div class="mac-kpi-value">{{ number_format($stats['genres']) }}</div>
            <div class="mac-kpi-sub">Dari RPG hingga Indie</div>
        </div>
        <div class="mac-kpi-card">
            <div class="mac-kpi-label">Platform Didukung</div>
            <div class="mac-kpi-value">{{ number_format($stats['platforms']) }}</div>
            <div class="mac-kpi-sub">PC, PlayStation, Switch &amp; lainnya</div>
        </div>
        <div class="mac-kpi-card">
            <div class="mac-kpi-label">Total Wishlist</div>
            <div class="mac-kpi-value">{{ number_format($stats['wishlists']) }}</div>
            <div class="mac-kpi-sub">Disimpan oleh pengguna</div>
        </div>
    </section>

    {{-- Jelajah Berdasarkan Genre --}}
    @if($genres->isNotEmpty())
        <section class="mac-card mac-card-padded" data-aos="fade-up" data-aos-duration="420" data-aos-delay="60">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
                <div>
                    <h2 style="font-size:16px; font-weight:700; letter-spacing:-0.015em; margin:0;">Jelajahi Berdasarkan Genre</h2>
                    <p style="font-size:12.5px; color:var(--mac-text-tertiary); margin:2px 0 0 0;">Pilih genre favorit untuk langsung menyaring katalog game</p>
                </div>
                <a href="{{ route('catalog.index') }}" class="mac-btn mac-btn-sm">Semua Genre</a>
            </div>
            <div style="display:flex; flex-wrap:wrap; gap:8px;">
                @foreach($genres as $genre)
                    <a href="{{ route('catalog.index', ['genre' => $genre->slug]) }}" class="mac-check-pill" style="text-decoration:none;">
                        <span>{{ $genre->name }}</span>
                        <span class="mac-badge">{{ $genre->games_count }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Game Populer / Unggulan --}}
    @if($popularGames->isNotEmpty())
        <section data-aos="fade-up" data-aos-duration="440" data-aos-delay="80">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
                <div>
                    <h2 style="font-size:17px; font-weight:700; letter-spacing:-0.015em; margin:0;">{{ $isGuest2026View ? 'Game Populer 2026' : 'Game Pilihan & Unggulan' }}</h2>
                    <p style="font-size:12.5px; color:var(--mac-text-tertiary); margin:2px 0 0 0;">Koleksi dengan skor Metacritic dan rating komunitas terbaik</p>
                </div>
                <a href="{{ route('catalog.index') }}" class="mac-btn mac-btn-sm mac-btn-soft">
                    <span>Lihat Semua di Katalog</span>
                    <i class="hgi hgi-stroke hgi-arrow-right-01" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mac-game-grid">
                @foreach($popularGames as $game)
                    <article class="mac-game-card">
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
            </div>
        </section>
    @endif

    {{-- Rilis Terbaru --}}
    @if($latestGames->isNotEmpty())
        <section data-aos="fade-up" data-aos-duration="440" data-aos-delay="100">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
                <div>
                    <h2 style="font-size:17px; font-weight:700; letter-spacing:-0.015em; margin:0;">Rilis Terbaru</h2>
                    <p style="font-size:12.5px; color:var(--mac-text-tertiary); margin:2px 0 0 0;">Judul terbaru yang tersedia di katalog lokal</p>
                </div>
                <a href="{{ route('catalog.index', ['sort' => 'latest']) }}" class="mac-btn mac-btn-sm">
                    <span>Lihat Rilis Terbaru</span>
                </a>
            </div>

            <div class="mac-game-grid">
                @foreach($latestGames as $game)
                    <article class="mac-game-card">
                        <a href="{{ route('catalog.show', $game->slug) }}" class="mac-media-frame">
                            <img src="{{ $game->cover_image ?: '/images/covers/default-cover.svg' }}" alt="{{ $game->title }}" onerror="this.src='/images/covers/default-cover.svg'">
                        </a>
                        <div class="mac-game-body">
                            <div class="mac-game-meta">
                                <span>{{ $game->release_date ? $game->release_date->format('d M Y') : 'TBA' }}</span>
                                @if($game->metacritic)
                                    <span class="mac-metacritic mac-metacritic-{{ $game->metacriticTone() }}">{{ $game->metacritic }}</span>
                                @endif
                            </div>
                            <h3 class="mac-game-title">
                                <a href="{{ route('catalog.show', $game->slug) }}">{{ $game->title }}</a>
                            </h3>
                            <div class="mac-game-actions">
                                <x-star-rating :rating="$game->rating" size="sm" :decimals="1" />
                                <a href="{{ route('catalog.show', $game->slug) }}" class="mac-btn mac-btn-sm">Detail</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Ajakan RAWG API & Tentang Kami --}}
    <section class="mac-card mac-card-padded" style="display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap;" data-aos="fade-up" data-aos-duration="420">
        <div style="max-width:640px;">
            <div class="mac-eyebrow" style="margin-bottom:4px;">Integrasi RAWG Video Games Database</div>
            <h3 style="font-size:16px; font-weight:700; margin:0 0 4px 0;">Tidak menemukan game incaran Anda?</h3>
            <p style="font-size:13px; color:var(--mac-text-secondary); margin:0;">
                Cari langsung dari ratusan ribu judul game di RAWG API dan tambahkan ke Wishlist pribadi Anda dalam satu klik.
            </p>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <a href="{{ route('catalog.rawg') }}" class="mac-btn mac-btn-primary">
                <i class="hgi hgi-stroke hgi-globe-02" aria-hidden="true"></i>
                <span>Eksplorasi RAWG API</span>
            </a>
            <a href="{{ route('about') }}" class="mac-btn">
                <i class="hgi hgi-stroke hgi-information-circle" aria-hidden="true"></i>
                <span>Tentang Kami</span>
            </a>
        </div>
    </section>
@endsection
