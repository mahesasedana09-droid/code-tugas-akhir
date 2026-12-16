<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Masuk Admin · Matsu Printing</title>
    <link rel="icon" href="{{ asset('img/logo-mark.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=5">
</head>
<body>
<div class="login">
    <div class="login-art">
        <div class="logo"><span class="lg">M</span>Matsu Printing</div>
        <div>
            <h2>Kelola katalog dan harga produk dengan mudah</h2>
            <p>Perubahan data produk, bahan, dan harga satuan langsung tampil pada katalog pelanggan.</p>
        </div>
        <div style="font-size:13px;color:#9FB2D3">© {{ date('Y') }} Matsu Printing</div>
    </div>

    <div class="login-form">
        <div class="box">
            <div class="logo mobile-logo"><span class="lg">M</span>Matsu Printing</div>
            <div class="h1" style="font-size:26px">Masuk Admin</div>
            <div class="sub" style="font-size:14px;margin:6px 0 22px">Masukkan email dan kata sandi akun admin</div>

            @if (session('login_error'))
                <div class="alert alert-err"><x-icon name="alert" :size="16" /> {{ session('login_error') }}</div>
            @endif
            @if (session('status'))
                <div class="alert alert-ok"><x-icon name="check" :size="16" /> {{ session('status') }}</div>
            @endif

            <form action="{{ route('admin.login') }}" method="post">
                @csrf
                <div class="field">
                    <label class="lbl" for="email">Email</label>
                    <div class="inp-wrap">
                        <x-icon name="user" :size="18" />
                        <input type="email" name="email" id="email" value="{{ old('email') }}" class="inp @error('email') err @enderror" placeholder="admin@matsuprinting.id" autocomplete="username" autofocus>
                    </div>
                    @error('email')<div class="emsg"><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
                </div>
                <div class="field" style="margin-top:16px">
                    <label class="lbl" for="password">Kata sandi</label>
                    <div class="inp-wrap">
                        <x-icon name="lock" :size="18" />
                        <input type="password" name="password" id="password" class="inp @error('password') err @enderror" placeholder="••••••••" autocomplete="current-password">
                        <button type="button" class="eye" data-eye aria-label="Tampilkan kata sandi"><x-icon name="eye" :size="18" /></button>
                    </div>
                    @error('password')<div class="emsg"><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
                </div>
                <label class="check" style="margin:16px 0 22px"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Ingat saya</label>
                <button type="submit" class="btn bp btn-block" style="padding:14px;font-size:15px">Masuk</button>
            </form>
            <a href="{{ route('home') }}" class="sub" style="display:block;text-align:center;margin-top:18px">← Kembali ke katalog</a>
        </div>
    </div>
</div>
<script src="{{ asset('js/app.js') }}?v=5"></script>
</body>
</html>
