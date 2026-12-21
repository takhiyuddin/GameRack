@extends('layouts.app')

@section('title', 'Wishlist Saya')
@section('page_title', 'Wishlist Saya')
@section('page_subtitle', 'Kelola daftar game incaran, status bermain, prioritas, dan target harga')

@section('toolbar_actions')
    <a href="{{ route('catalog.index') }}" class="mac-btn">
        <i class="hgi hgi-stroke hgi-grid-view" aria-hidden="true"></i>
        <span>Jelajah Katalog</span>
    </a>
    <a href="{{ route('catalog.rawg') }}" class="mac-btn mac-btn-soft">
        <i class="hgi hgi-stroke hgi-globe-02" aria-hidden="true"></i>
        <span>Cari di RAWG API</span>
    </a>
@endsection

@section('content')
    <section class="mac-filter-bar" data-aos="fade-up" data-aos-duration="420">
        <div class="mac-segmented">
            <a href="{{ route('wishlist.index') }}" class="mac-segment {{ $status === '' ? 'active' : '' }}">Semua ({{ $counts['all'] }})</a>
            @foreach(\App\Models\Wishlist::STATUSES as $key => $label)
                <a href="{{ route('wishlist.index', array_filter(['status' => $key, 'priority' => $priority])) }}"
                   class="mac-segment {{ $status === $key ? 'active' : '' }}">
                    {{ $label }} ({{ $counts[$key] ?? 0 }})
                </a>
            @endforeach
        </div>

        <form action="{{ route('wishlist.index') }}" method="GET" style="display:flex; gap:8px; align-items:center;">
            @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
            <select name="priority" class="mac-select" style="width:auto;" onchange="this.form.submit()">
                <option value="">Semua Prioritas</option>
                @foreach(\App\Models\Wishlist::PRIORITIES as $key => $label)
                    <option value="{{ $key }}" {{ $priority === $key ? 'selected' : '' }}>Prioritas {{ $label }}</option>
                @endforeach
            </select>
        </form>
    </section>

    @if($wishlists->isEmpty())
        <div class="mac-card mac-card-padded" style="text-align:center; padding:42px 20px;">
            <h3 style="margin:0 0 6px 0;">Wishlist masih kosong</h3>
            <p style="color:var(--mac-text-secondary); margin:0 0 14px 0;">Tambahkan game dari katalog lokal atau langsung dari RAWG API untuk memantau progres bermain Anda.</p>
            <a href="{{ route('catalog.index') }}" class="mac-btn mac-btn-primary">
                <i class="hgi hgi-stroke hgi-grid-view" aria-hidden="true"></i>
                <span>Buka Katalog Game</span>
            </a>
        </div>
    @else
        <div style="display:flex; flex-direction:column; gap:12px;">
            @foreach($wishlists as $item)
                @php
                    $prioBadge = match($item->priority) {
                        'high' => 'mac-badge-red',
                        'medium' => 'mac-badge-orange',
                        default => 'mac-badge-green',
                    };
                @endphp
                <div class="mac-group-box" data-aos="fade-up" data-aos-duration="450" data-aos-delay="{{ min($loop->index * 50, 200) }}">
                    <div class="mac-group-header">
                        <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                            <a href="{{ route('catalog.show', $item->game->slug) }}" style="font-weight:700; font-size:15px;">{{ $item->game->title }}</a>
                            <span class="mac-badge mac-badge-blue">{{ $item->statusLabel() }}</span>
                            <span class="mac-badge {{ $prioBadge }}">Prioritas {{ $item->priorityLabel() }}</span>
                            @if($item->target_price)
                                <span class="mac-badge">Target Rp {{ number_format($item->target_price, 0, ',', '.') }}</span>
                            @endif
                        </div>
                        <form action="{{ route('wishlist.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus {{ $item->game->title }} dari wishlist?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="mac-btn mac-btn-sm mac-btn-danger">
                                <i class="hgi hgi-stroke hgi-delete-02" aria-hidden="true"></i>
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>

                    <div style="display:grid; grid-template-columns: 180px minmax(0, 1fr); gap:16px; padding:14px 18px; align-items:start;">
                        <a href="{{ route('catalog.show', $item->game->slug) }}" class="mac-media-frame" style="border-radius:10px; border:1px solid var(--mac-border);">
                            <img src="{{ $item->game->cover_image ?: '/images/covers/default-cover.svg' }}" alt="{{ $item->game->title }}" onerror="this.src='/images/covers/default-cover.svg'">
                        </a>

                        <form action="{{ route('wishlist.update', $item) }}" method="POST" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap:10px; align-items:end;">
                            @csrf
                            @method('PUT')
                            <div>
                                <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Status</label>
                                <select name="status" class="mac-select">
                                    @foreach(\App\Models\Wishlist::STATUSES as $val => $label)
                                        <option value="{{ $val }}" {{ $item->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Prioritas</label>
                                <select name="priority" class="mac-select">
                                    @foreach(\App\Models\Wishlist::PRIORITIES as $val => $label)
                                        <option value="{{ $val }}" {{ $item->priority === $val ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Target Harga (Rp)</label>
                                <input type="number" name="target_price" class="mac-input" min="0" step="1000" value="{{ $item->target_price }}" placeholder="Opsional">
                            </div>
                            <div style="grid-column: 1 / -1; display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                                <input type="text" name="notes" class="mac-input" style="flex:1; min-width:220px;" value="{{ $item->notes }}" placeholder="Catatan pribadi untuk game ini...">
                                <button type="submit" class="mac-btn mac-btn-primary">
                                    <i class="hgi hgi-stroke hgi-floppy-disk" aria-hidden="true"></i>
                                    <span>Simpan</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
