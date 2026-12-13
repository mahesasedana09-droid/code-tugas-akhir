@php $isEdit = $product->exists; @endphp
@extends('layouts.admin', [
    'menu' => 'produk',
    'title' => $isEdit ? 'Ubah Produk' : 'Tambah Produk',
    'crumb' => 'Data katalog / Produk / '.($isEdit ? 'Ubah' : 'Tambah'),
])

@section('content')
@if ($errors->any())
    <div class="alert alert-err"><x-icon name="alert" :size="16" /> Periksa kembali isian yang ditandai merah.</div>
@endif

<form action="{{ $isEdit ? route('admin.produk.update', $product) : route('admin.produk.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="two-col">
        <div class="panel">
            <span class="panel-title">Informasi produk</span>

            <div class="field" style="margin-top:14px">
                <label class="lbl" for="name">Nama produk <span class="req">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" class="inp @error('name') err @enderror" maxlength="150" required>
                @error('name')<div class="emsg"><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
            </div>

            <div class="row2">
                <div class="field">
                    <label class="lbl" for="category_id">Kategori <span class="req">*</span></label>
                    <select name="category_id" id="category_id" class="inp @error('category_id') err @enderror" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="emsg"><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label class="lbl" for="price_unit">Satuan harga <span class="req">*</span></label>
                    <select name="price_unit" id="price_unit" class="inp @error('price_unit') err @enderror" required>
                        @foreach (\App\Models\Product::UNITS as $value => $label)
                            <option value="{{ $value }}" @selected(old('price_unit', $product->price_unit) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('price_unit')<div class="emsg"><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
                </div>
            </div>
            <div class="hint">Satuan harga menentukan rumus estimasi: per m² dan per cm² memakai panjang × lebar × jumlah, sedangkan per kotak memakai jumlah kotak.</div>

            <div class="field">
                <label class="lbl" for="description">Deskripsi</label>
                <textarea name="description" id="description" class="inp" rows="3">{{ old('description', $product->description) }}</textarea>
            </div>
            <div class="field">
                <label class="lbl" for="specification">Spesifikasi</label>
                <textarea name="specification" id="specification" class="inp" rows="3" placeholder="Satu spesifikasi per baris">{{ old('specification', $product->specification) }}</textarea>
            </div>

            <div style="display:flex;gap:24px;flex-wrap:wrap;margin-top:16px">
                <label class="switch">
                    <input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $product->is_visible))>
                    <span class="sw"></span> Tampilkan di katalog
                </label>
                <label class="switch">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))>
                    <span class="sw"></span> Produk unggulan
                </label>
            </div>
        </div>

        <div class="panel" style="display:flex;flex-direction:column">
            <span class="panel-title">Gambar produk</span>
            <div class="preview" id="img-preview">
                @if ($isEdit)
                    <x-product-media :product="$product" style="height:100%" />
                @else
                    <x-art type="spanduk" style="height:100%;opacity:.5" />
                @endif
            </div>
            <label class="upload">
                <x-icon name="upload" :size="26" />
                <span id="img-preview-info">Klik untuk {{ $isEdit && $product->image ? 'mengganti' : 'memilih' }} gambar</span><br>
                <span style="font-size:11.5px">JPG atau PNG, maksimal 2 MB</span>
                <input type="file" name="image" accept="image/jpeg,image/png" data-preview="img-preview">
            </label>
            @error('image')<div class="emsg"><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror

            <div class="form-actions" style="margin-top:auto;padding-top:18px">
                <a href="{{ route('admin.produk.index') }}" class="btn bg">Batal</a>
                <button type="submit" class="btn bp"><x-icon name="check" :size="17" /> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Produk' }}</button>
            </div>
        </div>
    </div>
</form>
@endsection
