@extends('layouts.app')

@section('title', 'Pengaturan & RAWG API')
@section('page_title', 'Pengaturan Situs & Integrasi RAWG API')
@section('page_subtitle', 'Konfigurasi API Key pihak ketiga (RAWG) dan informasi koneksi database')

@section('content')
    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mac-group-box" data-aos="fade-up" data-aos-duration="460">
            <div class="mac-group-header">
                <h2 class="mac-group-title">Konfigurasi RAWG Video Games Database API</h2>
                <span class="mac-badge {{ $hasApiKey ? 'mac-badge-green' : 'mac-badge-orange' }}">
                    <i class="hgi hgi-stroke hgi-key-01" aria-hidden="true"></i>
                    <span>{{ $hasApiKey ? 'API Key Terpasang' : 'Mode Pratinjau' }}</span>
                </span>
            </div>

            <div class="mac-form-row">
                <div>
                    <label class="mac-label">RAWG API Key</label>
                    <span class="mac-help">Daftar gratis di <code>rawg.io/apidocs</code> lalu tempelkan key Anda di sini.</span>
                </div>
                <input type="text" name="rawg_api_key" class="mac-input" value="{{ old('rawg_api_key', $settings['rawg_api_key']) }}" placeholder="Contoh: a1b2c3d4e5f6...">
            </div>

            <div class="mac-form-row">
                <div>
                    <label class="mac-label">Nama Situs</label>
                </div>
                <input type="text" name="site_name" class="mac-input" value="{{ old('site_name', $settings['site_name']) }}" required>
            </div>

            <div class="mac-form-row">
                <div>
                    <label class="mac-label">Tagline Situs</label>
                </div>
                <input type="text" name="site_tagline" class="mac-input" value="{{ old('site_tagline', $settings['site_tagline']) }}">
            </div>

            <div class="mac-form-row">
                <div>
                    <label class="mac-label">Jumlah Game per Halaman</label>
                </div>
                <input type="number" name="items_per_page" class="mac-input" min="6" max="24" value="{{ old('items_per_page', $settings['items_per_page']) }}" style="max-width:140px;">
            </div>

            <div style="padding:14px 18px; display:flex; justify-content:flex-end; gap:8px; background:var(--mac-surface-secondary);">
                <button type="submit" class="mac-btn mac-btn-primary">
                    <i class="hgi hgi-stroke hgi-floppy-disk" aria-hidden="true"></i>
                    <span>Simpan Pengaturan</span>
                </button>
            </div>
        </div>
    </form>

    <div class="mac-group-box" data-aos="fade-up" data-aos-duration="460" data-aos-delay="80">
        <div class="mac-group-header">
            <h2 class="mac-group-title">Uji Koneksi RAWG API &amp; Info Sistem</h2>
            <form action="{{ route('admin.settings.test-rawg') }}" method="POST">
                @csrf
                <button type="submit" class="mac-btn mac-btn-soft">
                    <i class="hgi hgi-stroke hgi-refresh" aria-hidden="true"></i>
                    <span>Uji Koneksi RAWG API</span>
                </button>
            </form>
        </div>
        <table class="mac-table">
            <tr><td style="width:220px; color:var(--mac-text-tertiary);">Base URL API Pihak Ketiga</td><td><code>https://api.rawg.io/api</code></td></tr>
            <tr><td style="color:var(--mac-text-tertiary);">Koneksi Database Aktif</td><td><strong>{{ strtoupper($dbConnection) }}</strong> (<code>{{ $dbName }}</code>)</td></tr>
            <tr><td style="color:var(--mac-text-tertiary);">Framework &amp; PHP</td><td>Laravel {{ app()->version() }} &middot; PHP {{ PHP_VERSION }}</td></tr>
            <tr><td style="color:var(--mac-text-tertiary);">Tema &amp; Ikon UI</td><td>macOS 27 UI Kit (Light Mode Liquid Glass) &middot; Hugeicons Stroke Rounded</td></tr>
        </table>
    </div>
@endsection
