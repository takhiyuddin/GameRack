@extends('layouts.app')

@section('title', 'Kelola Katalog Game')
@section('page_title', 'Kelola Katalog Game')
@section('page_subtitle', 'Tambah, ubah, hapus, atau impor data game dari RAWG API')

@section('toolbar_actions')
    <form action="{{ route('admin.games.index') }}" method="GET" class="mac-search-pill">
        <i class="hgi hgi-stroke hgi-search-01" aria-hidden="true"></i>
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari game...">
    </form>
    <a href="{{ route('admin.games.create') }}" class="mac-btn mac-btn-primary">
        <i class="hgi hgi-stroke hgi-add-01" aria-hidden="true"></i>
        <span>Tambah Game</span>
    </a>
@endsection

@section('content')
    <section class="mac-filter-bar" data-aos="fade-up" data-aos-duration="420">
        <div class="mac-segmented">
            <a href="{{ route('admin.games.index', ['q' => $search]) }}" class="mac-segment {{ $source === '' ? 'active' : '' }}">Semua Sumber</a>
            <a href="{{ route('admin.games.index', ['q' => $search, 'source' => 'rawg']) }}" class="mac-segment {{ $source === 'rawg' ? 'active' : '' }}">Dari RAWG API</a>
            <a href="{{ route('admin.games.index', ['q' => $search, 'source' => 'local']) }}" class="mac-segment {{ $source === 'local' ? 'active' : '' }}">Input Manual</a>
        </div>

        <form action="{{ route('admin.games.import-rawg') }}" method="POST" style="display:flex; gap:8px; align-items:center;">
            @csrf
            <input type="number" name="rawg_id" class="mac-input" style="width:185px;" placeholder="Impor cepat RAWG ID (mis. 3498)" required>
            <button type="submit" class="mac-btn mac-btn-soft">
                <i class="hgi hgi-stroke hgi-cloud-download" aria-hidden="true"></i>
                <span>Impor RAWG ID</span>
            </button>
        </form>
    </section>

    <section class="mac-group-box" data-aos="fade-up" data-aos-duration="460" data-aos-delay="60">
        <div class="mac-table-wrap">
            <table class="mac-table">
                <thead>
                    <tr>
                        <th>Game</th>
                        <th>Genre</th>
                        <th>Metacritic</th>
                        <th>Wishlist</th>
                        <th>Status</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($games as $game)
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <img src="{{ $game->cover_image ?: '/images/covers/default-cover.svg' }}" alt="{{ $game->title }}" style="width:56px; height:34px; object-fit:cover; border-radius:6px; border:1px solid var(--mac-border);">
                                    <div>
                                        <strong>{{ $game->title }}</strong>
                                        @if($game->is_featured)<span class="mac-badge mac-badge-blue" style="margin-left:4px;">Unggulan</span>@endif
                                        <br>
                                        <span style="font-size:11.5px; color:var(--mac-text-tertiary);">{{ $game->developer ?: '-' }} &middot; {{ strtoupper($game->source) }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="display:flex; gap:4px; flex-wrap:wrap;">
                                    @foreach($game->genres->take(2) as $g)
                                        <span class="mac-badge">{{ $g->name }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                @if($game->metacritic)
                                    <span class="mac-metacritic mac-metacritic-{{ $game->metacriticTone() }}">{{ $game->metacritic }}</span>
                                @else
                                    <span class="mac-badge">-</span>
                                @endif
                            </td>
                            <td><strong>{{ $game->wishlists_count }}</strong></td>
                            <td>
                                <span class="mac-badge {{ $game->is_published ? 'mac-badge-green' : 'mac-badge-orange' }}">
                                    {{ $game->is_published ? 'Publik' : 'Draft' }}
                                </span>
                            </td>
                            <td style="text-align:right; white-space:nowrap;">
                                <a href="{{ route('catalog.show', $game->slug) }}" class="mac-btn mac-btn-sm">
                                    <i class="hgi hgi-stroke hgi-view" aria-hidden="true"></i>
                                    <span>Lihat</span>
                                </a>
                                <a href="{{ route('admin.games.edit', $game) }}" class="mac-btn mac-btn-sm mac-btn-soft">
                                    <i class="hgi hgi-stroke hgi-pencil-edit-02" aria-hidden="true"></i>
                                    <span>Edit</span>
                                </a>
                                <form action="{{ route('admin.games.destroy', $game) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus game {{ $game->title }} secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="mac-btn mac-btn-sm mac-btn-danger">
                                        <i class="hgi hgi-stroke hgi-delete-02" aria-hidden="true"></i>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center; color:var(--mac-text-tertiary); padding:24px;">Belum ada data game.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @if($games->hasPages())
        <div class="mac-pagination">
            <span>Menampilkan {{ $games->firstItem() }}–{{ $games->lastItem() }} dari {{ $games->total() }} game</span>
            <div style="display:flex; gap:6px;">
                @if(! $games->onFirstPage())<a href="{{ $games->previousPageUrl() }}" class="mac-btn mac-btn-sm">Sebelumnya</a>@endif
                @if($games->hasMorePages())<a href="{{ $games->nextPageUrl() }}" class="mac-btn mac-btn-sm">Berikutnya</a>@endif
            </div>
        </div>
    @endif
@endsection
