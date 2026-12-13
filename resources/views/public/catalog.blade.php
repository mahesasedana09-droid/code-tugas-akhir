@extends('layouts.public', ['active' => 'catalog', 'title' => 'Katalog Produk'])

@section('content')
<div class="container">
    <div class="page-head">
        <div class="h1">Katalog Produk</div>
        <div class="sub">Pilih produk untuk melihat detail dan estimasi harga</div>

        <form action="{{ route('catalog') }}" method="get" class="search">
            @if ($categorySlug)<input type="hidden" name="kategori" value="{{ $categorySlug }}">@endif
            <div class="inp-wrap" style="max-width:520px">
                <x-icon name="search" :size="18" />
                <input type="search" name="q" value="{{ $search }}" class="inp" placeholder="Cari produk..." aria-label="Cari produk">
            </div>
        </form>

        <div class="chips">
            <a href="{{ route('catalog', array_filter(['q' => $search])) }}" class="chip {{ ! $categorySlug ? 'on' : '' }}">Semua</a>
            @foreach ($categories as $category)
                <a href="{{ route('catalog', array_filter(['kategori' => $category->slug, 'q' => $search])) }}" class="chip {{ $categorySlug === $category->slug ? 'on' : '' }}">{{ $category->name }}</a>
            @endforeach
        </div>
    </div>

    @if ($products->isEmpty())
        <div class="empty">
            <div class="ei"><x-icon name="search" :size="38" /></div>
            <div style="font-weight:800;font-size:17px">Produk tidak ditemukan</div>
            <div class="sub" style="margin:8px auto 18px;max-width:360px">
                @if ($search !== '')
                    Tidak ada produk dengan kata kunci "{{ $search }}".
                @else
                    Belum ada produk pada kategori ini.
                @endif
                Coba kata kunci lain atau tanyakan langsung kepada admin.
            </div>
            <a href="{{ wa_link('Halo Admin Matsu Printing, saya mencari produk '.($search !== '' ? '"'.$search.'"' : 'tertentu').'. Apakah tersedia?') }}" target="_blank" rel="noopener" class="btn bw"><x-wa-icon /> Tanya Admin</a>
        </div>
    @else
        <div class="pgrid">
            @foreach ($products as $product)
                @include('partials.product-card', ['product' => $product, 'badge' => $product->category->name])
            @endforeach
        </div>
    @endif
</div>
@endsection
