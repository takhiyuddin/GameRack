@extends('layouts.app')

@section('title', 'Dashboard Administrator')
@section('page_title', 'Dashboard Administrator')
@section('page_subtitle', 'Ringkasan sistem backend katalog game, wishlist pengguna, dan integrasi RAWG API')

@section('toolbar_actions')
    <a href="{{ route('admin.games.create') }}" class="mac-btn mac-btn-primary">
        <i class="hgi hgi-stroke hgi-add-01" aria-hidden="true"></i>
        <span>Tambah Game</span>
    </a>
    <a href="{{ route('catalog.rawg') }}" class="mac-btn mac-btn-soft">
        <i class="hgi hgi-stroke hgi-cloud-download" aria-hidden="true"></i>
        <span>Impor dari RAWG</span>
    </a>
@endsection

@section('content')
    @if(! $hasRawgKey)
        <div class="mac-alert mac-alert-info">
            <span><strong>RAWG API Key belum dikonfigurasi:</strong> Tambahkan API Key gratis dari <code>rawg.io/apidocs</code> pada menu Pengaturan API untuk mengaktifkan sinkronisasi live.</span>
            <a href="{{ route('admin.settings.index') }}" class="mac-btn mac-btn-sm mac-btn-primary">
                <i class="hgi hgi-stroke hgi-key-01" aria-hidden="true"></i>
                <span>Atur Sekarang</span>
            </a>
        </div>
    @endif

    <section class="mac-kpi-grid" data-aos="fade-up" data-aos-duration="450">
        <div class="mac-kpi-card">
            <div class="mac-kpi-label" style="display:flex; align-items:center; justify-content:space-between;">
                <span>Total Katalog Game</span>
                <i class="hgi hgi-stroke hgi-game-controller-03" style="font-size:16px; color:var(--mac-blue);" aria-hidden="true"></i>
            </div>
            <div class="mac-kpi-value">{{ $stats['games'] }}</div>
            <div class="mac-kpi-sub">{{ $stats['published_games'] }} dipublikasikan &middot; {{ $stats['rawg_games'] }} dari RAWG</div>
        </div>
        <div class="mac-kpi-card">
            <div class="mac-kpi-label" style="display:flex; align-items:center; justify-content:space-between;">
                <span>Total Entri Wishlist</span>
                <i class="hgi hgi-stroke hgi-bookmark-02" style="font-size:16px; color:var(--mac-indigo);" aria-hidden="true"></i>
            </div>
            <div class="mac-kpi-value">{{ $stats['wishlists'] }}</div>
            <div class="mac-kpi-sub">Tersimpan oleh seluruh anggota</div>
        </div>
        <div class="mac-kpi-card">
            <div class="mac-kpi-label" style="display:flex; align-items:center; justify-content:space-between;">
                <span>Genre &amp; Platform</span>
                <i class="hgi hgi-stroke hgi-tag-01" style="font-size:16px; color:var(--mac-green);" aria-hidden="true"></i>
            </div>
            <div class="mac-kpi-value">{{ $stats['genres'] }} / {{ $stats['platforms'] }}</div>
            <div class="mac-kpi-sub">{{ $stats['genres'] }} genre &middot; {{ $stats['platforms'] }} platform</div>
        </div>
        <div class="mac-kpi-card">
            <div class="mac-kpi-label" style="display:flex; align-items:center; justify-content:space-between;">
                <span>Pengguna &amp; Ulasan</span>
                <i class="hgi hgi-stroke hgi-user-multiple" style="font-size:16px; color:var(--mac-orange);" aria-hidden="true"></i>
            </div>
            <div class="mac-kpi-value">{{ $stats['users'] }}</div>
            <div class="mac-kpi-sub">{{ $stats['reviews'] }} ulasan komunitas</div>
        </div>
    </section>

    <section class="mac-two-col">
        <div class="mac-group-box" data-aos="fade-up" data-aos-duration="460" data-aos-delay="50">
            <div class="mac-group-header">
                <h2 class="mac-group-title">Game Terpopuler di Wishlist</h2>
                <a href="{{ route('admin.games.index') }}" class="mac-btn mac-btn-sm">Kelola Semua</a>
            </div>
            <div class="mac-table-wrap">
                <table class="mac-table">
                    <thead>
                        <tr>
                            <th>Judul Game</th>
                            <th>Metacritic</th>
                            <th>Wishlist</th>
                            <th>Sumber</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topWishlisted as $game)
                            <tr>
                                <td>
                                    <strong>{{ $game->title }}</strong><br>
                                    <span style="font-size:11.5px; color:var(--mac-text-tertiary);">{{ $game->developer ?: '-' }}</span>
                                </td>
                                <td>
                                    @if($game->metacritic)
                                        <span class="mac-metacritic mac-metacritic-{{ $game->metacriticTone() }}">{{ $game->metacritic }}</span>
                                    @else
                                        <span class="mac-badge">-</span>
                                    @endif
                                </td>
                                <td><strong>{{ $game->wishlists_count }}</strong></td>
                                <td><span class="mac-badge {{ $game->source === 'rawg' ? 'mac-badge-indigo' : '' }}">{{ strtoupper($game->source) }}</span></td>
                                <td>
                                    <a href="{{ route('admin.games.edit', $game) }}" class="mac-btn mac-btn-sm">
                                        <i class="hgi hgi-stroke hgi-pencil-edit-02" aria-hidden="true"></i>
                                        <span>Edit</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mac-group-box" data-aos="fade-up" data-aos-duration="460" data-aos-delay="100">
            <div class="mac-group-header">
                <h2 class="mac-group-title">Log Sinkronisasi RAWG API</h2>
                <a href="{{ route('admin.settings.index') }}" class="mac-btn mac-btn-sm">Pengaturan</a>
            </div>
            <div class="mac-table-wrap">
                <table class="mac-table">
                    <thead>
                        <tr>
                            <th>Endpoint / Query</th>
                            <th>Status</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSyncLogs as $log)
                            <tr>
                                <td>
                                    <strong>{{ $log->query ?: $log->endpoint }}</strong><br>
                                    <span style="font-size:11.5px; color:var(--mac-text-tertiary);">{{ $log->message }}</span>
                                </td>
                                <td>
                                    <span class="mac-badge {{ $log->status === 'success' ? 'mac-badge-green' : 'mac-badge-red' }}">
                                        {{ $log->status === 'success' ? 'Sukses' : 'Gagal' }}
                                    </span>
                                </td>
                                <td style="font-size:11.5px; color:var(--mac-text-tertiary); white-space:nowrap;">
                                    {{ $log->created_at->format('d M H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" style="text-align:center; color:var(--mac-text-tertiary);">Belum ada log sinkronisasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="mac-group-box" data-aos="fade-up" data-aos-duration="480" data-aos-delay="120">
        <div class="mac-group-header">
            <h2 class="mac-group-title">Ulasan Pengguna Terbaru</h2>
            <a href="{{ route('admin.moderation.index') }}" class="mac-btn mac-btn-sm">Moderasi</a>
        </div>
        <div class="mac-table-wrap">
            <table class="mac-table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Game</th>
                        <th>Rating</th>
                        <th>Komentar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentReviews as $review)
                        <tr>
                            <td><strong>{{ $review->user->name }}</strong></td>
                            <td>{{ $review->game->title }}</td>
                            <td>
                                <span class="mac-badge mac-badge-orange">
                                    <i class="hgi hgi-stroke hgi-star" aria-hidden="true"></i>
                                    <span>{{ $review->rating }}/5</span>
                                </span>
                            </td>
                            <td style="color:var(--mac-text-secondary);">{{ \Illuminate\Support\Str::limit($review->comment, 90) }}</td>
                            <td>
                                <span class="mac-badge {{ $review->is_approved ? 'mac-badge-green' : 'mac-badge-red' }}">
                                    {{ $review->is_approved ? 'Tampil' : 'Disembunyikan' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align:center; color:var(--mac-text-tertiary);">Belum ada ulasan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
