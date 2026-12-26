<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', \App\Models\Setting::getValue('site_name', 'GameRack')) — Katalog Game & Wishlist</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <script>if(!window.matchMedia||!window.matchMedia('(prefers-reduced-motion: reduce)').matches){document.documentElement.classList.add('aos-ready');}</script>
    <link rel="stylesheet" href="https://use.hugeicons.com/font/icons.css">
    <link rel="stylesheet" href="{{ asset('css/macos27.css') }}?v={{ filemtime(public_path('css/macos27.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/aos-motion.css') }}?v={{ filemtime(public_path('css/aos-motion.css')) }}">
</head>
<body>
@php
    $siteName = \App\Models\Setting::getValue('site_name', 'GameRack');
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
    $wishlistCount = auth()->check() ? auth()->user()->wishlists()->count() : 0;

    $isExploreGroupActive = request()->routeIs('catalog.index', 'catalog.show') && request()->has('sort');
    $isAdminCatalogActive = request()->routeIs('admin.dashboard', 'admin.games.*', 'admin.genres.*', 'admin.platforms.*');
    $isAdminSettingsActive = request()->routeIs('admin.moderation.*', 'admin.users.*', 'admin.settings.*');

    $pageIcon = 'hgi-home-01';
    if (request()->routeIs('home')) {
        $pageIcon = 'hgi-home-01';
    } elseif (request()->routeIs('catalog.index', 'catalog.show')) {
        $pageIcon = 'hgi-grid-view';
    } elseif (request()->routeIs('catalog.rawg')) {
        $pageIcon = 'hgi-globe-02';
    } elseif (request()->routeIs('wishlist.*')) {
        $pageIcon = 'hgi-bookmark-02';
    } elseif (request()->routeIs('profile.*')) {
        $pageIcon = 'hgi-user-circle';
    } elseif (request()->routeIs('about')) {
        $pageIcon = 'hgi-information-circle';
    } elseif (request()->routeIs('admin.dashboard')) {
        $pageIcon = 'hgi-dashboard-square-01';
    } elseif (request()->routeIs('admin.games.*')) {
        $pageIcon = 'hgi-game-controller-03';
    } elseif (request()->routeIs('admin.genres.*')) {
        $pageIcon = 'hgi-tag-01';
    } elseif (request()->routeIs('admin.platforms.*')) {
        $pageIcon = 'hgi-computer';
    } elseif (request()->routeIs('admin.moderation.*')) {
        $pageIcon = 'hgi-comment-01';
    } elseif (request()->routeIs('admin.users.*')) {
        $pageIcon = 'hgi-user-multiple';
    } elseif (request()->routeIs('admin.settings.*')) {
        $pageIcon = 'hgi-settings-01';
    }
@endphp

