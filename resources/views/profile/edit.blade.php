@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page_title', 'Profil Saya')

@section('toolbar_actions')
    <a href="{{ route('wishlist.index') }}" class="mac-btn">
        <i class="hgi hgi-stroke hgi-bookmark-02" aria-hidden="true"></i>
        <span>Wishlist Saya</span>
    </a>
    <a href="{{ route('catalog.index') }}" class="mac-btn mac-btn-soft">
        <i class="hgi hgi-stroke hgi-grid-view" aria-hidden="true"></i>
        <span>Katalog Game</span>
    </a>
@endsection

@section('content')
    {{-- Kartu Ringkasan Profil --}}
    <section class="mac-card mac-card-padded" style="display:flex; align-items:center; justify-content:space-between; gap:18px; flex-wrap:wrap;" data-aos="fade-up" data-aos-duration="420">
        <div style="display:flex; align-items:center; gap:16px; min-width:0;">
            <div class="mac-avatar" @style(['width: 60px', 'height: 60px', 'font-size: 20px', 'background-color: ' . ($user->avatar_color ?: '#007AFF')])>
                {{ $user->initials() }}
            </div>
            <div style="min-width:0;">
                <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                    <h2 style="font-size:20px; font-weight:700; letter-spacing:-0.02em; margin:0;">{{ $user->name }}</h2>
                    <span class="mac-badge {{ $user->isAdmin() ? 'mac-badge-blue' : 'mac-badge-green' }}">
                        {{ $user->isAdmin() ? 'Administrator' : 'Anggota' }}
                    </span>
                </div>
                <div style="font-size:13px; color:var(--mac-text-secondary); margin-top:2px;">{{ $user->email }}</div>
                @if($user->bio)
                    <p style="font-size:13px; color:var(--mac-text-secondary); margin:6px 0 0 0; max-width:560px;">{{ $user->bio }}</p>
                @endif
            </div>
        </div>
        <div style="font-size:12px; color:var(--mac-text-tertiary); text-align:right;">
            <div>Bergabung sejak</div>
            <div style="font-weight:600; color:var(--mac-text-primary); margin-top:2px;">
                {{ $user->created_at ? $user->created_at->translatedFormat('d F Y') : '-' }}
            </div>
        </div>
    </section>

    {{-- Statistik Pribadi --}}
    <section class="mac-kpi-grid" data-aos="fade-up" data-aos-duration="420" data-aos-delay="40">
        <div class="mac-kpi-card">
            <div class="mac-kpi-label">Total Wishlist</div>
            <div class="mac-kpi-value">{{ $wishlistStats['total'] }}</div>
            <div class="mac-kpi-sub">{{ $wishlistStats['want_to_play'] }} ingin dimainkan</div>
        </div>
        <div class="mac-kpi-card">
            <div class="mac-kpi-label">Sedang Dimainkan</div>
            <div class="mac-kpi-value">{{ $wishlistStats['playing'] }}</div>
            <div class="mac-kpi-sub">Game aktif saat ini</div>
        </div>
        <div class="mac-kpi-card">
            <div class="mac-kpi-label">Tamat</div>
            <div class="mac-kpi-value">{{ $wishlistStats['completed'] }}</div>
            <div class="mac-kpi-sub">Game selesai dimainkan</div>
        </div>
        <div class="mac-kpi-card">
            <div class="mac-kpi-label">Ulasan Ditulis</div>
            <div class="mac-kpi-value">{{ $wishlistStats['reviews'] }}</div>
            <div class="mac-kpi-sub">Kontribusi ulasan katalog</div>
        </div>
    </section>

    {{-- Form Edit Profil & Ubah Kata Sandi --}}
    <div class="mac-two-col" data-aos="fade-up" data-aos-duration="440" data-aos-delay="60">
        <section class="mac-group-box">
            <div class="mac-group-header">
                <h3 class="mac-group-title">Informasi Profil</h3>
                <span class="mac-badge">Akun Aktif</span>
            </div>
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mac-form-row">
                    <div>
                        <label for="profile-name" class="mac-label">Nama Lengkap</label>
                        <span class="mac-help">Ditampilkan pada ulasan dan sidebar akun.</span>
                    </div>
                    <input id="profile-name" type="text" name="name" class="mac-input" value="{{ old('name', $user->name) }}" required maxlength="120">
                </div>

                <div class="mac-form-row">
                    <div>
                        <label for="profile-email" class="mac-label">Alamat Email</label>
                        <span class="mac-help">Digunakan untuk masuk ke aplikasi.</span>
                    </div>
                    <input id="profile-email" type="email" name="email" class="mac-input" value="{{ old('email', $user->email) }}" required maxlength="255">
                </div>

                <div class="mac-form-row">
                    <div>
                        <label for="profile-bio" class="mac-label">Bio Singkat</label>
                        <span class="mac-help">Opsional, deskripsi singkat genre atau game favorit Anda.</span>
                    </div>
                    <textarea id="profile-bio" name="bio" class="mac-textarea" maxlength="500" placeholder="Ceritakan genre atau game favorit Anda...">{{ old('bio', $user->bio) }}</textarea>
                </div>

                <div class="mac-form-row">
                    <div>
                        <span class="mac-label">Warna Avatar</span>
                        <span class="mac-help">Pilih warna inisial profil Anda.</span>
                    </div>
                    <div class="mac-check-grid">
                        @foreach($avatarColors as $hex => $label)
                            <label class="mac-check-pill">
                                <input type="radio" name="avatar_color" value="{{ $hex }}" {{ old('avatar_color', $user->avatar_color ?: '#007AFF') === $hex ? 'checked' : '' }}>
                                <span @style(['width: 12px', 'height: 12px', 'border-radius: 50%', 'display: inline-block', 'background-color: ' . $hex])></span>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div style="padding:14px 18px; display:flex; justify-content:flex-end; background:var(--mac-surface-secondary);">
                    <button type="submit" class="mac-btn mac-btn-primary">
                        <i class="hgi hgi-stroke hgi-floppy-disk" aria-hidden="true"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </section>

        <div style="display:flex; flex-direction:column; gap:14px;">
            {{-- Ubah Kata Sandi --}}
            <section class="mac-group-box">
                <div class="mac-group-header">
                    <h3 class="mac-group-title">Keamanan &amp; Kata Sandi</h3>
                </div>
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div style="padding:14px 18px; display:flex; flex-direction:column; gap:12px;">
                        <div>
                            <label for="current_password" class="mac-label" style="padding-top:0; margin-bottom:4px;">Kata Sandi Saat Ini</label>
                            <input id="current_password" type="password" name="current_password" class="mac-input" required>
                        </div>
                        <div>
                            <label for="new_password" class="mac-label" style="padding-top:0; margin-bottom:4px;">Kata Sandi Baru</label>
                            <input id="new_password" type="password" name="password" class="mac-input" required minlength="8" placeholder="Minimal 8 karakter">
                        </div>
                        <div>
                            <label for="password_confirmation" class="mac-label" style="padding-top:0; margin-bottom:4px;">Konfirmasi Kata Sandi Baru</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" class="mac-input" required minlength="8">
                        </div>
                    </div>

                    <div style="padding:12px 18px; display:flex; justify-content:flex-end; border-top:1px solid var(--mac-separator); background:var(--mac-surface-secondary);">
                        <button type="submit" class="mac-btn">
                            <i class="hgi hgi-stroke hgi-lock-password" aria-hidden="true"></i>
                            <span>Perbarui Kata Sandi</span>
                        </button>
                    </div>
                </form>
            </section>

            {{-- Ringkasan Wishlist Terbaru --}}
            <section class="mac-group-box">
                <div class="mac-group-header">
                    <h3 class="mac-group-title">Wishlist Terbaru</h3>
                    <a href="{{ route('wishlist.index') }}" class="mac-btn mac-btn-sm">Lihat Semua</a>
                </div>
                @if($recentWishlists->isEmpty())
                    <div style="padding:18px; font-size:13px; color:var(--mac-text-secondary);">
                        Belum ada game di wishlist Anda.
                    </div>
                @else
                    <div class="mac-table-wrap">
                        <table class="mac-table">
                            <tbody>
                                @foreach($recentWishlists as $item)
                                    @if($item->game)
                                        <tr>
                                            <td>
                                                <a href="{{ route('catalog.show', $item->game->slug) }}" style="font-weight:600;">{{ $item->game->title }}</a>
                                            </td>
                                            <td style="text-align:right;">
                                                <span class="mac-badge mac-badge-blue">{{ $item->statusLabel() }}</span>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>
    </div>

    {{-- Ulasan Terbaru Pengguna --}}
    <section class="mac-group-box" data-aos="fade-up" data-aos-duration="440" data-aos-delay="80">
        <div class="mac-group-header">
            <h3 class="mac-group-title">Ulasan Terbaru Saya</h3>
            <span class="mac-badge">{{ $wishlistStats['reviews'] }} ulasan</span>
        </div>
        @if($recentReviews->isEmpty())
            <div style="padding:18px; font-size:13px; color:var(--mac-text-secondary);">
                Anda belum menulis ulasan game. Buka halaman detail game di katalog untuk menambahkan ulasan.
            </div>
        @else
            <div style="display:flex; flex-direction:column;">
                @foreach($recentReviews as $review)
                    @if($review->game)
                        <div style="padding:14px 18px; border-bottom:1px solid var(--mac-separator); display:flex; align-items:flex-start; justify-content:space-between; gap:12px; flex-wrap:wrap;">
                            <div>
                                <a href="{{ route('catalog.show', $review->game->slug) }}" style="font-weight:700; font-size:14px;">{{ $review->game->title }}</a>
                                <div style="margin:4px 0 6px 0;">
                                    <x-star-rating :rating="$review->rating" size="sm" :decimals="0" />
                                </div>
                                <p style="margin:0; font-size:13px; color:var(--mac-text-secondary);">{{ $review->comment }}</p>
                            </div>
                            <span style="font-size:12px; color:var(--mac-text-tertiary);">{{ $review->created_at?->diffForHumans() }}</span>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    </section>
@endsection
