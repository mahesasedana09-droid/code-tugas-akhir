@extends('layouts.public', ['active' => 'outlets', 'title' => 'Cabang & Kontak'])

@php $first = $outlets->first(); @endphp

@section('content')
<div class="container">
    <div class="page-head" style="margin-bottom:12px">
        <div class="h1">Cabang &amp; Kontak</div>
        <div class="sub">Kunjungi cabang terdekat atau hubungi admin cabang</div>
    </div>

    @if ($first)
        {{-- Peta lokasi (Tabel 2.2 no. 7): menampilkan cabang yang dipilih pada daftar di bawahnya. --}}
        <div class="map">
            <iframe src="{{ $first->mapEmbedUrl() }}" title="Peta lokasi {{ $first->name }}" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade" allowfullscreen data-map-frame></iframe>
            <div class="map-label"><x-icon name="pin" :size="14" /> <span data-map-label>{{ $first->name }}</span></div>
        </div>
    @endif

    <div class="outlets">
        @forelse ($outlets as $outlet)
            <div class="card outlet {{ $loop->first ? 'on' : '' }}">
                <div class="outlet-head">
                    <div class="pn" style="font-size:15px">{{ $outlet->name }}</div>
                    <button type="button" class="btn btn-sm bl map-btn" data-map-show="{{ $outlet->mapEmbedUrl() }}" data-map-name="{{ $outlet->name }}"
                        aria-pressed="{{ $loop->first ? 'true' : 'false' }}"><x-icon name="pin" :size="14" /> Lihat peta</button>
                </div>
                <div class="meta"><x-icon name="pin" :size="14" />{{ $outlet->address }}</div>
                @if ($outlet->opening_hours)
                    <div class="meta"><x-icon name="clock" :size="14" />{{ $outlet->opening_hours }}</div>
                @endif
                <div class="acts">
                    <a href="{{ $outlet->whatsappUrl('Halo '.$outlet->name.', saya ingin bertanya.') }}" target="_blank" rel="noopener" class="btn bw"><x-wa-icon :size="15" /> WhatsApp</a>
                    <a href="{{ $outlet->directionsUrl() }}" target="_blank" rel="noopener" class="btn bl"><x-icon name="nav" :size="15" /> Petunjuk Arah</a>
                </div>
            </div>
        @empty
            <div class="sub">Data cabang belum tersedia.</div>
        @endforelse
    </div>
</div>
@endsection
