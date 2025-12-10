@extends('layouts.master')

@section('title', 'Tambah Kategori')
@section('top_title', 'Tambah Kategori')
@section('page_title', 'Tambah Kategori')
@section('page_subtitle', 'Input kategori baru.')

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

<form action="{{ route('categories.store') }}" method="POST">
    @csrf

    <div class="card border-0 shadow-sm">
        <div class="card-body row g-2">
            <div class="col-md-6">
                <label>Nama Kategori</label>
                <input type="text" name="name_category" class="form-control form-control-sm" required>
            </div>

            <div class="col-md-6">
                <label>Deskripsi</label>
                <input type="text" name="desc_category" class="form-control form-control-sm">
            </div>
        </div>

        <div class="card-footer text-end">
            <a href="{{ route('categories.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
            <button class="btn btn-sm btn-primary">Simpan</button>
        </div>
    </div>
</form>

@endsection
