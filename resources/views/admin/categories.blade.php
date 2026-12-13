@extends('layouts.admin', ['menu' => 'kategori', 'title' => 'Kelola Kategori', 'crumb' => 'Data katalog / Kategori'])

@php
    // Buka kembali modal bila validasi gagal.
    $reopen = $errors->any() ? old('form_id') : null;
    $editing = $reopen && $reopen !== 'new';
@endphp

@section('content')
<div class="panel">
    <div class="ptop">
        <form action="{{ route('admin.kategori.index') }}" method="get" class="filters">
            <div class="inp-wrap">
                <x-icon name="search" :size="17" />
                <input type="search" name="q" value="{{ $search }}" class="inp" placeholder="Cari kategori...">
            </div>
        </form>
        <button type="button" class="btn bp" data-modal-open="modal-kategori"
            data-fill="{{ json_encode(['_action' => route('admin.kategori.store'), '_method' => 'POST', '_title' => 'Tambah Kategori', 'form_id' => 'new', 'name' => '', 'description' => '']) }}">
            <x-icon name="plus" :size="17" /> Tambah Kategori
        </button>
    </div>

    <div class="tbl-wrap">
        <table>
            <thead><tr><th style="width:60px">No</th><th>Nama Kategori</th><th>Keterangan</th><th>Jumlah Produk</th><th style="width:180px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><b>{{ $category->name }}</b></td>
                    <td class="muted" style="font-size:13px">{{ \Illuminate\Support\Str::limit($category->description, 60) ?: '–' }}</td>
                    <td style="white-space:nowrap">{{ $category->products_count }} produk</td>
                    <td>
                        <div class="acts">
                            <button type="button" class="sbtn se" data-modal-open="modal-kategori"
                                data-fill="{{ json_encode(['_action' => route('admin.kategori.update', $category), '_method' => 'PUT', '_title' => 'Ubah Kategori', 'form_id' => $category->id, 'name' => $category->name, 'description' => $category->description]) }}">
                                <x-icon name="edit" :size="14" /> Ubah
                            </button>
                            <form action="{{ route('admin.kategori.destroy', $category) }}" method="post" data-confirm="Hapus kategori {{ $category->name }}?">
                                @csrf @method('DELETE')
                                <button type="submit" class="sbtn sd"><x-icon name="trash" :size="14" /> Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">Kategori tidak ditemukan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('modals')
<div class="overlay {{ $reopen ? 'open' : '' }}" id="modal-kategori">
    <div class="modal" role="dialog" aria-modal="true">
        <form action="{{ $editing ? route('admin.kategori.update', $reopen) : route('admin.kategori.store') }}" method="post">
            @csrf
            <input type="hidden" name="_method" value="{{ $editing ? 'PUT' : 'POST' }}">
            <input type="hidden" name="form_id" value="{{ $reopen ?? 'new' }}">
            <div class="modal-head">
                <b data-modal-title>{{ $editing ? 'Ubah Kategori' : 'Tambah Kategori' }}</b>
                <button type="button" data-modal-close aria-label="Tutup"><x-icon name="x" /></button>
            </div>
            <div class="field" style="margin-top:16px">
                <label class="lbl" for="cat-name">Nama kategori <span class="req">*</span></label>
                <input type="text" name="name" id="cat-name" value="{{ old('name') }}" class="inp @error('name') err @enderror" maxlength="100" required>
                @error('name')<div class="emsg" data-server><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label class="lbl" for="cat-desc">Keterangan</label>
                <textarea name="description" id="cat-desc" class="inp" rows="3" placeholder="Keterangan singkat kategori (opsional)">{{ old('description') }}</textarea>
            </div>
            <div class="form-actions">
                <button type="button" class="btn bg" data-modal-close>Batal</button>
                <button type="submit" class="btn bp">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endpush
