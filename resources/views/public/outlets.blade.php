@extends('layouts.public', ['active' => 'outlets', 'title' => 'Cabang & Kontak'])

@section('content')
<div class="container">
    <div class="page-head" style="margin-bottom:12px">
        <div class="h1">Cabang &amp; Kontak</div>
        <div class="sub">Kunjungi cabang terdekat atau hubungi admin cabang</div>
    </div>

    <div class="map" aria-hidden="true">
        <svg viewBox="0 0 340 120" preserveAspectRatio="xMidYMid slice"><path d="M0 70 C80 60 120 95 200 80 S300 40 340 50" stroke="#fff" stroke-width="10" fill="none"/><path d="M120 0 L150 120" stroke="#fff" stroke-width="8"/><path d="M250 0 L230 120" stroke="#fff" stroke-width="6"/><rect x="20" y="10" width="60" height="40" rx="4" fill="#D5E3CC"/><rect x="270" y="80" width="55" height="30" rx="4" fill="#D5E3CC"/>@foreach ([[90, 52], [205, 70], [290, 40]] as [$x, $y])<g transform="translate({{ $x }} {{ $y }})"><path d="M0 0c-7 0-12 5-12 11 0 8 12 19 12 19s12-11 12-19C12 5 7 0 0 0z" fill="#F28C28" transform="translate(0 -28)"/><circle cy="-17" r="4" fill="#fff"/></g>@endforeach</svg>
    </div>

    <div class="outlets">
        @forelse ($outlets as $outlet)
            <div class="card outlet">
                <div class="pn" style="font-size:15px">{{ $outlet->name }}</div>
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
