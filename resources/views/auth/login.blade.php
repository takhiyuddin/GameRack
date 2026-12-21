<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — GameRack</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <link rel="stylesheet" href="https://use.hugeicons.com/font/icons.css">
    <link rel="stylesheet" href="{{ asset('css/macos27.css') }}">
</head>
<body>
<div class="mac-auth-wrap">
    <div class="mac-auth-window">
        <div class="mac-window-chrome">
            <div class="mac-traffic-lights" aria-hidden="true">
                <span class="mac-dot mac-dot-red"></span>
                <span class="mac-dot mac-dot-yellow"></span>
                <span class="mac-dot mac-dot-green"></span>
            </div>
            <a href="{{ route('catalog.index') }}" class="mac-btn mac-btn-sm">
                <i class="hgi hgi-stroke hgi-arrow-left-02" aria-hidden="true"></i>
                <span>Katalog</span>
            </a>
        </div>

        <div style="text-align:center; margin-bottom:18px;">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo GameRack" style="width:52px; height:52px; border-radius:14px; object-fit:cover; margin:0 auto 10px auto; border:1px solid var(--mac-border);">
            <h1 style="font-size:20px; margin:0 0 4px 0; letter-spacing:-0.02em;">Masuk ke GameRack</h1>
            <p style="margin:0; color:var(--mac-text-tertiary); font-size:13px;">Kelola wishlist pribadi atau buka Panel Administrator</p>
        </div>

        @if($errors->any())
            <div class="mac-alert mac-alert-error" style="margin-bottom:14px;">
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST" style="display:flex; flex-direction:column; gap:12px;">
            @csrf
            <div>
                <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Alamat Email</label>
                <input type="email" name="email" class="mac-input" value="{{ old('email') }}" placeholder="admin@gamevault.test" required autofocus>
            </div>
            <div>
                <label class="mac-label" style="padding-top:0; margin-bottom:4px;">Kata Sandi</label>
                <input type="password" name="password" class="mac-input" placeholder="Masukkan kata sandi" required>
            </div>
            <label style="display:flex; align-items:center; gap:8px; font-size:13px; color:var(--mac-text-secondary);">
                <input type="checkbox" name="remember" style="accent-color:var(--mac-blue);">
                Ingat sesi masuk saya
            </label>
            <button type="submit" class="mac-btn mac-btn-primary" style="width:100%; height:38px;">
                <i class="hgi hgi-stroke hgi-login-01" aria-hidden="true"></i>
                <span>Masuk</span>
            </button>
        </form>

        <div class="mac-card" style="margin-top:16px; padding:11px 13px; font-size:12px; color:var(--mac-text-secondary); background:var(--mac-surface-secondary);">
            <strong>Akun Demo Siap Pakai:</strong><br>
            Admin: <code>admin@gamevault.test</code> / <code>admin12345</code><br>
            User: <code>user@gamevault.test</code> / <code>user12345</code>
        </div>

        <p style="text-align:center; margin:16px 0 0 0; font-size:13px; color:var(--mac-text-secondary);">
            Belum memiliki akun? <a href="{{ route('register') }}" style="color:var(--mac-blue); font-weight:600;">Daftar sekarang</a>
        </p>
    </div>
</div>
</body>
</html>
