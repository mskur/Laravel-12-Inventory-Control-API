@extends('layouts.master')

@section('title', 'Tambah Produk')
@section('top_title', 'Tambah Produk')
@section('page_title', 'Tambah Produk')
@section('page_subtitle', 'Input produk baru ke dalam sistem.')

@section('content')

@if($errors->any())
    <div class="alert alert-danger mb-2">
        <ul class="mb-0">
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="card border-0 shadow-sm">
        <div class="card-body row g-3">

            <div class="col-md-6">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="name_product"
                       class="form-control form-control-sm"
                       value="{{ old('name_product') }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <select name="id_category" class="form-select form-select-sm">
                    <option value="">-- Tanpa Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id_category }}"
                            {{ old('id_category') == $cat->id_category ? 'selected' : '' }}>
                            {{ $cat->name_category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Harga Beli</label>
                <input type="number" name="purchase_price"
                       class="form-control form-control-sm"
                       value="{{ old('purchase_price') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Harga Jual</label>
                <input type="number" name="selling_price"
                       class="form-control form-control-sm"
                       value="{{ old('selling_price') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stock_product"
                       class="form-control form-control-sm"
                       value="{{ old('stock_product', 0) }}" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Satuan</label>
                <input type="text" name="unit_product"
                       class="form-control form-control-sm"
                       value="{{ old('unit_product', 'pcs') }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Foto Produk (opsional)</label>
                <input type="file" name="photo_product"
                       class="form-control form-control-sm" accept="image/*">
            </div>

            <div class="col-md-6">
                <label class="form-label">Deskripsi</label>
                <textarea name="desc_product" rows="2"
                          class="form-control form-control-sm">{{ old('desc_product') }}</textarea>
            </div>

            <div class="col-md-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox"
                           name="is_active" id="is_active"
                           value="1" checked>
                    <label class="form-check-label" for="is_active">
                        Produk aktif
                    </label>
                </div>
            </div>

        </div>

        <div class="card-footer text-end">
            <a href="{{ route('products.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
            <button class="btn btn-sm btn-primary">Simpan</button>
        </div>
    </div>
</form>

@endsection