<div class="mac-shell" id="app-shell">
    <div class="hui-sidebar-backdrop" id="sidebar-backdrop"></div>

    {{-- HeroUI Pro Sidebar --}}
    <aside class="hui-sidebar" id="hui-sidebar" aria-label="Navigasi Utama">
        <a href="{{ route('home') }}" class="hui-brand">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo {{ $siteName }}" class="hui-brand-logo">
            <span class="hui-brand-title">{{ $siteName }}</span>
        </a>

        <nav class="hui-nav">
            {{-- Top-level Primary Items: Beranda & Katalog Game --}}
            <a href="{{ route('home') }}"
               class="hui-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                <span class="hui-nav-left">
                    <i class="hgi hgi-stroke hgi-home-01" aria-hidden="true"></i>
                    <span>Beranda</span>
                </span>
            </a>

            <a href="{{ route('catalog.index') }}"
               class="hui-nav-item {{ request()->routeIs('catalog.index', 'catalog.show') && !request()->has('sort') ? 'active' : '' }}">
                <span class="hui-nav-left">
                    <i class="hgi hgi-stroke hgi-grid-view" aria-hidden="true"></i>
                    <span>Katalog Game</span>
                </span>
            </a>

            @if($isAdmin)
                {{-- Collapsible Group 1 (Admin: Katalog & Data) --}}
                <div class="hui-accordion" data-open="{{ $isAdminCatalogActive || !$isAdminSettingsActive ? 'true' : 'false' }}">
                    <button type="button" class="hui-nav-item hui-accordion-trigger" aria-expanded="{{ $isAdminCatalogActive || !$isAdminSettingsActive ? 'true' : 'false' }}">
                        <span class="hui-nav-left">
                            <i class="hgi hgi-stroke hgi-analytics-01" aria-hidden="true"></i>
                            <span>Kelola Katalog</span>
                        </span>
                        <i class="hgi hgi-stroke hgi-arrow-down-01 hui-chevron hui-chevron-open" aria-hidden="true"></i>
                        <i class="hgi hgi-stroke hgi-arrow-right-01 hui-chevron hui-chevron-closed" aria-hidden="true"></i>
                    </button>
                    <ul class="hui-sublist">
                        <li class="hui-subitem-row {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <a href="{{ route('admin.dashboard') }}" class="hui-subitem-link">Dashboard</a>
                            <button type="button" class="hui-more-btn" data-url="{{ route('admin.dashboard') }}" data-label="Dashboard" aria-label="Menu Dashboard">
                                <i class="hgi hgi-stroke hgi-more-vertical" aria-hidden="true"></i>
                            </button>
                        </li>
                        <li class="hui-subitem-row {{ request()->routeIs('admin.games.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.games.index') }}" class="hui-subitem-link">Kelola Game</a>
                            <button type="button" class="hui-more-btn" data-url="{{ route('admin.games.index') }}" data-create-url="{{ route('admin.games.create') }}" data-label="Kelola Game" aria-label="Menu Kelola Game">
                                <i class="hgi hgi-stroke hgi-more-vertical" aria-hidden="true"></i>
                            </button>
                        </li>
                        <li class="hui-subitem-row {{ request()->routeIs('admin.genres.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.genres.index') }}" class="hui-subitem-link">Kelola Genre</a>
                            <button type="button" class="hui-more-btn" data-url="{{ route('admin.genres.index') }}" data-label="Kelola Genre" aria-label="Menu Kelola Genre">
                                <i class="hgi hgi-stroke hgi-more-vertical" aria-hidden="true"></i>
                            </button>
                        </li>
                        <li class="hui-subitem-row {{ request()->routeIs('admin.platforms.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.platforms.index') }}" class="hui-subitem-link">Kelola Platform</a>
                            <button type="button" class="hui-more-btn" data-url="{{ route('admin.platforms.index') }}" data-label="Kelola Platform" aria-label="Menu Kelola Platform">
                                <i class="hgi hgi-stroke hgi-more-vertical" aria-hidden="true"></i>
                            </button>
                        </li>
                    </ul>
                </div>
            @else
                {{-- Collapsible Group 1 (User/Guest: Jelajah Cepat) --}}
                <div class="hui-accordion" data-open="true">
                    <button type="button" class="hui-nav-item hui-accordion-trigger" aria-expanded="true">
                        <span class="hui-nav-left">
                            <i class="hgi hgi-stroke hgi-analytics-01" aria-hidden="true"></i>
                            <span>Jelajah</span>
                        </span>
                        <i class="hgi hgi-stroke hgi-arrow-down-01 hui-chevron hui-chevron-open" aria-hidden="true"></i>
                        <i class="hgi hgi-stroke hgi-arrow-right-01 hui-chevron hui-chevron-closed" aria-hidden="true"></i>
                    </button>
                    <ul class="hui-sublist">
                        <li class="hui-subitem-row {{ request('sort') === 'rating' ? 'active' : '' }}">
                            <a href="{{ route('catalog.index', ['sort' => 'rating']) }}" class="hui-subitem-link">Rating Tertinggi</a>
                            <button type="button" class="hui-more-btn" data-url="{{ route('catalog.index', ['sort' => 'rating']) }}" data-label="Rating Tertinggi" aria-label="Menu Rating Tertinggi">
                                <i class="hgi hgi-stroke hgi-more-vertical" aria-hidden="true"></i>
                            </button>
                        </li>
                        <li class="hui-subitem-row {{ request('sort') === 'metacritic' ? 'active' : '' }}">
                            <a href="{{ route('catalog.index', ['sort' => 'metacritic']) }}" class="hui-subitem-link">Metacritic Terbaik</a>
                            <button type="button" class="hui-more-btn" data-url="{{ route('catalog.index', ['sort' => 'metacritic']) }}" data-label="Metacritic Terbaik" aria-label="Menu Metacritic Terbaik">
                                <i class="hgi hgi-stroke hgi-more-vertical" aria-hidden="true"></i>
                            </button>
                        </li>
                        <li class="hui-subitem-row {{ request('sort') === 'newest' ? 'active' : '' }}">
                            <a href="{{ route('catalog.index', ['sort' => 'newest']) }}" class="hui-subitem-link">Rilis Terbaru</a>
                            <button type="button" class="hui-more-btn" data-url="{{ route('catalog.index', ['sort' => 'newest']) }}" data-label="Rilis Terbaru" aria-label="Menu Rilis Terbaru">
                                <i class="hgi hgi-stroke hgi-more-vertical" aria-hidden="true"></i>
                            </button>
                        </li>
                    </ul>
                </div>
            @endif

            {{-- Single Item with Green Pill Badge (like "Tracker [New]") --}}
            <a href="{{ route('catalog.rawg') }}" class="hui-nav-item {{ request()->routeIs('catalog.rawg') ? 'active' : '' }}">
                <span class="hui-nav-left">
                    <i class="hgi hgi-stroke hgi-globe-02" aria-hidden="true"></i>
                    <span>Eksplorasi RAWG</span>
                </span>
                <span class="hui-pill-new">API</span>
            </a>

            {{-- Wishlist Item --}}
            <a href="{{ route('wishlist.index') }}" class="hui-nav-item {{ request()->routeIs('wishlist.*') ? 'active' : '' }}">
                <span class="hui-nav-left">
                    <i class="hgi hgi-stroke hgi-bookmark-02" aria-hidden="true"></i>
                    <span>Wishlist Saya</span>
                </span>
                @auth
                    <span class="hui-pill-count">{{ $wishlistCount }}</span>
                @endauth
            </a>

            @auth
                {{-- Profil Item --}}
                <a href="{{ route('profile.edit') }}" class="hui-nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <span class="hui-nav-left">
                        <i class="hgi hgi-stroke hgi-user-circle" aria-hidden="true"></i>
                        <span>Profil Saya</span>
                    </span>
                </a>
            @endauth

            {{-- Tentang Kami Item --}}
            <a href="{{ route('about') }}" class="hui-nav-item {{ request()->routeIs('about') ? 'active' : '' }}">
                <span class="hui-nav-left">
                    <i class="hgi hgi-stroke hgi-information-circle" aria-hidden="true"></i>
                    <span>Tentang Kami</span>
                </span>
            </a>

            @if($isAdmin)
                {{-- Collapsible Group 2 (Admin: Pengaturan) --}}
                <div class="hui-accordion" data-open="{{ $isAdminSettingsActive ? 'true' : 'false' }}">
                    <button type="button" class="hui-nav-item hui-accordion-trigger" aria-expanded="{{ $isAdminSettingsActive ? 'true' : 'false' }}">
                        <span class="hui-nav-left">
                            <i class="hgi hgi-stroke hgi-settings-01" aria-hidden="true"></i>
                            <span>Pengaturan</span>
                        </span>
                        <i class="hgi hgi-stroke hgi-arrow-down-01 hui-chevron hui-chevron-open" aria-hidden="true"></i>
                        <i class="hgi hgi-stroke hgi-arrow-right-01 hui-chevron hui-chevron-closed" aria-hidden="true"></i>
                    </button>
                    <ul class="hui-sublist">
                        <li class="hui-subitem-row {{ request()->routeIs('admin.moderation.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.moderation.index') }}" class="hui-subitem-link">Wishlist &amp; Ulasan</a>
                            <button type="button" class="hui-more-btn" data-url="{{ route('admin.moderation.index') }}" data-label="Wishlist & Ulasan" aria-label="Menu Wishlist & Ulasan">
                                <i class="hgi hgi-stroke hgi-more-vertical" aria-hidden="true"></i>
                            </button>
                        </li>
                        <li class="hui-subitem-row {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.users.index') }}" class="hui-subitem-link">Pengguna</a>
                            <button type="button" class="hui-more-btn" data-url="{{ route('admin.users.index') }}" data-label="Pengguna" aria-label="Menu Pengguna">
                                <i class="hgi hgi-stroke hgi-more-vertical" aria-hidden="true"></i>
                            </button>
                        </li>
                        <li class="hui-subitem-row {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.settings.index') }}" class="hui-subitem-link">Pengaturan API</a>
                            <button type="button" class="hui-more-btn" data-url="{{ route('admin.settings.index') }}" data-label="Pengaturan API" aria-label="Menu Pengaturan API">
                                <i class="hgi hgi-stroke hgi-more-vertical" aria-hidden="true"></i>
                            </button>
                        </li>
                    </ul>
                </div>
            @endif
        </nav>

        {{-- Footer Utility Actions (matching Help & Information + Log out) --}}
        <div class="hui-sidebar-footer">
            <div class="hui-info-card" id="hui-info-card">
                @auth
                    <div style="font-weight:600; color:#18181B; margin-bottom:2px;">{{ auth()->user()->name }}</div>
                    <div style="margin-bottom:4px;">{{ auth()->user()->email }}</div>
                    <span class="mac-badge {{ $isAdmin ? 'mac-badge-blue' : '' }}">
                        {{ $isAdmin ? 'Administrator' : 'Anggota' }}
                    </span>
                @else
                    <div style="font-weight:600; color:#18181B; margin-bottom:2px;">{{ $siteName }}</div>
                    <div>Katalog Game &amp; Wishlist berbasis Laravel + RAWG API.</div>
                @endauth
            </div>

            <button type="button" class="hui-nav-item" id="hui-info-toggle">
                <span class="hui-nav-left">
                    <i class="hgi hgi-stroke hgi-help-circle" aria-hidden="true"></i>
                    <span>Bantuan &amp; Informasi</span>
                </span>
            </button>

            @auth
                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="hui-nav-item">
                        <span class="hui-nav-left">
                            <i class="hgi hgi-stroke hgi-logout-01" aria-hidden="true"></i>
                            <span>Keluar</span>
                        </span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="hui-nav-item">
                    <span class="hui-nav-left">
                        <i class="hgi hgi-stroke hgi-login-01" aria-hidden="true"></i>
                        <span>Masuk</span>
                    </span>
                </a>
                <a href="{{ route('register') }}" class="hui-nav-item">
                    <span class="hui-nav-left">
                        <i class="hgi hgi-stroke hgi-user-add-01" aria-hidden="true"></i>
                        <span>Daftar</span>
                    </span>
                </a>
            @endauth
        </div>
    </aside>

    {{-- Floating Popover for Sub-item Three-Dot Menu --}}
    <div class="hui-popover" id="hui-subitem-popover" role="menu" aria-hidden="true">
        <a href="#" class="hui-popover-item" id="hui-pop-open" role="menuitem">
            <i class="hgi hgi-stroke hgi-link-square-02" aria-hidden="true"></i>
            <span>Buka</span>
        </a>
        <a href="#" target="_blank" rel="noopener" class="hui-popover-item" id="hui-pop-tab" role="menuitem">
            <i class="hgi hgi-stroke hgi-copy-01" aria-hidden="true"></i>
            <span>Buka di Tab Baru</span>
        </a>
        <button type="button" class="hui-popover-item" id="hui-pop-copy" role="menuitem">
            <i class="hgi hgi-stroke hgi-link-01" aria-hidden="true"></i>
            <span>Salin Tautan</span>
        </button>
    </div>

    {{-- Main Workspace --}}
    <main class="mac-main">
        <header class="hui-topbar">
            <div class="hui-topbar-left">
                <button type="button" class="hui-sidebar-toggle" id="sidebar-toggle-btn" title="Tampilkan / Sembunyikan Sidebar" aria-label="Toggle Sidebar">
                    <i class="hgi hgi-stroke hgi-sidebar-left" aria-hidden="true"></i>
                </button>
                @yield('topbar_left_action')
                <div class="hui-page-heading">
                    <i class="hgi hgi-stroke {{ $pageIcon }}" aria-hidden="true"></i>
                    <h1 class="mac-toolbar-title">@yield('page_title', 'Katalog Game')</h1>
                </div>
                @yield('topbar_left_extra')
            </div>
            <div class="mac-toolbar-actions">
                @yield('toolbar_actions')
            </div>
        </header>

        <div class="hui-content gr-page-transition">
            @if(session('success'))
                <div class="mac-alert mac-alert-success" id="flash-success">
                    <span style="display:inline-flex; align-items:center; gap:8px;">
                        <i class="hgi hgi-stroke hgi-checkmark-circle-02" style="font-size:16px;" aria-hidden="true"></i>
                        <span>{{ session('success') }}</span>
                    </span>
                    <button type="button" class="mac-btn-close" aria-label="Tutup" onclick="this.parentElement.remove()">
                        <i class="hgi hgi-stroke hgi-cancel-01" aria-hidden="true"></i>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="mac-alert mac-alert-error" id="flash-error">
                    <span>{{ session('error') }}</span>
                    <button type="button" class="mac-btn-close" aria-label="Tutup" onclick="this.parentElement.remove()">
                        <i class="hgi hgi-stroke hgi-cancel-01" aria-hidden="true"></i>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="mac-alert mac-alert-error">
                    <div>
                        <strong>Periksa kembali input Anda:</strong>
                        <ul style="margin:4px 0 0 18px; padding:0;">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" class="mac-btn-close" aria-label="Tutup" onclick="this.parentElement.remove()">
                        <i class="hgi hgi-stroke hgi-cancel-01" aria-hidden="true"></i>
                    </button>
                </div>
            @endif

            @yield('content')
        </div>

        <footer class="hui-footer" data-aos="fade-in" data-aos-duration="420">
            <div class="hui-footer-inner">
                <div class="hui-footer-top">
                    <div class="hui-footer-brand">
                        <a href="{{ route('home') }}" class="hui-footer-logo-link">
                            <img src="{{ asset('images/logo.jpg') }}" alt="Logo {{ $siteName }}" class="hui-footer-logo">
                            <span class="hui-footer-name">{{ $siteName }}</span>
                        </a>
                        <p class="hui-footer-desc">
                            Katalog game terkurasi dan manajemen wishlist pribadi dengan sinkronisasi data langsung dari RAWG Video Games Database.
                        </p>
                    </div>

                    <div class="hui-footer-cols">
                        <div class="hui-footer-col">
                            <h3 class="hui-footer-heading">Navigasi</h3>
                            <ul class="hui-footer-links">
                                <li><a href="{{ route('home') }}">Beranda</a></li>
                                <li><a href="{{ route('catalog.index') }}">Katalog Game</a></li>
                                <li><a href="{{ route('catalog.rawg') }}">Eksplorasi RAWG API</a></li>
                                @auth
                                    <li><a href="{{ route('wishlist.index') }}">Wishlist Saya</a></li>
                                    <li><a href="{{ route('profile.edit') }}">Profil Saya</a></li>
                                @else
                                    <li><a href="{{ route('login') }}">Masuk</a></li>
                                    <li><a href="{{ route('register') }}">Daftar Akun</a></li>
                                @endauth
                            </ul>
                        </div>

                        <div class="hui-footer-col">
                            <h3 class="hui-footer-heading">Kategori Populer</h3>
                            <ul class="hui-footer-links">
                                <li><a href="{{ route('catalog.index', ['sort' => 'featured']) }}">Unggulan</a></li>
                                <li><a href="{{ route('catalog.index', ['sort' => 'metacritic']) }}">Skor Metacritic</a></li>
                                <li><a href="{{ route('catalog.index', ['sort' => 'rating']) }}">Rating Tertinggi</a></li>
                                <li><a href="{{ route('catalog.index', ['sort' => 'latest']) }}">Rilis Terbaru</a></li>
                            </ul>
                        </div>

                        <div class="hui-footer-col">
                            <h3 class="hui-footer-heading">Tentang</h3>
                            <ul class="hui-footer-links hui-footer-meta">
                                <li><a href="{{ route('about') }}">Tentang Kami (Tim S1SI02)</a></li>
                                <li>Final Project Pemrograman Web Lanjut</li>
                                <li>Laravel 13 &amp; MySQL</li>
                                @if($isAdmin)
                                    <li><a href="{{ route('admin.dashboard') }}">Panel Administrator</a></li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="hui-footer-bottom">
                    <span>&copy; {{ date('Y') }} {{ $siteName }}. Hak cipta dilindungi.</span>
                    <span class="hui-footer-attribution">Data game didukung oleh RAWG Video Games Database API</span>
                </div>
            </div>
        </footer>
    </main>
