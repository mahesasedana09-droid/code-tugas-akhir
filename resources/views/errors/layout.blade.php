{{--
    Tata letak halaman kesalahan (404, 403, 419, 429, 500, 503) berbahasa Indonesia.
    Sengaja tidak mengakses basis data agar tetap tampil walaupun basis data bermasalah.
--}}
@php
    $isAdmin = request()->is('admin', 'admin/*');
    $primary = $primary ?? ($isAdmin
        ? ['url' => url('/admin'), 'label' => 'Ke Dasbor Admin', 'icon' => 'home']
        : ['url' => url('/katalog'), 'label' => 'Lihat Katalog', 'icon' => 'grid']);
    $secondary = $secondary ?? ['url' => url('/'), 'label' => 'Ke Beranda', 'icon' => 'home'];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title }} · Matsu Printing</title>
    <meta name="theme-color" content="#1F3A68">
    <link rel="icon" href="{{ asset('img/logo-mark.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=6">
</head>
<body>
<main class="err-page">
    <div class="err-box">
        <a href="{{ url('/') }}" class="logo"><span class="lg">M</span>Matsu Printing</a>
        <div class="err-code">{{ $code }}</div>
        <h1>{{ $title }}</h1>
        <p>{{ $message }}</p>
        <div class="err-acts">
            @if ($primary)
                <a href="{{ $primary['url'] }}" class="btn bp"><x-icon :name="$primary['icon']" :size="17" /> {{ $primary['label'] }}</a>
            @endif
            @if ($secondary)
                <a href="{{ $secondary['url'] }}" class="btn bl"><x-icon :name="$secondary['icon']" :size="17" /> {{ $secondary['label'] }}</a>
            @endif
        </div>
    </div>
</main>
</body>
</html>
