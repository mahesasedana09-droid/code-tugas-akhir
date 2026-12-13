{{-- Ilustrasi produk bawaan (dari rancangan mockup) dipakai saat produk belum memiliki foto. --}}
@props(['type' => 'spanduk'])
<div {{ $attributes->merge(['class' => 'pimg art-'.$type]) }}>
@switch($type)
@case('stiker')
<svg viewBox="0 0 120 70"><circle cx="44" cy="36" r="24" fill="#F28C28"/><path d="M60 54a24 24 0 01-8 6l8-10z" fill="#fff"/><text x="44" y="41" font-size="10.5" font-weight="800" text-anchor="middle" fill="#fff" font-family="Inter,sans-serif">MATSU</text><rect x="72" y="18" width="34" height="34" rx="8" fill="#1F3A68" transform="rotate(10 89 35)"/><path d="M82 35l5 5 9-10" stroke="#fff" stroke-width="3.5" fill="none" transform="rotate(10 89 35)"/></svg>
@break
@case('reklame')
<svg viewBox="0 0 120 70"><rect x="22" y="40" width="4" height="28" fill="#5B6472"/><rect x="94" y="40" width="4" height="28" fill="#5B6472"/><rect x="12" y="6" width="96" height="38" rx="3" fill="#fff" stroke="#1F3A68" stroke-width="3"/><rect x="22" y="15" width="44" height="8" rx="2" fill="#1F3A68"/><rect x="22" y="28" width="70" height="5" rx="2" fill="#F28C28"/></svg>
@break
@case('kartu')
<svg viewBox="0 0 120 70"><rect x="30" y="14" width="66" height="40" rx="4" fill="#C4B5E6" transform="rotate(-8 63 34)"/><rect x="26" y="18" width="66" height="40" rx="4" fill="#fff" stroke="#1F3A68" stroke-width="2"/><rect x="33" y="26" width="10" height="10" rx="2" fill="#F28C28"/><rect x="47" y="27" width="34" height="4" rx="2" fill="#1F3A68"/><rect x="47" y="34" width="24" height="3" rx="1.5" fill="#9AA9C2"/><rect x="33" y="45" width="40" height="3" rx="1.5" fill="#9AA9C2"/></svg>
@break
@default
<svg viewBox="0 0 120 70"><rect x="8" y="12" width="104" height="44" rx="3" fill="#1F3A68"/><rect x="16" y="22" width="56" height="8" rx="2" fill="#F28C28"/><rect x="16" y="35" width="80" height="5" rx="2" fill="#fff" opacity=".85"/><rect x="16" y="44" width="60" height="5" rx="2" fill="#fff" opacity=".6"/>@foreach ([12, 60, 108] as $x)<circle cx="{{ $x }}" cy="16" r="2.4" fill="#fff" stroke="#9AA9C2"/><circle cx="{{ $x }}" cy="52" r="2.4" fill="#fff" stroke="#9AA9C2"/>@endforeach</svg>
@endswitch
</div>
