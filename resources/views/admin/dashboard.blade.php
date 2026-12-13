@extends('layouts.admin', ['menu' => 'dashboard', 'title' => 'Dasbor', 'crumb' => 'Beranda admin'])

@section('content')
<div style="font-size:15px;margin-bottom:16px">Selamat datang, <b>{{ auth()->user()->name }}</b>@if ($outlet) (admin <b>{{ $outlet->name }}</b>, wilayah harga {{ $outlet->priceRegion?->name }})@endif. Berikut ringkasan data katalog saat ini.</div>
@unless ($outlet)
    <div class="note" style="margin-bottom:16px">Akun ini belum terhubung ke cabang. Harga bahan dan data cabang hanya dapat diubah oleh akun admin cabang.</div>
@endunless

<div class="stats">
    @foreach ([
        ['grid', $stats['categories'], 'Kategori', '#E8EEF8', '#1F3A68', route('admin.kategori.index')],
        ['box', $stats['products'], 'Produk', '#FFF1E2', '#C2620D', route('admin.produk.index')],
        ['tag', $stats['materials'], 'Bahan & harga', '#E7F7EE', '#16A34A', route('admin.bahan.index')],
        ['pin', $stats['outlets'], 'Cabang', '#F1EAFB', '#6D3FC0', route('admin.outlet.index')],
    ] as [$icon, $value, $label, $bg, $color, $url])
        <a href="{{ $url }}" class="stat">
            <div class="sico" style="background:{{ $bg }};color:{{ $color }}"><x-icon :name="$icon" :size="24" /></div>
            <div><div class="sv">{{ $value }}</div><div class="sl">{{ $label }}</div></div>
        </a>
    @endforeach
</div>

<div class="dash-grid">
    <div class="panel">
        <div class="ptop" style="margin-bottom:8px">
            <span class="panel-title">Produk terbaru diperbarui</span>
            <a href="{{ route('admin.produk.index') }}" class="link-more">Lihat semua →</a>
        </div>
        <div class="tbl-wrap">
            <table>
                <thead><tr><th>Produk</th><th>Kategori</th><th>Satuan</th><th>Diperbarui</th></tr></thead>
                <tbody>
                @forelse ($recent as $product)
                    <tr>
                        <td><div class="pcell"><div class="thumb"><x-product-media :product="$product" /></div><b>{{ $product->name }}</b></div></td>
                        <td>{{ $product->category->name }}</td>
                        <td>{{ $product->unitLabel() }}</td>
                        <td style="white-space:nowrap">{{ $product->updated_at->translatedFormat('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="muted">Belum ada produk.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel">
        <span class="panel-title">Akses cepat</span>
        <div class="quick">
            <a href="{{ route('admin.produk.create') }}"><x-icon name="plus" :size="18" />Tambah produk baru<span class="go">›</span></a>
            <a href="{{ route('admin.bahan.index') }}"><x-icon name="tag" :size="18" />Perbarui harga bahan<span class="go">›</span></a>
            <a href="{{ route('admin.outlet.index') }}"><x-icon name="pin" :size="18" />Ubah kontak cabang<span class="go">›</span></a>
            <a href="{{ route('home') }}" target="_blank"><x-icon name="eye" :size="18" />Lihat katalog pelanggan<span class="go">›</span></a>
        </div>
    </div>
</div>
@endsection
