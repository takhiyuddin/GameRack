@extends('layouts.app')

@section('title', 'Moderasi Wishlist & Ulasan')
@section('page_title', 'Moderasi Wishlist & Ulasan')
@section('page_subtitle', 'Pantau aktivitas wishlist anggota dan moderasi ulasan komunitas')

@section('content')
    <section class="mac-filter-bar">
        <div class="mac-segmented">
            <a href="{{ route('admin.moderation.index') }}" class="mac-segment {{ $status === '' ? 'active' : '' }}">Semua Wishlist</a>
            @foreach(\App\Models\Wishlist::STATUSES as $key => $label)
                <a href="{{ route('admin.moderation.index', ['status' => $key]) }}" class="mac-segment {{ $status === $key ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
        </div>
    </section>

    <section class="mac-group-box">
        <div class="mac-group-header">
            <h2 class="mac-group-title">Daftar Wishlist Pengguna ({{ $wishlists->total() }})</h2>
        </div>
        <div class="mac-table-wrap">
            <table class="mac-table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Game</th>
                        <th>Status</th>
                        <th>Prioritas</th>
                        <th>Target Harga</th>
                        <th>Catatan</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wishlists as $item)
                        <tr>
                            <td><strong>{{ $item->user->name }}</strong></td>
                            <td><a href="{{ route('catalog.show', $item->game->slug) }}" style="color:var(--mac-blue); font-weight:600;">{{ $item->game->title }}</a></td>
                            <td><span class="mac-badge mac-badge-blue">{{ $item->statusLabel() }}</span></td>
                            <td><span class="mac-badge">{{ $item->priorityLabel() }}</span></td>
                            <td>{{ $item->target_price ? 'Rp ' . number_format($item->target_price, 0, ',', '.') : '-' }}</td>
                            <td style="color:var(--mac-text-secondary);">{{ \Illuminate\Support\Str::limit($item->notes ?: '-', 55) }}</td>
                            <td style="text-align:right;">
                                <form action="{{ route('admin.moderation.wishlists.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus entri wishlist ini?')">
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
                        <tr><td colspan="7" style="text-align:center; color:var(--mac-text-tertiary); padding:20px;">Belum ada entri wishlist.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.pagination', ['paginator' => $wishlists, 'label' => 'wishlist', 'embedded' => true])
    </section>

    <section class="mac-group-box">
        <div class="mac-group-header">
            <h2 class="mac-group-title">Moderasi Ulasan Komunitas ({{ $reviews->total() }})</h2>
        </div>
        <div class="mac-table-wrap">
            <table class="mac-table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Game</th>
                        <th>Rating</th>
                        <th>Ulasan</th>
                        <th>Status</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        <tr>
                            <td><strong>{{ $review->user->name }}</strong></td>
                            <td>{{ $review->game->title }}</td>
                            <td>
                                <span class="mac-badge mac-badge-orange">
                                    <i class="hgi hgi-stroke hgi-star" aria-hidden="true"></i>
                                    <span>{{ $review->rating }}/5</span>
                                </span>
                            </td>
                            <td style="color:var(--mac-text-secondary);">{{ $review->comment }}</td>
                            <td>
                                <span class="mac-badge {{ $review->is_approved ? 'mac-badge-green' : 'mac-badge-red' }}">
                                    {{ $review->is_approved ? 'Tampil' : 'Disembunyikan' }}
                                </span>
                            </td>
                            <td style="text-align:right; white-space:nowrap;">
                                <form action="{{ route('admin.moderation.reviews.toggle', $review) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="mac-btn mac-btn-sm mac-btn-soft">
                                        <i class="hgi hgi-stroke {{ $review->is_approved ? 'hgi-view-off' : 'hgi-view' }}" aria-hidden="true"></i>
                                        <span>{{ $review->is_approved ? 'Sembunyikan' : 'Tampilkan' }}</span>
                                    </button>
                                </form>
                                <form action="{{ route('admin.moderation.reviews.destroy', $review) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus ulasan ini permanen?')">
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
                        <tr><td colspan="6" style="text-align:center; color:var(--mac-text-tertiary); padding:20px;">Belum ada ulasan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.pagination', ['paginator' => $reviews, 'label' => 'ulasan', 'embedded' => true])
    </section>
@endsection
