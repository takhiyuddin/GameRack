@extends('layouts.app')

@section('title', 'Kelola Pengguna')
@section('page_title', 'Kelola Pengguna & Hak Akses')
@section('page_subtitle', 'Tambah akun baru, atur peran Administrator atau Anggota, dan kelola data pengguna')

@section('content')
    <section class="mac-two-col">
        <div class="mac-group-box">
            <div class="mac-group-header">
                <h2 class="mac-group-title">Daftar Pengguna ({{ $users->total() }})</h2>
            </div>
            <div class="mac-table-wrap">
                <table class="mac-table">
                    <thead>
                        <tr>
                            <th>Akun</th>
                            <th>Aktivitas</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>
                                    <form action="{{ route('admin.users.update', $user) }}" method="POST" style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="name" value="{{ $user->name }}" class="mac-input" style="width:150px;" required>
                                        <input type="email" name="email" value="{{ $user->email }}" class="mac-input" style="width:185px;" required>
                                        <select name="role" class="mac-select" style="width:110px;">
                                            <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>Anggota</option>
                                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                        </select>
                                        <input type="password" name="password" class="mac-input" style="width:130px;" placeholder="Sandi baru">
                                        <button type="submit" class="mac-btn mac-btn-sm mac-btn-soft">
                                            <i class="hgi hgi-stroke hgi-floppy-disk" aria-hidden="true"></i>
                                            <span>Simpan</span>
                                        </button>
                                    </form>
                                </td>
                                <td style="font-size:12px; color:var(--mac-text-secondary); white-space:nowrap;">
                                    {{ $user->wishlists_count }} wishlist &middot; {{ $user->reviews_count }} ulasan
                                </td>
                                <td style="text-align:right;">
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="mac-btn mac-btn-sm mac-btn-danger">
                                                <i class="hgi hgi-stroke hgi-delete-02" aria-hidden="true"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    @else
                                        <span class="mac-badge mac-badge-blue">Aktif</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $users, 'label' => 'pengguna', 'embedded' => true])
        </div>

        <div class="mac-group-box">
            <div class="mac-group-header">
                <h2 class="mac-group-title">Tambah Pengguna Baru</h2>
            </div>
            <form action="{{ route('admin.users.store') }}" method="POST" style="padding:16px 18px; display:flex; flex-direction:column; gap:12px;">
                @csrf
                <div>
                    <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Nama Lengkap *</label>
                    <input type="text" name="name" class="mac-input" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Alamat Email *</label>
                    <input type="email" name="email" class="mac-input" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Peran *</label>
                    <select name="role" class="mac-select">
                        <option value="user">Anggota (User)</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                <div>
                    <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Kata Sandi (min. 8 karakter) *</label>
                    <input type="password" name="password" class="mac-input" required>
                </div>
                <button type="submit" class="mac-btn mac-btn-primary">
                    <i class="hgi hgi-stroke hgi-add-01" aria-hidden="true"></i>
                    <span>Buat Akun</span>
                </button>
            </form>
        </div>
    </section>
@endsection
