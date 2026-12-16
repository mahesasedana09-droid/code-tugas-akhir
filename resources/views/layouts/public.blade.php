@php
    $active = $active ?? null;
    $waAdmin = wa_link('Halo Admin Matsu Printing, saya ingin bertanya tentang produk.');
    $footerOutlets = \App\Models\Outlet::orderBy('price_region_id')->orderBy('id')->get();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' · ' : '' }}Matsu Printing</title>
    @php $metaDescription = $description ?? 'Katalog elektronik Matsu Printing: cek estimasi harga spanduk, stiker, reklame, dan kartu nama secara langsung.'; @endphp
    <meta name="description" content="{{ $metaDescription }}">
    {{-- Pratinjau tautan saat dibagikan, misalnya di WhatsApp. --}}
    <meta property="og:site_name" content="Matsu Printing">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ isset($title) ? $title.' · ' : '' }}Matsu Printing">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage ?? asset('img/logo.png') }}">
    <meta name="theme-color" content="#1F3A68">
    <link rel="icon" href="{{ asset('img/logo-mark.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=5">
</head>
<body>
<div class="site">
    <header class="nav">
        <div class="container">
            @isset($back)
                <a href="{{ $back['url'] }}" class="back only-mobile"><x-icon name="back" :size="24" />{{ $back['title'] }}</a>
                <a href="{{ route('home') }}" class="logo only-desktop"><span class="lg">M</span>Matsu Printing</a>
            @else
                <a href="{{ route('home') }}" class="logo"><span class="lg">M</span>Matsu Printing</a>
            @endisset
            <nav class="links">
                <a href="{{ route('home') }}" class="{{ $active === 'home' ? 'on' : '' }}">Beranda</a>
                <a href="{{ route('catalog') }}" class="{{ $active === 'catalog' ? 'on' : '' }}">Katalog</a>
                <a href="{{ route('outlets') }}" class="{{ $active === 'outlets' ? 'on' : '' }}">Cabang</a>
                <a href="{{ $waAdmin }}" target="_blank" rel="noopener">Kontak</a>
            </nav>
            <a href="{{ $waAdmin }}" target="_blank" rel="noopener" class="btn bw nav-wa" style="padding:9px 16px"><x-wa-icon :size="16" /> Chat Admin</a>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="logo"><span class="lg">M</span>Matsu Printing</div>
                    <p style="margin-top:10px;max-width:340px">Jasa advertising dan percetakan: spanduk, stiker, reklame, dan kartu nama. Badung &amp; Denpasar, Bali.</p>
                </div>
                <div>
                    <h4>Menu</h4>
                    <div style="display:grid;gap:4px">
                        <a href="{{ route('home') }}">Beranda</a>
                        <a href="{{ route('catalog') }}">Katalog Produk</a>
                        <a href="{{ route('outlets') }}">Cabang &amp; Kontak</a>
                    </div>
                </div>
                <div>
                    <h4>Cabang</h4>
                    <div style="display:grid;gap:4px">
                        @foreach ($footerOutlets as $o)
                            <a href="{{ $o->directionsUrl() }}" target="_blank" rel="noopener">{{ $o->name }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="copy">© {{ date('Y') }} Matsu Printing. Harga pada situs ini merupakan estimasi.</div>
        </div>
    </footer>

    <nav class="bn">
        <a href="{{ route('home') }}" class="{{ $active === 'home' ? 'on' : '' }}"><x-icon name="home" />Beranda</a>
        <a href="{{ route('catalog') }}" class="{{ $active === 'catalog' ? 'on' : '' }}"><x-icon name="grid" />Katalog</a>
        <a href="{{ route('outlets') }}" class="{{ $active === 'outlets' ? 'on' : '' }}"><x-icon name="pin" />Cabang</a>
        <a href="{{ $waAdmin }}" target="_blank" rel="noopener"><x-icon name="phone" />Kontak</a>
    </nav>
</div>
<script src="{{ asset('js/app.js') }}?v=5"></script>
</body>
</html>
