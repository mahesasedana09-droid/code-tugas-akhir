@extends('layouts.public', ['active' => 'home'])

@section('content')
<section class="hero">
    <div class="container">
        <div>
            <span class="badge tag">Advertising &amp; Percetakan · Badung, Bali</span>
            <h1>Cetak spanduk, stiker, reklame, dan kartu nama dengan harga yang jelas</h1>
            <p>Pilih produk, masukkan ukuran, dan lihat estimasi harga langsung tanpa menunggu balasan admin.</p>
            <div class="cta">
                <a href="{{ route('catalog') }}" class="btn bo"><x-icon name="grid" :size="18" /> Lihat Katalog</a>
                <a href="{{ route('catalog') }}" class="btn btn-ghost"><x-icon name="calc" :size="18" /> Cek Estimasi Harga</a>
            </div>
        </div>
        <div class="hero-art">
            @foreach (['spanduk', 'stiker', 'reklame', 'kartu'] as $art)
                <x-art :type="$art" />
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <div class="h2">Kategori Produk</div>
                <div class="sub">Harga dihitung sesuai satuan masing-masing produk</div>
            </div>
            <a href="{{ route('catalog') }}" class="link-more only-desktop">Lihat semua katalog →</a>
        </div>

        <div class="cat-icons">
            @foreach ($categories as $category)
                <a href="{{ route('catalog', ['kategori' => $category->slug]) }}">
                    <div class="ci"><x-icon :name="['spanduk' => 'box', 'stiker' => 'tag', 'reklame' => 'layers', 'kartu' => 'user'][$category->artKey()]" :size="22" /></div>
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        <div class="cat-cards">
            @foreach ($categories as $category)
                @php $unit = $category->products->first()?->unitLabel(); @endphp
                <a href="{{ route('catalog', ['kategori' => $category->slug]) }}" class="card">
                    <x-art :type="$category->artKey()" />
                    <div class="pc">
                        <div class="pn" style="font-size:15px">{{ $category->name }}</div>
                        @if ($unit)<span class="badge">per {{ $unit }}</span>@endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div class="h2">Produk Unggulan</div>
            <a href="{{ route('catalog') }}" class="link-more">Semua →</a>
        </div>
        <div class="pgrid">
            @foreach ($featured as $product)
                @include('partials.product-card', ['product' => $product, 'badge' => $product->is_featured ? 'Terlaris' : null])
            @endforeach
        </div>

    </div>
</section>

{{-- Profil singkat (Tabel 2.2 no. 1), isi dari subbab 2.2.1 proposal. --}}
<section class="section" id="tentang">
    <div class="container">
        <div class="about card">
            <div class="about-text">
                <div class="h2">Tentang Matsu Printing</div>
                <p>Matsu Printing adalah usaha jasa periklanan dan percetakan yang beroperasi sejak 2021 dengan kantor pusat (Central) di Desa Sibangkaja, Abiansemal, Badung. Kini Matsu Printing melayani masyarakat umum, pelaku usaha dan UMKM, sekolah, serta instansi dan desa melalui {{ $outletCount }} cabang di Badung dan Denpasar.</p>
                <div class="about-stats">
                    <div><b>2021</b><span>Mulai beroperasi</span></div>
                    <div><b>{{ $outletCount }}</b><span>Cabang</span></div>
                    <div><b>{{ $categories->count() }}</b><span>Kategori produk</span></div>
                </div>
            </div>
            <ul class="about-list">
                <li><span class="ci"><x-icon name="edit" :size="18" /></span><div><b>Desain grafis</b><span>Desain sesuai permintaan pelanggan sebelum dicetak</span></div></li>
                <li><span class="ci"><x-icon name="layers" :size="18" /></span><div><b>Cetak advertising &amp; percetakan</b><span>Spanduk, stiker, reklame, dan kartu nama</span></div></li>
                <li><span class="ci"><x-icon name="nav" :size="18" /></span><div><b>Pemasangan</b><span>Pemasangan reklame, spanduk, dan papan nama</span></div></li>
                <li><span class="ci"><x-icon name="pin" :size="18" /></span><div><b>Pesan dengan mudah</b><span>Melalui WhatsApp admin cabang atau datang langsung ke toko</span></div></li>
            </ul>
        </div>

        <div class="wa-band">
            <div>
                <div class="pn" style="font-size:16px">Butuh ukuran atau produk lain?</div>
                <div class="sub">Tanyakan langsung kepada admin Matsu Printing melalui WhatsApp.</div>
            </div>
            <a href="{{ wa_link('Halo Admin Matsu Printing, saya ingin bertanya tentang produk.') }}" target="_blank" rel="noopener" class="btn bw"><x-wa-icon /> Hubungi Admin</a>
        </div>
    </div>
</section>
@endsection
