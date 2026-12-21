<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — GameRack</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <script>if(!window.matchMedia||!window.matchMedia('(prefers-reduced-motion: reduce)').matches){document.documentElement.classList.add('aos-ready');}</script>
    <link rel="stylesheet" href="https://use.hugeicons.com/font/icons.css">
    <link rel="stylesheet" href="{{ asset('css/macos27.css') }}?v={{ filemtime(public_path('css/macos27.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/aos-motion.css') }}?v={{ filemtime(public_path('css/aos-motion.css')) }}">
</head>
<body>
<div class="mac-auth-wrap">
    <div class="mac-auth-window gr-page-transition">
        <div style="display:flex; align-items:center; justify-content:flex-start; margin-bottom:14px;">
            <a href="{{ route('catalog.index') }}" class="mac-btn mac-btn-sm">
                <i class="hgi hgi-stroke hgi-arrow-left-02" aria-hidden="true"></i>
                <span>Katalog</span>
            </a>
        </div>

        <div style="text-align:center; margin-bottom:18px;">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo GameRack" style="width:52px; height:52px; border-radius:14px; object-fit:cover; margin:0 auto 10px auto; border:1px solid var(--mac-border);">
            <h1 style="font-size:20px; margin:0 0 4px 0; letter-spacing:-0.02em;">Buat Akun GameRack</h1>
            <p style="margin:0; color:var(--mac-text-tertiary); font-size:13px;">Simpan daftar game favorit dan ulasan Anda</p>
        </div>

        @if($errors->any())
            <div class="mac-alert mac-alert-error" style="margin-bottom:14px;">
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST" style="display:flex; flex-direction:column; gap:12px;">
            @csrf
            <div>
                <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Nama Lengkap</label>
                <input type="text" name="name" class="mac-input" value="{{ old('name') }}" placeholder="Nama Anda" required autofocus>
            </div>
            <div>
                <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Alamat Email</label>
                <input type="email" name="email" class="mac-input" value="{{ old('email') }}" placeholder="nama@email.com" required>
            </div>
            <div>
                <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Kata Sandi (min. 8 karakter)</label>
                <input type="password" name="password" class="mac-input" required>
            </div>
            <div>
                <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" class="mac-input" required>
            </div>
            <button type="submit" class="mac-btn mac-btn-primary" style="width:100%; height:38px;">
                <i class="hgi hgi-stroke hgi-add-01" aria-hidden="true"></i>
                <span>Daftar Akun</span>
            </button>
        </form>

        <p style="text-align:center; margin:16px 0 0 0; font-size:13px; color:var(--mac-text-secondary);">
            Sudah punya akun? <a href="{{ route('login') }}" style="color:var(--mac-blue); font-weight:600;">Masuk di sini</a>
        </p>
    </div>
</div>
<script src="{{ asset('js/aos-motion.js') }}?v={{ filemtime(public_path('js/aos-motion.js')) }}"></script>
</body>
</html>
