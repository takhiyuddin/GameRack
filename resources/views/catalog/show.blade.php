@extends('layouts.app')

@section('title', $game->title)
@section('page_title', $game->title)
@section('page_subtitle', ($game->developer ?: 'Studio') . ' • Rilis ' . ($game->release_date ? $game->release_date->format('d M Y') : 'TBA'))

@section('toolbar_actions')
    @if(auth()->check() && auth()->user()->isAdmin())
        <a href="{{ route('admin.games.edit', $game) }}" class="mac-btn mac-btn-soft">
            <i class="hgi hgi-stroke hgi-pencil-edit-02" aria-hidden="true"></i>
            <span>Edit Game</span>
        </a>
    @endif
@endsection

@section('content')
    <div style="display:flex; justify-content:flex-start;">
        <a href="{{ route('catalog.index') }}" class="mac-btn mac-btn-sm">
            <i class="hgi hgi-stroke hgi-arrow-left-02" aria-hidden="true"></i>
            <span>Katalog</span>
        </a>
    </div>

    <section class="mac-two-col">
        {{-- Left Column: Cover, Description, Reviews --}}
        <div style="display:flex; flex-direction:column; gap:14px;">
            <div class="mac-card" style="overflow:hidden;" data-aos="fade-up" data-aos-duration="480">
                <div class="mac-media-frame">
                    <img src="{{ $game->cover_image ?: '/images/covers/default-cover.svg' }}" alt="{{ $game->title }}" onerror="this.src='/images/covers/default-cover.svg'">
                </div>
                <div class="mac-card-padded">
                    <div style="display:flex; align-items:center; gap:14px; flex-wrap:wrap; margin-bottom:14px;">
                        <x-star-rating :rating="$game->rating" size="md" :decimals="2" />
                        @if($game->metacritic)
                            <span class="mac-meta-inline">
                                <span>Metacritic</span>
                                <span class="mac-metacritic mac-metacritic-{{ $game->metacriticTone() }}">{{ $game->metacritic }}</span>
                            </span>
                        @endif
                        <span style="font-size:12.5px; color:var(--mac-text-tertiary);">{{ $game->playtime }} jam rata-rata &middot; {{ $game->wishlists_count }} wishlist</span>
                    </div>

                    <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:8px; flex-wrap:wrap;">
                        <h2 style="font-size:18px; margin:0;">Tentang Game</h2>
                        @if($game->hasTranslationToggle())
                            <div class="mac-lang-toggle" role="group" aria-label="Pilih bahasa deskripsi">
                                <button type="button" class="mac-lang-btn active" data-lang="id">Indonesia</button>
                                <button type="button" class="mac-lang-btn" data-lang="en">English</button>
                            </div>
                        @endif
                    </div>

                    <p id="game-desc-id" style="color:var(--mac-text-secondary); margin:0; white-space:pre-line;">{{ $game->localizedDescription('id') }}</p>
                    @if($game->hasTranslationToggle())
                        <p id="game-desc-en" style="color:var(--mac-text-secondary); margin:0; white-space:pre-line; display:none;">{{ $game->localizedDescription('en') }}</p>
                        <script>
                            (function () {
                                const btns = document.querySelectorAll('.mac-lang-btn');
                                const descId = document.getElementById('game-desc-id');
                                const descEn = document.getElementById('game-desc-en');
                                btns.forEach(function (btn) {
                                    btn.addEventListener('click', function () {
                                        const lang = btn.getAttribute('data-lang');
                                        btns.forEach(function (b) { b.classList.toggle('active', b === btn); });
                                        if (descId && descEn) {
                                            descId.style.display = lang === 'id' ? '' : 'none';
                                            descEn.style.display = lang === 'en' ? '' : 'none';
                                        }
                                    });
                                });
                            })();
                        </script>
                    @endif
                </div>
            </div>

            {{-- Ulasan Pengguna (CRUD Review) --}}
            @php
                $communityAvg = $game->reviews->count() > 0 ? round((float) $game->reviews->avg('rating'), 2) : null;
                $selectedRating = (int) old('rating', $userReview?->rating ?? 5);
                $pickerStarPath = 'M12 2.25c.46 0 .88.26 1.08.67l2.36 4.78 5.28.77c.46.07.84.39.98.83.14.44.02.92-.31 1.24l-3.82 3.72.9 5.26c.08.46-.11.92-.48 1.19-.38.27-.88.31-1.29.09L12 18.32l-4.7 2.48c-.41.22-.91.18-1.29-.09-.37-.27-.56-.73-.48-1.19l.9-5.26-3.82-3.72a1.2 1.2 0 0 1-.31-1.24c.14-.44.52-.76.98-.83l5.28-.77 2.36-4.78c.2-.41.62-.67 1.08-.67Z';
            @endphp
            <div class="mac-group-box" data-aos="fade-up" data-aos-duration="480" data-aos-delay="60">
                <div class="mac-group-header">
                    <h3 class="mac-group-title">Ulasan Pengguna ({{ $game->reviews->count() }})</h3>
                    @if($communityAvg !== null)
                        <div style="display:inline-flex; align-items:center; gap:8px;">
                            <span style="font-size:12px; color:var(--mac-text-tertiary);">Rata-rata komunitas</span>
                            <x-star-rating :rating="$communityAvg" size="sm" :decimals="1" />
                        </div>
                    @endif
                </div>

                @auth
                    <form action="{{ route('reviews.store', $game->slug) }}" method="POST" style="padding:16px 18px; border-bottom:1px solid var(--mac-separator); background:var(--mac-surface-secondary);">
                        @csrf
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:10px; flex-wrap:wrap;">
                            <strong style="font-size:13px;">{{ $userReview ? 'Perbarui Ulasan Anda' : 'Tulis Ulasan Anda' }}</strong>
                            <div style="display:inline-flex; align-items:center; gap:8px;">
                                <span style="font-size:12px; color:var(--mac-text-tertiary);">Rating Anda:</span>
                                <div class="mac-star-picker" role="radiogroup" aria-label="Pilih rating 1 sampai 5 bintang">
                                    @for($i = 5; $i >= 1; $i--)
                                        <input type="radio" id="review-star-{{ $i }}" name="rating" value="{{ $i }}" {{ $selectedRating === $i ? 'checked' : '' }} required>
                                        <label for="review-star-{{ $i }}" title="{{ $i }} bintang">
                                            <svg viewBox="0 0 24 24" width="18" height="18"><path d="{{ $pickerStarPath }}" /></svg>
                                        </label>
                                    @endfor
                                </div>
                            </div>
                        </div>
                        <textarea name="comment" class="mac-textarea" placeholder="Bagikan pendapat Anda tentang gameplay, cerita, atau performa game ini..." required>{{ old('comment', $userReview?->comment) }}</textarea>
                        <div style="margin-top:10px; display:flex; justify-content:flex-end;">
                            <button type="submit" class="mac-btn mac-btn-primary">
                                <i class="hgi hgi-stroke hgi-floppy-disk" aria-hidden="true"></i>
                                <span>{{ $userReview ? 'Simpan Perubahan' : 'Kirim Ulasan' }}</span>
                            </button>
                        </div>
                    </form>
                @else
                    <div style="padding:14px 18px; border-bottom:1px solid var(--mac-separator); display:flex; justify-content:space-between; align-items:center;">
                        <span style="color:var(--mac-text-secondary);">Masuk untuk menulis ulasan dan memberi rating.</span>
                        <a href="{{ route('login') }}" class="mac-btn mac-btn-sm mac-btn-primary">
                            <i class="hgi hgi-stroke hgi-login-01" aria-hidden="true"></i>
                            <span>Masuk</span>
                        </a>
                    </div>
                @endauth

                @forelse($game->reviews as $review)
                    <div style="padding:14px 18px; border-bottom:1px solid var(--mac-separator);">
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:6px;">
                            <div style="display:flex; align-items:center; gap:8px;">
                                <div class="mac-avatar" @style([
                                    'width: 26px',
                                    'height: 26px',
                                    'font-size: 11px',
                                    'background: ' . ($review->user->avatar_color ?? '#007AFF'),
                                ])>
                                    {{ $review->user->initials() }}
                                </div>
                                <strong>{{ $review->user->name }}</strong>
                                <x-star-rating :rating="$review->rating" size="sm" :decimals="1" />
                            </div>
                            <div style="display:flex; align-items:center; gap:8px;">
                                <span style="font-size:11.5px; color:var(--mac-text-tertiary);">{{ $review->created_at->format('d M Y') }}</span>
                                @if(auth()->check() && (auth()->id() === $review->user_id || auth()->user()->isAdmin()))
                                    <form action="{{ route('reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="mac-btn mac-btn-sm mac-btn-danger">
                                            <i class="hgi hgi-stroke hgi-delete-02" aria-hidden="true"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                        <p style="margin:0; color:var(--mac-text-secondary);">{{ $review->comment }}</p>
                    </div>
                @empty
                    <div style="padding:20px 18px; color:var(--mac-text-tertiary); text-align:center;">Belum ada ulasan untuk game ini.</div>
                @endforelse
            </div>
        </div>

        {{-- Right Column: Wishlist Control + Metadata --}}
        <div style="display:flex; flex-direction:column; gap:14px;">
            <div class="mac-group-box" data-aos="fade-up" data-aos-duration="480" data-aos-delay="80">
                <div class="mac-group-header">
                    <h3 class="mac-group-title">Status Wishlist Saya</h3>
                </div>
                <div style="padding:16px 18px;">
                    @auth
                        <form action="{{ $wishlistItem ? route('wishlist.update', $wishlistItem) : route('wishlist.store') }}" method="POST" style="display:flex; flex-direction:column; gap:10px;">
                            @csrf
                            @if($wishlistItem) @method('PUT') @else <input type="hidden" name="game_id" value="{{ $game->id }}"> @endif

                            <div>
                                <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Status Main</label>
                                <select name="status" class="mac-select">
                                    @foreach(\App\Models\Wishlist::STATUSES as $val => $label)
                                        <option value="{{ $val }}" {{ ($wishlistItem?->status ?? 'want_to_play') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Prioritas</label>
                                <select name="priority" class="mac-select">
                                    @foreach(\App\Models\Wishlist::PRIORITIES as $val => $label)
                                        <option value="{{ $val }}" {{ ($wishlistItem?->priority ?? 'medium') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Target Harga (Rp)</label>
                                <input type="number" name="target_price" class="mac-input" min="0" step="1000" value="{{ old('target_price', $wishlistItem?->target_price) }}" placeholder="Contoh: 350000">
                            </div>

                            <div>
                                <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Catatan Pribadi</label>
                                <textarea name="notes" class="mac-textarea" style="min-height:70px;" placeholder="Catatan diskon, DLC, atau progres main...">{{ old('notes', $wishlistItem?->notes) }}</textarea>
                            </div>

                            <button type="submit" class="mac-btn mac-btn-primary" style="width:100%;">
                                <i class="hgi hgi-stroke {{ $wishlistItem ? 'hgi-floppy-disk' : 'hgi-bookmark-add-02' }}" aria-hidden="true"></i>
                                <span>{{ $wishlistItem ? 'Perbarui Wishlist' : 'Simpan ke Wishlist' }}</span>
                            </button>
                        </form>

                        @if($wishlistItem)
                            <form action="{{ route('wishlist.destroy', $wishlistItem) }}" method="POST" style="margin-top:8px;" onsubmit="return confirm('Hapus game ini dari wishlist Anda?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="mac-btn mac-btn-danger" style="width:100%;">
                                    <i class="hgi hgi-stroke hgi-delete-02" aria-hidden="true"></i>
                                    <span>Hapus dari Wishlist</span>
                                </button>
                            </form>
                        @endif
                    @else
                        <p style="margin:0 0 12px 0; color:var(--mac-text-secondary);">Masuk ke akun Anda untuk menyimpan game ini ke daftar wishlist beserta catatan target harga.</p>
                        <a href="{{ route('login') }}" class="mac-btn mac-btn-primary" style="width:100%;">
                            <i class="hgi hgi-stroke hgi-login-01" aria-hidden="true"></i>
                            <span>Masuk Sekarang</span>
                        </a>
                    @endauth
                </div>
            </div>

            <div class="mac-group-box" data-aos="fade-up" data-aos-duration="480" data-aos-delay="120">
                <div class="mac-group-header">
                    <h3 class="mac-group-title">Informasi Teknis</h3>
                </div>
                <table class="mac-table">
                    <tr><td style="color:var(--mac-text-tertiary); width:115px;">Developer</td><td><strong>{{ $game->developer ?: '-' }}</strong></td></tr>
                    <tr><td style="color:var(--mac-text-tertiary);">Publisher</td><td>{{ $game->publisher ?: '-' }}</td></tr>
                    <tr><td style="color:var(--mac-text-tertiary);">Tanggal Rilis</td><td>{{ $game->release_date ? $game->release_date->format('d F Y') : 'TBA' }}</td></tr>
                    <tr><td style="color:var(--mac-text-tertiary);">ESRB</td><td>{{ $game->esrb_rating ?: '-' }}</td></tr>
                    <tr><td style="color:var(--mac-text-tertiary);">RAWG ID</td><td>{{ $game->rawg_id ?: 'Lokal' }}</td></tr>
                    <tr>
                        <td style="color:var(--mac-text-tertiary);">Genre</td>
                        <td>
                            <div style="display:flex; gap:5px; flex-wrap:wrap;">
                                @foreach($game->genres as $g)
                                    <a href="{{ route('catalog.index', ['genre' => $g->slug]) }}" class="mac-badge mac-badge-blue">{{ $g->name }}</a>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="color:var(--mac-text-tertiary);">Platform</td>
                        <td>
                            <div style="display:flex; gap:5px; flex-wrap:wrap;">
                                @foreach($game->platforms as $p)
                                    <a href="{{ route('catalog.index', ['platform' => $p->slug]) }}" class="mac-badge">{{ $p->name }}</a>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </section>

    @if($relatedGames->isNotEmpty())
        <section data-aos="fade-up" data-aos-duration="480">
            <h3 style="margin:6px 0 10px 4px; font-size:15px;">Game Serupa di Katalog</h3>
            <div class="mac-game-grid">
                @foreach($relatedGames as $rel)
                    <a href="{{ route('catalog.show', $rel->slug) }}" class="mac-game-card">
                        <div class="mac-media-frame">
                            <img src="{{ $rel->cover_image ?: '/images/covers/default-cover.svg' }}" alt="{{ $rel->title }}" onerror="this.src='/images/covers/default-cover.svg'">
                        </div>
                        <div class="mac-game-body">
                            <h4 class="mac-game-title">{{ $rel->title }}</h4>
                            <div class="mac-game-meta">
                                <x-star-rating :rating="$rel->rating" size="sm" :decimals="1" />
                                @if($rel->metacritic)<span class="mac-metacritic mac-metacritic-{{ $rel->metacriticTone() }}">{{ $rel->metacritic }}</span>@endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection
