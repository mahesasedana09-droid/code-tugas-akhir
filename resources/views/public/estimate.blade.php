@extends('layouts.public', [
    'active' => 'catalog',
    'title' => 'Estimasi '.$product->name,
    'back' => ['url' => route('product', $product), 'title' => 'Estimasi Harga'],
])

@php $u = $product->lengthUnit(); @endphp

@section('content')
<div class="container">
    <div class="est-wrap" style="padding-top:16px">
        <div class="prod-mini">
            <x-product-media :product="$product" />
            <div>
                <div class="pn" style="font-size:16px">{{ $product->name }}</div>
                <div class="sub">{{ $material->name }} · {{ $outlet->name }}</div>
            </div>
        </div>

        <div class="res">
            <div style="font-weight:800;font-size:15px;margin-bottom:6px;color:var(--navy)">Rincian Estimasi</div>
            <div class="row"><span>Cabang</span><span>{{ $outlet->name }}</span></div>
            @if ($result['area_based'])
                <div class="row"><span>Ukuran</span><span>{{ angka($result['length']) }} {{ $u }} × {{ angka($result['width']) }} {{ $u }}</span></div>
                @if ($result['rounded'])
                    <div class="row"><span>Ukuran dihitung</span><span>{{ angka($result['calc_length']) }} {{ $u }} × {{ angka($result['calc_width']) }} {{ $u }}</span></div>
                @endif
                <div class="row"><span>Luas (L = p × l)</span><span>{{ angka($result['area']) }} {{ $product->unitLabel() }}</span></div>
                <div class="row"><span>Harga bahan</span><span>{{ rupiah($result['price']) }}/{{ $product->unitLabel() }}</span></div>
                <div class="row"><span>Jumlah</span><span>{{ angka($result['quantity']) }} {{ $quantityUnit }}</span></div>
                <div class="row"><span>Perhitungan (L × H × q)</span><span>{{ $result['formula'] }}</span></div>
            @else
                <div class="row"><span>Bahan kertas</span><span>{{ $material->name }}</span></div>
                <div class="row"><span>Harga per kotak</span><span>{{ rupiah($result['price']) }}</span></div>
                <div class="row"><span>Jumlah kotak</span><span>{{ angka($result['quantity']) }} kotak</span></div>
                <div class="row"><span>Perhitungan (k × H)</span><span>{{ $result['formula'] }}</span></div>
            @endif
            <div class="tot">
                <span style="font-weight:700">Estimasi harga</span>
                <span class="val">{{ rupiah($result['total']) }}</span>
            </div>
        </div>

        @if ($result['area_based'] && $result['rounded'])
            <div class="note">Ukuran dibulatkan ke atas ke kelipatan {{ angka($product->sizeRounding()) }} {{ $u }} sesuai ketentuan cetak {{ $product->name }}.</div>
        @endif
        <div class="note">Harga ini merupakan estimasi. Harga akhir, ukuran minimum, dan biaya <i>finishing</i> dikonfirmasi oleh admin {{ $outlet->name }}.</div>

        <a href="{{ $outlet->whatsappUrl($message) }}" target="_blank" rel="noopener" class="btn bw btn-block" style="margin-top:16px"><x-wa-icon /> Pesan melalui WhatsApp</a>
        <a href="{{ route('product', [$product] + request()->only(['cabang', 'bahan', 'panjang', 'lebar', 'jumlah'])) }}" class="btn bl btn-block" style="margin-top:9px">{{ $result['area_based'] ? 'Ubah Ukuran' : 'Ubah Jumlah' }}</a>

        <details style="margin-top:18px">
            <summary class="sub" style="cursor:pointer">Lihat isi pesan WhatsApp</summary>
            <div class="wa-preview"><div class="bubble">{{ $message }}</div></div>
        </details>
    </div>
</div>
@endsection
