@extends('layouts.app')

@section('title', $isEdit ? 'Edit Game' : 'Tambah Game Baru')
@section('page_title', $isEdit ? 'Edit: ' . $game->title : 'Tambah Game Baru')
@section('page_subtitle', 'Formulir pengelolaan data katalog game bergaya macOS Settings Group Box')

@section('toolbar_actions')
    <a href="{{ route('admin.games.index') }}" class="mac-btn">
        <i class="hgi hgi-stroke hgi-arrow-left-02" aria-hidden="true"></i>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    @php
        $selectedGenres = old('genre_ids', $game->genres->pluck('id')->all());
        $selectedPlatforms = old('platform_ids', $game->platforms->pluck('id')->all());
    @endphp

    <form action="{{ $isEdit ? route('admin.games.update', $game) : route('admin.games.store') }}" method="POST">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="mac-group-box" data-aos="fade-up" data-aos-duration="460">
            <div class="mac-group-header">
                <h2 class="mac-group-title">Informasi Utama Game</h2>
                <button type="submit" class="mac-btn mac-btn-primary">
                    <i class="hgi hgi-stroke hgi-floppy-disk" aria-hidden="true"></i>
                    <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Game' }}</span>
                </button>
            </div>

            <div class="mac-form-row">
                <div>
                    <label class="mac-label">Judul Game *</label>
                    <span class="mac-help">Nama resmi game yang tampil di katalog.</span>
                </div>
                <input type="text" name="title" class="mac-input" value="{{ old('title', $game->title) }}" required>
            </div>

            <div class="mac-form-row">
                <div>
                    <label class="mac-label">Ringkasan Singkat</label>
                    <span class="mac-help">Maksimal 320 karakter untuk kartu katalog.</span>
                </div>
                <input type="text" name="summary" class="mac-input" value="{{ old('summary', $game->summary) }}">
            </div>

            <div class="mac-form-row">
                <div>
                    <label class="mac-label">Deskripsi Lengkap</label>
                    <span class="mac-help">Sinopsis, mekanik gameplay, dan informasi detail.</span>
                </div>
                <textarea name="description" class="mac-textarea">{{ old('description', $game->description) }}</textarea>
            </div>

            <div class="mac-form-row">
                <div>
                    <label class="mac-label">URL Sampul / Cover</label>
                    <span class="mac-help">Bisa path lokal (<code>/images/covers/...</code>) atau URL gambar.</span>
                </div>
                <input type="text" name="cover_image" class="mac-input" value="{{ old('cover_image', $game->cover_image) }}" placeholder="/images/covers/default-cover.svg">
            </div>

            <div class="mac-form-row">
                <div>
                    <label class="mac-label">Developer &amp; Publisher</label>
                    <span class="mac-help">Studio pengembang dan penerbit resmi.</span>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                    <input type="text" name="developer" class="mac-input" value="{{ old('developer', $game->developer) }}" placeholder="Developer">
                    <input type="text" name="publisher" class="mac-input" value="{{ old('publisher', $game->publisher) }}" placeholder="Publisher">
                </div>
            </div>

            <div class="mac-form-row">
                <div>
                    <label class="mac-label">Rilis, Skor &amp; Durasi</label>
                    <span class="mac-help">Tanggal rilis, Metacritic (0–100), Rating (0–5), durasi (jam).</span>
                </div>
                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(130px, 1fr)); gap:10px;">
                    <input type="date" name="release_date" class="mac-input" value="{{ old('release_date', $game->release_date?->format('Y-m-d')) }}">
                    <input type="number" name="metacritic" class="mac-input" min="0" max="100" value="{{ old('metacritic', $game->metacritic) }}" placeholder="Metacritic">
                    <input type="number" name="rating" class="mac-input" min="0" max="5" step="0.01" value="{{ old('rating', $game->rating) }}" placeholder="Rating (0-5)">
                    <input type="number" name="playtime" class="mac-input" min="0" value="{{ old('playtime', $game->playtime) }}" placeholder="Jam main">
                </div>
            </div>

            <div class="mac-form-row">
                <div>
                    <label class="mac-label">ESRB &amp; Website Resmi</label>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                    <input type="text" name="esrb_rating" class="mac-input" value="{{ old('esrb_rating', $game->esrb_rating) }}" placeholder="Everyone / Teen / Mature">
                    <input type="url" name="website_url" class="mac-input" value="{{ old('website_url', $game->website_url) }}" placeholder="https://...">
                </div>
            </div>

            <div class="mac-form-row">
                <div>
                    <label class="mac-label">Genre</label>
                    <span class="mac-help">Pilih satu atau lebih kategori genre.</span>
                </div>
                <div class="mac-check-grid">
                    @foreach($genres as $genre)
                        <label class="mac-check-pill">
                            <input type="checkbox" name="genre_ids[]" value="{{ $genre->id }}" {{ in_array($genre->id, $selectedGenres) ? 'checked' : '' }}>
                            <span>{{ $genre->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="mac-form-row">
                <div>
                    <label class="mac-label">Platform</label>
                    <span class="mac-help">Perangkat yang mendukung game ini.</span>
                </div>
                <div class="mac-check-grid">
                    @foreach($platforms as $platform)
                        <label class="mac-check-pill">
                            <input type="checkbox" name="platform_ids[]" value="{{ $platform->id }}" {{ in_array($platform->id, $selectedPlatforms) ? 'checked' : '' }}>
                            <span>{{ $platform->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="mac-form-row">
                <div>
                    <label class="mac-label">Visibilitas &amp; Sorotan</label>
                </div>
                <div style="display:flex; gap:16px; flex-wrap:wrap; padding-top:4px;">
                    <label style="display:inline-flex; align-items:center; gap:7px;">
                        <input type="checkbox" name="is_published" value="1" style="accent-color:var(--mac-blue);" {{ old('is_published', $game->is_published) ? 'checked' : '' }}>
                        <span>Publikasikan di katalog utama</span>
                    </label>
                    <label style="display:inline-flex; align-items:center; gap:7px;">
                        <input type="checkbox" name="is_featured" value="1" style="accent-color:var(--mac-blue);" {{ old('is_featured', $game->is_featured) ? 'checked' : '' }}>
                        <span>Jadikan Game Unggulan (Hero Banner)</span>
                    </label>
                </div>
            </div>
        </div>
    </form>
@endsection
