@extends('layouts.admin', ['menu' => 'bahan', 'title' => 'Kelola Bahan dan Harga', 'crumb' => 'Data katalog / Bahan & Harga'])

@php
    $reopen = $errors->any() ? old('form_id') : null;
    $editing = $reopen && $reopen !== 'new';
    $unit = $product?->unitLabel();
@endphp

@section('content')
@if (! $product)
    <div class="panel">
        <div class="empty">
            <div class="ei"><x-icon name="box" :size="38" /></div>
            <div style="font-weight:800">Belum ada produk</div>
            <div class="sub" style="margin:6px 0 16px">Tambahkan produk terlebih dahulu sebelum mengisi bahan dan harga.</div>
            <a href="{{ route('admin.produk.create') }}" class="btn bp"><x-icon name="plus" :size="17" /> Tambah Produk</a>
        </div>
    </div>
@else
<div class="panel">
    <div class="ptop">
        <form action="{{ route('admin.bahan.index') }}" method="get" class="selector">
            <label for="produk" style="font-size:14px;font-weight:600">Produk:</label>
            <select name="produk" id="produk" class="inp" style="width:auto;min-width:220px" data-autosubmit>
                @foreach ($products->groupBy(fn ($p) => $p->category->name) as $categoryName => $group)
                    <optgroup label="{{ $categoryName }}">
                        @foreach ($group as $p)
                            <option value="{{ $p->id }}" @selected($p->id === $product->id)>{{ $p->name }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
            <span class="badge" style="font-size:12px;padding:4px 10px">Satuan: per {{ $unit }}</span>
            <span class="badge" style="font-size:12px;padding:4px 10px">Wilayah harga: {{ $outlet->priceRegion->name }}</span>
        </form>
        <button type="button" class="btn bp" data-modal-open="modal-bahan"
            data-fill="{{ json_encode(['_action' => route('admin.bahan.store'), '_method' => 'POST', '_title' => 'Tambah Bahan', 'form_id' => 'new', 'name' => '', 'price' => '', 'is_active' => true]) }}">
            <x-icon name="plus" :size="17" /> Tambah Bahan
        </button>
    </div>

    <div class="tbl-wrap">
        <table>
            <thead><tr><th style="width:60px">No</th><th>Nama Bahan</th><th>Harga {{ $outlet->priceRegion->name }}</th><th>Harga wilayah lain</th><th>Satuan</th><th>Status</th><th style="width:180px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($materials as $material)
                @php
                    $own = $material->priceInRegion($regionId);
                    $others = $material->prices->where('price_region_id', '!=', $regionId);
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><b>{{ $material->name }}</b></td>
                    <td>{!! $own === null ? '<span class="muted">Belum diisi</span>' : e(rupiah($own)) !!}</td>
                    <td style="font-size:13px">
                        @forelse ($others as $mp)
                            {{ $mp->priceRegion->name }}: {{ rupiah($mp->price) }}@if (! $loop->last)<br>@endif
                        @empty
                            <span class="muted">–</span>
                        @endforelse
                    </td>
                    <td>{{ $unit }}</td>
                    <td><span class="st {{ $material->is_active ? 'y' : 'n' }}">{{ $material->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <div class="acts">
                            <button type="button" class="sbtn se" data-modal-open="modal-bahan"
                                data-fill="{{ json_encode(['_action' => route('admin.bahan.update', $material), '_method' => 'PUT', '_title' => $own === null ? 'Isi Harga Bahan' : 'Ubah Bahan', 'form_id' => $material->id, 'name' => $material->name, 'price' => $own === null ? '' : angka($own), 'is_active' => $material->is_active]) }}">
                                <x-icon name="edit" :size="14" /> {{ $own === null ? 'Isi harga' : 'Ubah' }}
                            </button>
                            <form action="{{ route('admin.bahan.destroy', $material) }}" method="post" data-confirm="Hapus harga {{ $material->name }} untuk wilayah {{ $outlet->priceRegion->name }}?">
                                @csrf @method('DELETE')
                                <button type="submit" class="sbtn sd"><x-icon name="trash" :size="14" /> Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="muted">Belum ada bahan untuk produk ini. Produk tanpa bahan aktif tidak dapat dihitung estimasinya.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="note">Anda mengelola harga wilayah <b>{{ $outlet->priceRegion->name }}</b> sebagai admin {{ $outlet->name }}. Harga ini langsung dipakai fitur estimasi untuk semua cabang di wilayah yang sama, sedangkan harga wilayah lain hanya ditampilkan. Bahan tanpa harga di suatu wilayah tidak dapat dipilih pelanggan pada cabang di wilayah tersebut, dan bahan nonaktif tidak ditampilkan kepada pelanggan.</div>
</div>
@endif
@endsection

@if ($product)
@push('modals')
<div class="overlay {{ $reopen ? 'open' : '' }}" id="modal-bahan">
    <div class="modal" role="dialog" aria-modal="true">
        <form action="{{ $editing ? route('admin.bahan.update', $reopen) : route('admin.bahan.store') }}" method="post">
            @csrf
            <input type="hidden" name="_method" value="{{ $editing ? 'PUT' : 'POST' }}">
            <input type="hidden" name="form_id" value="{{ $reopen ?? 'new' }}">
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <div class="modal-head">
                <b data-modal-title>{{ $editing ? 'Ubah Bahan' : 'Tambah Bahan' }}</b>
                <button type="button" data-modal-close aria-label="Tutup"><x-icon name="x" /></button>
            </div>
            <div class="sub" style="margin-top:4px">Produk: <b>{{ $product->name }}</b> · Wilayah harga: <b>{{ $outlet->priceRegion->name }}</b></div>
            <div class="field" style="margin-top:14px">
                <label class="lbl" for="mat-name">Nama bahan <span class="req">*</span></label>
                <input type="text" name="name" id="mat-name" value="{{ old('name') }}" class="inp @error('name') err @enderror" maxlength="120" required>
                @error('name')<div class="emsg" data-server><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label class="lbl" for="mat-price">Harga satuan wilayah {{ $outlet->priceRegion->name }} (Rp per {{ $unit }}) <span class="req">*</span></label>
                <input type="text" inputmode="decimal" name="price" id="mat-price" value="{{ old('price') }}" class="inp @error('price') err @enderror" placeholder="Contoh: 25000" required>
                @error('price')<div class="emsg" data-server><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
            </div>
            <label class="switch" style="margin-top:16px">
                <input type="checkbox" name="is_active" value="1" @checked($reopen ? old('is_active') : true)>
                <span class="sw"></span> Aktif (tampil pada formulir estimasi)
            </label>
            <div class="form-actions">
                <button type="button" class="btn bg" data-modal-close>Batal</button>
                <button type="submit" class="btn bp">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endpush
@endif
