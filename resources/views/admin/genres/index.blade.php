@extends('layouts.app')

@section('title', 'Kelola Genre')
@section('page_title', 'Kelola Genre Game')
@section('page_subtitle', 'Tambah, perbarui, atau hapus kategori genre yang terhubung ke katalog')

@section('content')
    <section class="mac-two-col">
        <div class="mac-group-box">
            <div class="mac-group-header">
                <h2 class="mac-group-title">Daftar Genre ({{ $genres->total() }})</h2>
            </div>
            <div class="mac-table-wrap">
                <table class="mac-table">
                    <thead>
                        <tr>
                            <th>Genre</th>
                            <th>Jumlah Game</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($genres as $genre)
                            <tr>
                                <td>
                                    <form action="{{ route('admin.genres.update', $genre) }}" method="POST" style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                                        @csrf
                                        @method('PUT')
                                        <input type="color" name="color" value="{{ $genre->color }}" style="width:28px; height:28px; border:none; background:transparent; cursor:pointer;">
                                        <input type="text" name="name" value="{{ $genre->name }}" class="mac-input" style="width:150px;" required>
                                        <input type="text" name="description" value="{{ $genre->description }}" class="mac-input" style="flex:1; min-width:160px;" placeholder="Deskripsi singkat">
                                        <button type="submit" class="mac-btn mac-btn-sm mac-btn-soft">
                                            <i class="hgi hgi-stroke hgi-floppy-disk" aria-hidden="true"></i>
                                            <span>Simpan</span>
                                        </button>
                                    </form>
                                </td>
                                <td><span class="mac-badge">{{ $genre->games_count }} game</span></td>
                                <td style="text-align:right;">
                                    <form action="{{ route('admin.genres.destroy', $genre) }}" method="POST" onsubmit="return confirm('Hapus genre {{ $genre->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="mac-btn mac-btn-sm mac-btn-danger">
                                            <i class="hgi hgi-stroke hgi-delete-02" aria-hidden="true"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $genres, 'label' => 'genre', 'embedded' => true])
        </div>

        <div class="mac-group-box">
            <div class="mac-group-header">
                <h2 class="mac-group-title">Tambah Genre Baru</h2>
            </div>
            <form action="{{ route('admin.genres.store') }}" method="POST" style="padding:16px 18px; display:flex; flex-direction:column; gap:12px;">
                @csrf
                <div>
                    <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Nama Genre *</label>
                    <input type="text" name="name" class="mac-input" value="{{ old('name') }}" placeholder="Misal: Horror, Racing" required>
                </div>
                <div>
                    <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Warna Aksen (macOS Palette)</label>
                    <input type="color" name="color" class="mac-input" value="{{ old('color', '#007AFF') }}" style="height:40px; padding:4px;">
                </div>
                <div>
                    <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Deskripsi</label>
                    <textarea name="description" class="mac-textarea" style="min-height:76px;" placeholder="Penjelasan singkat kategori genre...">{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="mac-btn mac-btn-primary">
                    <i class="hgi hgi-stroke hgi-add-01" aria-hidden="true"></i>
                    <span>Tambah Genre</span>
                </button>
            </form>
        </div>
    </section>
@endsection
