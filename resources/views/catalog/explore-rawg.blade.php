@extends('layouts.app')

@section('title', 'Eksplorasi RAWG API')
@section('page_title', 'Eksplorasi RAWG Video Games API')
@section('page_subtitle', 'Integrasi pihak ketiga langsung ke katalog global RAWG (api.rawg.io)')

@section('toolbar_actions')
    <button type="button" class="mac-search-icon-btn" id="mobile-search-toggle" aria-label="Cari game di RAWG" aria-expanded="{{ $search ? 'true' : 'false' }}">
        <i class="hgi hgi-stroke hgi-search-01" aria-hidden="true"></i>
    </button>
    <form action="{{ route('catalog.rawg') }}" method="GET" class="mac-search-pill">
        <i class="hgi hgi-stroke hgi-search-01" aria-hidden="true"></i>
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari game di RAWG API (mis. Zelda, GTA)...">
        @if($genre)<input type="hidden" name="genre" value="{{ $genre }}">@endif
        <input type="hidden" name="ordering" value="{{ $ordering }}">
    </form>
    @if(auth()->check() && auth()->user()->isAdmin())
        <a href="{{ route('admin.settings.index') }}" class="mac-btn">
            <i class="hgi hgi-stroke hgi-key-01" aria-hidden="true"></i>
            <span>Atur API Key</span>
        </a>
    @endif
@endsection

