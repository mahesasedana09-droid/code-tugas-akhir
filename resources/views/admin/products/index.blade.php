@extends('layouts.admin', ['menu' => 'produk', 'title' => 'Kelola Produk', 'crumb' => 'Data katalog / Produk'])

@section('content')
<div class="panel">
    <div class="ptop">
        <form action="{{ route('admin.produk.index') }}" method="get" class="filters">
            <div class="inp-wrap">
                <x-icon name="search" :size="17" />
                <input type="search" name="q" value="{{ $search }}" class="inp" placeholder="Cari produk...">
            </div>
            <select name="kategori" class="inp" data-autosubmit aria-label="Filter kategori">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($categoryId == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('admin.produk.create') }}" class="btn bp"><x-icon name="plus" :size="17" /> Tambah Produk</a>
    </div>

    <div class="tbl-wrap">
        <table>
            <thead><tr><th>Produk</th><th>Kategori</th><th>Satuan Harga</th><th>Jumlah Bahan</th><th>Status Tampil</th><th style="width:180px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($products as $product)
                <tr>
                    <td><div class="pcell"><div class="thumb"><x-product-media :product="$product" /></div><b>{{ $product->name }}</b></div></td>
                    <td>{{ $product->category->name }}</td>
                    <td>{{ $product->unitLabel() }}</td>
                    <td><a href="{{ route('admin.bahan.index', ['produk' => $product->id]) }}" style="color:var(--navy);font-weight:600">{{ $product->materials_count }} bahan</a></td>
                    <td><span class="st {{ $product->is_visible ? 'y' : 'n' }}">{{ $product->is_visible ? 'Tampil' : 'Disembunyikan' }}</span></td>
                    <td>
                        <div class="acts">
                            <a href="{{ route('admin.produk.edit', $product) }}" class="sbtn se"><x-icon name="edit" :size="14" /> Ubah</a>
                            <form action="{{ route('admin.produk.destroy', $product) }}" method="post" data-confirm="Hapus produk {{ $product->name }} beserta seluruh bahannya?">
                                @csrf @method('DELETE')
                                <button type="submit" class="sbtn sd"><x-icon name="trash" :size="14" /> Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">Produk tidak ditemukan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($products->hasPages())
        <div class="pagination">
            @if ($products->onFirstPage())<span class="dis">‹</span>@else<a href="{{ $products->previousPageUrl() }}">‹</a>@endif
            @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                <a href="{{ $url }}" class="{{ $page === $products->currentPage() ? 'on' : '' }}">{{ $page }}</a>
            @endforeach
            @if ($products->hasMorePages())<a href="{{ $products->nextPageUrl() }}">›</a>@else<span class="dis">›</span>@endif
        </div>
    @endif
</div>
@endsection
