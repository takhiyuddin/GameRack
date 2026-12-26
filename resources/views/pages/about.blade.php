@extends('layouts.app')

@section('title', 'Tentang Kami')
@section('page_title', 'Tentang Kami')

@section('toolbar_actions')
    <a href="{{ route('home') }}" class="mac-btn">
        <i class="hgi hgi-stroke hgi-home-01" aria-hidden="true"></i>
        <span>Beranda</span>
    </a>
    <a href="{{ route('catalog.index') }}" class="mac-btn mac-btn-primary">
        <i class="hgi hgi-stroke hgi-grid-view" aria-hidden="true"></i>
        <span>Katalog Game</span>
    </a>
@endsection

@section('content')
    {{-- Pengenalan Proyek --}}
    <section class="mac-card mac-card-padded" data-aos="fade-up" data-aos-duration="440">
        <div style="display:flex; align-items:center; gap:14px; flex-wrap:wrap; margin-bottom:12px;">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo GameRack" style="width:48px; height:48px; border-radius:12px; object-fit:cover; border:1px solid var(--mac-border);">
            <div>
                <div class="mac-eyebrow">Final Project &middot; Pemrograman Web Lanjut &middot; Kelas S1SI02</div>
                <h2 style="font-size:22px; font-weight:700; letter-spacing:-0.025em; margin:2px 0 0 0;">Katalog Game dan Wishlist (GameRack)</h2>
            </div>
        </div>
        <p style="font-size:14px; color:var(--mac-text-secondary); margin:0 0 14px 0; max-width:820px;">
            Aplikasi web <strong>Katalog Game dan Wishlist</strong> dibangun untuk memudahkan pemain menemukan informasi game terbaru, melihat skor Metacritic dan rating komunitas, membaca detail game berbahasa Indonesia yang terintegrasi dengan <strong>RAWG Video Games Database API</strong>, serta mengelola daftar wishlist, status bermain, dan ulasan pribadi.
        </p>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <span class="mac-badge mac-badge-blue">Laravel 13 &amp; PHP 8.4</span>
            <span class="mac-badge mac-badge-green">MySQL / MariaDB</span>
            <span class="mac-badge mac-badge-indigo">RAWG API</span>
            <span class="mac-badge">Light Mode UI</span>
            <span class="mac-badge">Dosen: Irma Rofni Wulandari, S.Pd., M.Eng.</span>
        </div>
    </section>

    {{-- Tim Pengembang (Kelas S1SI02) --}}
    <section class="mac-group-box" data-aos="fade-up" data-aos-duration="440" data-aos-delay="40">
        <div class="mac-group-header">
            <h3 class="mac-group-title">Tim Pengembang (Kelas S1SI02)</h3>
            <span class="mac-badge mac-badge-blue">{{ count($team) }} Anggota</span>
        </div>
        <div class="mac-table-wrap">
            <table class="mac-table">
                <thead>
                    <tr>
                        <th>Anggota</th>
                        <th>NIM</th>
                        <th>Kelas</th>
                        <th>Pembagian Tugas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($team as $member)
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <span class="mac-avatar" style="background:{{ $member['color'] }};">{{ $member['initials'] }}</span>
                                    <span style="font-weight:600; color:var(--mac-text-primary);">{{ $member['name'] }}</span>
                                </div>
                            </td>
                            <td style="font-variant-numeric:tabular-nums; color:var(--mac-text-secondary);">{{ $member['nim'] }}</td>
                            <td><span class="mac-badge">S1SI02</span></td>
                            <td style="color:var(--mac-text-secondary);">{{ $member['role'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- Daftar Halaman & Referensi Proyek --}}
    <div class="mac-two-col" data-aos="fade-up" data-aos-duration="440" data-aos-delay="80">
        <section class="mac-group-box">
            <div class="mac-group-header">
                <h3 class="mac-group-title">Daftar Halaman Aplikasi</h3>
                <span class="mac-badge">9 Halaman</span>
            </div>
            <div class="mac-table-wrap">
                <table class="mac-table">
                    <tbody>
                        <tr>
                            <td style="font-weight:600;"><a href="{{ route('home') }}">Beranda</a></td>
                            <td style="color:var(--mac-text-secondary);">Sorotan utama, statistik katalog, genre, dan rilis terbaru.</td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;"><a href="{{ route('catalog.index') }}">Katalog Game</a></td>
                            <td style="color:var(--mac-text-secondary);">Pencarian, filter genre &amp; platform, pengurutan, dan paginasi.</td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;"><a href="{{ route('catalog.index') }}">Detail Game</a></td>
                            <td style="color:var(--mac-text-secondary);">Informasi lengkap game, terjemahan ID/EN, wishlist, dan ulasan.</td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;"><a href="{{ route('register') }}">Registrasi</a></td>
                            <td style="color:var(--mac-text-secondary);">Pendaftaran akun anggota baru berbasis session Laravel.</td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;"><a href="{{ route('login') }}">Login</a></td>
                            <td style="color:var(--mac-text-secondary);">Autentikasi pengguna dan pemisahan peran Administrator/Anggota.</td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;"><a href="{{ route('wishlist.index') }}">Wishlist</a></td>
                            <td style="color:var(--mac-text-secondary);">CRUD daftar game incaran, status bermain, prioritas, dan target harga.</td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;"><a href="{{ auth()->check() ? route('profile.edit') : route('login') }}">Profil</a></td>
                            <td style="color:var(--mac-text-secondary);">Pengelolaan data diri, warna avatar, kata sandi, dan ringkasan aktivitas.</td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;"><a href="{{ auth()->check() && auth()->user()->isAdmin() ? route('admin.dashboard') : route('login') }}">Dashboard Admin</a></td>
                            <td style="color:var(--mac-text-secondary);">Statistik sistem, CRUD game/genre/platform, moderasi, dan RAWG API.</td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;"><a href="{{ route('about') }}">Tentang Kami</a></td>
                            <td style="color:var(--mac-text-secondary);">Informasi proyek, anggota kelompok S1SI02, dan referensi pengembangan.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <div style="display:flex; flex-direction:column; gap:14px;">
            <section class="mac-group-box">
                <div class="mac-group-header">
                    <h3 class="mac-group-title">Referensi Proyek</h3>
                    <span class="mac-badge mac-badge-green">3 Sumber</span>
                </div>
                <div style="display:flex; flex-direction:column;">
                    @foreach($references as $ref)
                        <div style="padding:14px 18px; border-bottom:1px solid var(--mac-separator);">
                            <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:4px;">
                                <span style="font-weight:700; font-size:14px;">{{ $ref['name'] }}</span>
                                <a href="{{ $ref['url'] }}" target="_blank" rel="noopener noreferrer" class="mac-btn mac-btn-sm mac-btn-soft">
                                    <span>Kunjungi</span>
                                    <i class="hgi hgi-stroke hgi-link-square-02" aria-hidden="true"></i>
                                </a>
                            </div>
                            <div style="font-size:12px; color:var(--mac-blue); margin-bottom:4px;">{{ $ref['url'] }}</div>
                            <p style="margin:0; font-size:12.5px; color:var(--mac-text-secondary);">{{ $ref['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="mac-card mac-card-padded">
                <div class="mac-eyebrow" style="margin-bottom:8px;">Ringkasan Data Saat Ini</div>
                <div style="display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:10px;">
                    <div style="padding:10px 12px; border-radius:10px; background:var(--mac-surface-secondary); border:1px solid var(--mac-separator);">
                        <div style="font-size:11.5px; color:var(--mac-text-tertiary);">Game Terpublikasi</div>
                        <div style="font-size:20px; font-weight:700;">{{ number_format($stats['games']) }}</div>
                    </div>
                    <div style="padding:10px 12px; border-radius:10px; background:var(--mac-surface-secondary); border:1px solid var(--mac-separator);">
                        <div style="font-size:11.5px; color:var(--mac-text-tertiary);">Genre &amp; Platform</div>
                        <div style="font-size:20px; font-weight:700;">{{ $stats['genres'] }} / {{ $stats['platforms'] }}</div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