@section('content')
    @if($mode === 'preview')
        <div class="mac-alert mac-alert-info">
            <div>
                <strong>Mode Pratinjau RAWG API Aktif:</strong> RAWG API Key belum dikonfigurasi.
                @if(auth()->check() && auth()->user()->isAdmin())
                    Masukkan API Key gratis dari <code>rawg.io/apidocs</code> di menu <strong>Pengaturan API</strong> untuk pencarian live ratusan ribu game.
                @else
                    Administrator dapat mengaktifkan pencarian live dengan memasukkan RAWG API Key di Panel Admin.
                @endif
            </div>
            @if(auth()->check() && auth()->user()->isAdmin())
                <a href="{{ route('admin.settings.index') }}" class="mac-btn mac-btn-sm mac-btn-primary">
                    <i class="hgi hgi-stroke hgi-settings-01" aria-hidden="true"></i>
                    <span>Konfigurasi Key</span>
                </a>
            @endif
        </div>
    @elseif($mode === 'live')
        <div class="mac-alert mac-alert-success">
            <span style="display:inline-flex; align-items:center; gap:8px;">
                <i class="hgi hgi-stroke hgi-checkmark-circle-02" style="font-size:16px;" aria-hidden="true"></i>
                <span><strong>Terhubung Live ke RAWG API</strong> &mdash; Menampilkan {{ number_format($totalCount, 0, ',', '.') }} hasil yang cocok dari server RAWG.</span>
            </span>
        </div>
    @endif

    @if($errorMessage)
        <div class="mac-alert mac-alert-error">
            <span>{{ $errorMessage }}</span>
        </div>
    @endif

    <section class="mac-filter-bar" data-aos="fade-up" data-aos-duration="420">
        <form action="{{ route('catalog.rawg') }}" method="GET" class="mac-filter-form">
            @if($search)<input type="hidden" name="q" value="{{ $search }}">@endif
            <select name="genre" class="mac-select mac-filter-select" onchange="this.form.submit()">
                <option value="">Semua Genre</option>
                @foreach($genres as $g)
                    <option value="{{ $g->slug }}" {{ $genre === $g->slug ? 'selected' : '' }}>{{ $g->name }}</option>
                @endforeach
            </select>
            <select name="ordering" class="mac-select mac-filter-select" onchange="this.form.submit()">
                <option value="-metacritic" {{ $ordering === '-metacritic' ? 'selected' : '' }}>Metacritic Tertinggi</option>
                <option value="-added" {{ $ordering === '-added' ? 'selected' : '' }}>Paling Populer</option>
                <option value="-rating" {{ $ordering === '-rating' ? 'selected' : '' }}>Rating Tertinggi</option>
                <option value="-released" {{ $ordering === '-released' ? 'selected' : '' }}>Rilis Terbaru</option>
            </select>
            @if($search || $genre || $ordering !== '-metacritic')
                <a href="{{ route('catalog.rawg') }}" class="mac-btn mac-btn-sm">
                    <i class="hgi hgi-stroke hgi-filter-reset" aria-hidden="true"></i>
                    <span>Reset</span>
                </a>
            @endif
        </form>
        <span class="mac-badge mac-badge-indigo">
            <i class="hgi hgi-stroke hgi-globe-02" aria-hidden="true"></i>
            <span>GET /api/games</span>
        </span>
    </section>

    <section class="mac-game-grid">
        @forelse($results as $item)
            @php
                $rawgId = (int) ($item['id'] ?? 0);
                $localSlug = $localByRawgId[$rawgId] ?? null;
                $meta = $item['metacritic'] ?? null;
                $metaTone = $meta === null ? 'neutral' : ($meta >= 80 ? 'green' : ($meta >= 60 ? 'orange' : 'red'));
            @endphp
            <article class="mac-game-card" data-aos="fade-up" data-aos-duration="450" data-aos-delay="{{ ($loop->index % 4) * 50 }}">
                <div class="mac-media-frame">
                    <img src="{{ $item['background_image'] ?? '/images/covers/default-cover.svg' }}" alt="{{ $item['name'] ?? 'Game' }}" onerror="this.src='/images/covers/default-cover.svg'">
                </div>
                <div class="mac-game-body">
                    <div class="mac-game-meta">
                        <span>Rilis: {{ $item['released'] ?? 'TBA' }}</span>
                        @if($meta)
                            <span class="mac-metacritic mac-metacritic-{{ $metaTone }}">{{ $meta }}</span>
                        @endif
                    </div>

                    <h3 class="mac-game-title">{{ $item['name'] ?? 'Untitled' }}</h3>

                    <div style="display:flex; gap:5px; flex-wrap:wrap;">
                        @foreach(array_slice($item['genres'] ?? [], 0, 3) as $g)
                            <span class="mac-badge">{{ $g['name'] ?? '' }}</span>
                        @endforeach
                        @if($localSlug)
                            <span class="mac-badge mac-badge-green">
                                <i class="hgi hgi-stroke hgi-checkmark-circle-02" aria-hidden="true"></i>
                                <span>Di Katalog Lokal</span>
                            </span>
                        @endif
                    </div>

                    <div style="padding-top:2px;">
                        <x-star-rating :rating="(float) ($item['rating'] ?? 0)" size="sm" :decimals="1" />
                    </div>

                    <div class="mac-game-actions">
                        @if($localSlug)
                            <a href="{{ route('catalog.show', $localSlug) }}" class="mac-btn mac-btn-sm" style="flex:1;">
                                <i class="hgi hgi-stroke hgi-view" aria-hidden="true"></i>
                                <span>Buka</span>
                            </a>
                        @endif

                        @if(auth()->check() && auth()->user()->isAdmin())
                            <form action="{{ route('admin.games.import-rawg') }}" method="POST" style="flex:1;">
                                @csrf
                                <input type="hidden" name="rawg_id" value="{{ $rawgId }}">
                                <button type="submit" class="mac-btn mac-btn-sm mac-btn-primary" style="width:100%;">
                                    <i class="hgi hgi-stroke {{ $localSlug ? 'hgi-refresh' : 'hgi-cloud-download' }}" aria-hidden="true"></i>
                                    <span>{{ $localSlug ? 'Sinkron' : 'Impor Admin' }}</span>
                                </button>
                            </form>
                        @elseif(auth()->check())
                            <form action="{{ route('wishlist.store-rawg') }}" method="POST" style="flex:1;">
                                @csrf
                                <input type="hidden" name="rawg_id" value="{{ $rawgId }}">
                                <button type="submit" class="mac-btn mac-btn-sm mac-btn-soft" style="width:100%;">
                                    <i class="hgi hgi-stroke hgi-bookmark-add-02" aria-hidden="true"></i>
                                    <span>Wishlist</span>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="mac-btn mac-btn-sm mac-btn-soft" style="flex:1;">
                                <i class="hgi hgi-stroke hgi-login-01" aria-hidden="true"></i>
                                <span>Masuk</span>
                            </a>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="mac-card mac-card-padded" style="grid-column:1/-1; text-align:center;">
                Tidak ada hasil dari RAWG API untuk pencarian ini.
            </div>
        @endforelse
    </section>

    @if($mode === 'live' && ($hasPrev || $hasNext))
        @php
            $pageSize = 12;
            $shownCount = count($results);
            $fromItem = $shownCount > 0 ? (($page - 1) * $pageSize) + 1 : 0;
            $toItem = $shownCount > 0 ? ($fromItem + $shownCount - 1) : 0;
        @endphp
        <nav class="hui-pagination-minimal" aria-label="Navigasi halaman RAWG" data-aos="fade-up" data-aos-duration="380">
            <span class="hui-pagination-summary">
                {{ number_format($fromItem, 0, ',', '.') }} sampai {{ number_format($toItem, 0, ',', '.') }} dari {{ number_format($totalCount, 0, ',', '.') }} game
            </span>
            <div class="hui-pagination-nav">
                @if($hasPrev)
                    <a href="{{ route('catalog.rawg', ['q' => $search, 'genre' => $genre, 'ordering' => $ordering, 'page' => $page - 1]) }}" class="hui-pagination-link">
                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M10 3.5L5.5 8L10 12.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Sebelumnya</span>
                    </a>
                @else
                    <span class="hui-pagination-link is-disabled" aria-disabled="true">
                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M10 3.5L5.5 8L10 12.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Sebelumnya</span>
                    </span>
                @endif

                @if($hasNext)
                    <a href="{{ route('catalog.rawg', ['q' => $search, 'genre' => $genre, 'ordering' => $ordering, 'page' => $page + 1]) }}" class="hui-pagination-link">
                        <span>Berikutnya</span>
                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M6 3.5L10.5 8L6 12.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                @else
                    <span class="hui-pagination-link is-disabled" aria-disabled="true">
                        <span>Berikutnya</span>
                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M6 3.5L10.5 8L6 12.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                @endif
            </div>
        </nav>
    @endif
@endsection
