@extends('layouts.public', [
    'active' => 'catalog',
    'title' => $product->name,
    'description' => $product->description ? \Illuminate\Support\Str::limit($product->description, 150) : null,
    'ogImage' => $product->imageUrl(),
    'back' => ['url' => route('catalog'), 'title' => 'Detail Produk'],
])

@php
    $area = $product->isAreaBased();
    $u = $product->lengthUnit();
    $qtyUnit = app(\App\Services\PriceEstimator::class)->quantityUnit($product);
    $start = $product->startingPrice();
    $selectedOutlet = $outlets->firstWhere('id', (int) old('cabang', request('cabang'))) ?? $outlets->first();
    $suffix = $area ? '/'.$product->unitLabel() : '';
@endphp

@section('content')
<div class="container detail-wrap">
    <div class="detail">
        <div>
            <x-product-media :product="$product" class="media card" />
            @if ($product->image)
                <div class="zoom-hint">Klik foto untuk melihat ukuran penuh</div>
            @endif
            @if ($product->image && $product->image_credit)
                <div class="img-credit">{{ $product->image_credit }}</div>
            @endif
            @if ($product->image && $product->images->isNotEmpty())
                <div class="gallery">
                    <div class="gallery-title">Contoh hasil pengerjaan kami</div>
                    <div class="gallery-row">
                        @foreach (collect([$product->imageUrl()])->concat($product->images->map->url()) as $url)
                            <button type="button" class="gallery-thumb @if ($loop->first) on @endif" data-gallery-src="{{ $url }}" aria-label="Lihat foto {{ $loop->iteration }}">
                                <img src="{{ $url }}" alt="{{ $product->name }} {{ $loop->iteration }}" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
        @if ($product->image)
            <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Foto {{ $product->name }}">
                <button type="button" class="lb-btn lb-close" data-lb="close" aria-label="Tutup">&times;</button>
                @if ($product->images->isNotEmpty())
                    <button type="button" class="lb-btn lb-prev" data-lb="prev" aria-label="Foto sebelumnya">&#8249;</button>
                    <button type="button" class="lb-btn lb-next" data-lb="next" aria-label="Foto berikutnya">&#8250;</button>
                @endif
                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
                <div class="lb-count"></div>
            </div>
        @endif

        <div class="detail-body">
            <span class="badge">{{ $product->category->name }}</span>
            <div class="h1" style="margin-top:6px">{{ $product->name }}</div>
            @if ($product->description)
                <p class="sub" style="margin-top:4px">{{ $product->description }}</p>
            @endif
            @if ($product->specification)
                <ul class="spec">
                    @foreach (preg_split('/\r\n|\r|\n/', $product->specification) as $line)
                        @if (trim($line) !== '')<li>{{ $line }}</li>@endif
                    @endforeach
                </ul>
            @endif
            @php
                // Harga mulai per wilayah harga, agar ikut berubah saat pelanggan memilih cabang.
                $startByRegion = $outlets->unique('price_region_id')->mapWithKeys(function ($o) use ($product) {
                    $p = $product->startingPrice($o);
                    return [$o->price_region_id => $p === null ? null : 'mulai '.rupiah($p).' / '.$product->unitLabel()];
                });
                $branchStart = $selectedOutlet ? $product->startingPrice($selectedOutlet) : $start;
            @endphp
            <div class="unit-price">Harga satuan<span data-unit-branch>{{ $selectedOutlet ? ' di '.$selectedOutlet->name : '' }}</span>: <b data-unit-price data-prices="{{ json_encode($startByRegion) }}">{{ $branchStart !== null ? 'mulai '.rupiah($branchStart).' / '.$product->unitLabel() : 'hubungi admin' }}</b></div>

            <div class="est-title"><x-icon name="calc" :size="18" /> Estimasi Harga</div>

            @if ($product->activeMaterials->isEmpty() || $outlets->isEmpty())
                <div class="note">Estimasi otomatis belum tersedia untuk produk ini karena harganya dihitung langsung oleh admin. Silakan tanyakan harga kepada admin.</div>
                <a href="{{ wa_link('Halo Admin Matsu Printing, saya ingin menanyakan harga '.$product->name.'.') }}" target="_blank" rel="noopener" class="btn bw btn-block" style="margin-top:14px"><x-wa-icon /> Tanya Admin</a>
            @else
                <form action="{{ route('estimate', $product) }}" method="get" novalidate data-estimate>
                    <div class="field">
                        <label class="lbl" for="cabang">Cabang</label>
                        <select name="cabang" id="cabang" class="inp @error('cabang') err @enderror" data-branch>
                            @foreach ($outlets as $o)
                                <option value="{{ $o->id }}" data-region="{{ $o->price_region_id }}" @selected($selectedOutlet?->id === $o->id)>{{ $o->name }}</option>
                            @endforeach
                        </select>
                        @error('cabang')<div class="emsg"><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
                        <div class="hint">Harga satuan menyesuaikan cabang yang dipilih.</div>
                    </div>

                    <div class="field">
                        <label class="lbl" for="bahan">{{ $area ? 'Bahan' : 'Bahan kertas' }}</label>
                        <select name="bahan" id="bahan" class="inp @error('bahan') err @enderror" data-materials data-suffix="{{ $suffix }}">
                            @foreach ($product->activeMaterials as $m)
                                @php $p = $selectedOutlet ? $m->priceFor($selectedOutlet) : null; @endphp
                                <option value="{{ $m->id }}" data-name="{{ $m->name }}"
                                    data-prices="{{ json_encode($m->prices->mapWithKeys(fn ($mp) => [$mp->price_region_id => rupiah($mp->price)])) }}"
                                    @selected(old('bahan', request('bahan')) == $m->id) @disabled($p === null)>{{ $m->name }} – {{ $p === null ? 'tidak tersedia di cabang ini' : rupiah($p).$suffix }}</option>
                            @endforeach
                        </select>
                        @error('bahan')<div class="emsg"><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
                    </div>

                    @if ($area)
                        <div class="row2">
                            <div class="field">
                                <label class="lbl" for="panjang">Panjang ({{ $u }})</label>
                                <input type="text" inputmode="decimal" name="panjang" id="panjang" value="{{ old('panjang', request('panjang')) }}" class="inp @error('panjang') err @enderror" placeholder="0" data-rule="positive">
                                <div class="emsg" @error('panjang') @else hidden @enderror><x-icon name="alert" :size="13" /> <span>@error('panjang'){{ $message }}@enderror</span></div>
                            </div>
                            <div class="field">
                                <label class="lbl" for="lebar">Lebar ({{ $u }})</label>
                                <input type="text" inputmode="decimal" name="lebar" id="lebar" value="{{ old('lebar', request('lebar')) }}" class="inp @error('lebar') err @enderror" placeholder="0" data-rule="positive">
                                <div class="emsg" @error('lebar') @else hidden @enderror><x-icon name="alert" :size="13" /> <span>@error('lebar'){{ $message }}@enderror</span></div>
                            </div>
                        </div>
                    @endif

                    <div class="field">
                        <label class="lbl" for="jumlah">{{ $area ? 'Jumlah ('.$qtyUnit.')' : 'Jumlah kotak' }}</label>
                        <input type="text" inputmode="numeric" name="jumlah" id="jumlah" value="{{ old('jumlah', request('jumlah', 1)) }}" class="inp @error('jumlah') err @enderror" data-rule="integer">
                        <div class="emsg" @error('jumlah') @else hidden @enderror><x-icon name="alert" :size="13" /> <span>@error('jumlah'){{ $message }}@enderror</span></div>
                    </div>

                    @unless ($area)
                        <div class="note">Kartu nama dihitung per kotak sehingga kolom panjang dan lebar tidak ditampilkan.</div>
                    @else
                        <div class="hint">Gunakan satuan {{ $u === 'm' ? 'meter (m)' : 'sentimeter (cm)' }}. Desimal boleh memakai koma, contoh 1,5.@if ($product->sizeRounding()) Ukuran dibulatkan ke atas ke kelipatan {{ angka($product->sizeRounding()) }} {{ $u }}.@endif @if ($product->minUnitPrice()) Harga per buah minimal {{ rupiah($product->minUnitPrice()) }}; ukuran yang terlalu kecil tidak dapat dikerjakan.@endif</div>
                    @endunless

                    <button type="submit" class="btn bp btn-block" style="margin-top:16px"><x-icon name="calc" :size="18" /> Hitung Estimasi</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
