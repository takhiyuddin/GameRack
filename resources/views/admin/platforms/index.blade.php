@extends('layouts.app')

@section('title', 'Kelola Platform')
@section('page_title', 'Kelola Platform Game')
@section('page_subtitle', 'Kelola perangkat dan ekosistem konsol/PC yang tersedia di katalog')

@section('content')
    <section class="mac-two-col">
        <div class="mac-group-box">
            <div class="mac-group-header">
                <h2 class="mac-group-title">Daftar Platform ({{ $platforms->total() }})</h2>
            </div>
            <div class="mac-table-wrap">
                <table class="mac-table">
                    <thead>
                        <tr>
                            <th>Platform &amp; Produsen</th>
                            <th>Jumlah Game</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($platforms as $platform)
                            <tr>
                                <td>
                                    <form action="{{ route('admin.platforms.update', $platform) }}" method="POST" style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="name" value="{{ $platform->name }}" class="mac-input" style="width:170px;" required>
                                        <input type="text" name="manufacturer" value="{{ $platform->manufacturer }}" class="mac-input" style="flex:1; min-width:150px;" placeholder="Produsen">
                                        <button type="submit" class="mac-btn mac-btn-sm mac-btn-soft">
                                            <i class="hgi hgi-stroke hgi-floppy-disk" aria-hidden="true"></i>
                                            <span>Simpan</span>
                                        </button>
                                    </form>
                                </td>
                                <td><span class="mac-badge">{{ $platform->games_count }} game</span></td>
                                <td style="text-align:right;">
                                    <form action="{{ route('admin.platforms.destroy', $platform) }}" method="POST" onsubmit="return confirm('Hapus platform {{ $platform->name }}?')">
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
            @include('partials.pagination', ['paginator' => $platforms, 'label' => 'platform', 'embedded' => true])
        </div>

        <div class="mac-group-box">
            <div class="mac-group-header">
                <h2 class="mac-group-title">Tambah Platform Baru</h2>
            </div>
            <form action="{{ route('admin.platforms.store') }}" method="POST" style="padding:16px 18px; display:flex; flex-direction:column; gap:12px;">
                @csrf
                <div>
                    <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Nama Platform *</label>
                    <input type="text" name="name" class="mac-input" value="{{ old('name') }}" placeholder="Misal: Steam Deck, iOS" required>
                </div>
                <div>
                    <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Produsen / Ekosistem</label>
                    <input type="text" name="manufacturer" class="mac-input" value="{{ old('manufacturer') }}" placeholder="Misal: Valve, Apple">
                </div>
                <button type="submit" class="mac-btn mac-btn-primary">
                    <i class="hgi hgi-stroke hgi-add-01" aria-hidden="true"></i>
                    <span>Tambah Platform</span>
                </button>
            </form>
        </div>
    </section>
@endsection
