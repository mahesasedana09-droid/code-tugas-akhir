@php
    $menu = $menu ?? '';
    $items = [
        'UTAMA' => [['dashboard', 'home', 'Dasbor', route('admin.dashboard')]],
        'DATA KATALOG' => [
            ['kategori', 'grid', 'Kategori', route('admin.kategori.index')],
            ['produk', 'box', 'Produk', route('admin.produk.index')],
            ['bahan', 'tag', 'Bahan & Harga', route('admin.bahan.index')],
            ['outlet', 'pin', 'Cabang & Kontak', route('admin.outlet.index')],
        ],
    ];
    $user = auth()->user();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title }} · Admin Matsu Printing</title>
    <link rel="icon" href="{{ asset('img/logo-mark.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=5">
</head>
<body>
<div class="admin">
    <aside class="side">
        <a href="{{ route('admin.dashboard') }}" class="logo"><span class="lg">M</span>Matsu Admin</a>
        @foreach ($items as $section => $links)
            <div class="msec">{{ $section }}</div>
            @foreach ($links as [$key, $icon, $label, $url])
                <a href="{{ $url }}" class="mi {{ $menu === $key ? 'on' : '' }}"><x-icon :name="$icon" :size="19" />{{ $label }}</a>
            @endforeach
        @endforeach
        <div class="msec">AKUN</div>
        <a href="{{ route('admin.password.edit') }}" class="mi {{ $menu === 'sandi' ? 'on' : '' }}"><x-icon name="key" :size="19" />Ubah Kata Sandi</a>
        <form action="{{ route('admin.logout') }}" method="post">
            @csrf
            <button type="submit" class="mi"><x-icon name="out" :size="19" />Logout</button>
        </form>
        <a href="{{ route('home') }}" target="_blank" class="mi" style="margin-top:auto;font-size:13px"><x-icon name="eye" :size="17" />Lihat katalog</a>
    </aside>
    <div class="side-backdrop"></div>

    <div class="amain">
        <header class="top">
            <div class="tl">
                <button type="button" class="burger" data-side-toggle aria-label="Buka menu"><x-icon name="menu" :size="24" /></button>
                <div>
                    <div class="crumb">{{ $crumb ?? 'Beranda admin' }}</div>
                    <h1>{{ $title }}</h1>
                </div>
            </div>
            <div class="user">
                <div class="av">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <div class="who">{{ $user->name }}<div style="font-size:11.5px;color:var(--mu);font-weight:500">{{ $user->outlet ? 'Admin '.$user->outlet->name : 'Administrator' }}</div></div>
            </div>
        </header>

        <main class="cont">
            @yield('content')
        </main>
    </div>
</div>

@if (session('success'))
    <div class="toast" role="status"><x-icon name="check" :size="17" /> {{ session('success') }}</div>
@elseif (session('error'))
    <div class="toast err" role="alert"><x-icon name="alert" :size="17" /> {{ session('error') }}</div>
@endif

@stack('modals')
<script src="{{ asset('js/app.js') }}?v=5"></script>
</body>
</html>