</div>

<script>
(function () {
    var shell = document.getElementById('app-shell');
    var toggleBtn = document.getElementById('sidebar-toggle-btn');
    var backdrop = document.getElementById('sidebar-backdrop');
    var infoToggle = document.getElementById('hui-info-toggle');
    var infoCard = document.getElementById('hui-info-card');
    var popover = document.getElementById('hui-subitem-popover');
    var popOpen = document.getElementById('hui-pop-open');
    var popTab = document.getElementById('hui-pop-tab');
    var popCopy = document.getElementById('hui-pop-copy');
    var activeMoreBtn = null;
    var activeRow = null;
    var activeUrl = '';

    // 1. Sidebar toggle (desktop collapse & mobile sheet)
    if (toggleBtn && shell) {
        toggleBtn.addEventListener('click', function () {
            if (window.innerWidth <= 980) {
                shell.classList.toggle('mobile-sidebar-open');
            } else {
                shell.classList.toggle('sidebar-collapsed');
            }
        });
    }

    if (backdrop && shell) {
        backdrop.addEventListener('click', function () {
            shell.classList.remove('mobile-sidebar-open');
        });
    }

    // 2. Collapsible sidebar accordion groups
    document.querySelectorAll('.hui-accordion-trigger').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var accordion = btn.closest('.hui-accordion');
            if (!accordion) return;
            var isOpen = accordion.getAttribute('data-open') === 'true';
            accordion.setAttribute('data-open', isOpen ? 'false' : 'true');
            btn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
            closePopover();
        });
    });

    // 3. Three-dot sub-item popover menu
    function closePopover() {
        if (popover) {
            popover.classList.remove('open');
            popover.setAttribute('aria-hidden', 'true');
        }
        if (activeRow) {
            activeRow.classList.remove('menu-open');
        }
        activeMoreBtn = null;
        activeRow = null;
    }

    document.querySelectorAll('.hui-more-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            if (activeMoreBtn === btn && popover.classList.contains('open')) {
                closePopover();
                return;
            }

            closePopover();
            activeMoreBtn = btn;
            activeRow = btn.closest('.hui-subitem-row');
            activeUrl = btn.getAttribute('data-url') || '#';

            if (activeRow) activeRow.classList.add('menu-open');
            popOpen.setAttribute('href', activeUrl);
            popTab.setAttribute('href', activeUrl);

            var rect = btn.getBoundingClientRect();
            popover.classList.add('open');
            popover.setAttribute('aria-hidden', 'false');

            var top = rect.bottom + 6;
            var left = rect.left - 8;
            if (top + popover.offsetHeight > window.innerHeight - 12) {
                top = rect.top - popover.offsetHeight - 6;
            }
            popover.style.top = Math.max(8, top) + 'px';
            popover.style.left = Math.max(8, left) + 'px';
        });
    });

    if (popCopy) {
        popCopy.addEventListener('click', function () {
            if (activeUrl && navigator.clipboard) {
                navigator.clipboard.writeText(activeUrl);
            }
            closePopover();
        });
    }

    document.addEventListener('click', function (e) {
        if (popover && popover.classList.contains('open') && !popover.contains(e.target)) {
            closePopover();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closePopover();
            if (shell) shell.classList.remove('mobile-sidebar-open');
            const topbar = document.querySelector('.hui-topbar');
            if (topbar) topbar.classList.remove('mobile-search-open');
        }
    });

    // 4. Mobile search icon toggle
    const mobileSearchToggle = document.getElementById('mobile-search-toggle');
    if (mobileSearchToggle) {
        const topbar = mobileSearchToggle.closest('.hui-topbar');
        mobileSearchToggle.addEventListener('click', function () {
            if (!topbar) return;
            const isOpen = topbar.classList.toggle('mobile-search-open');
            mobileSearchToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            if (isOpen) {
                const input = topbar.querySelector('.mac-search-pill input');
                if (input) input.focus();
            }
        });
    }

    // 5. Help & Information toggle
    if (infoToggle && infoCard) {
        infoToggle.addEventListener('click', function () {
            infoCard.classList.toggle('open');
        });
    }
})();
</script>
<script src="{{ asset('js/aos-motion.js') }}?v={{ filemtime(public_path('js/aos-motion.js')) }}"></script>
</body>
</html>
