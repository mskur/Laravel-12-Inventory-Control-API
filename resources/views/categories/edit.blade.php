@extends('layouts.master')

@section('title', 'Edit Kategori')
@section('top_title', 'Edit Kategori')
@section('page_title', 'Edit Kategori')
@section('page_subtitle', 'Perbarui kategori.')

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

<form action="{{ route('categories.update', $category->id_category) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="card border-0 shadow-sm">
        <div class="card-body row g-2">
            <div class="col-md-6">
                <label>Nama Kategori</label>
                <input type="text" name="name_category"
                       value="{{ $category->name_category }}"
                       class="form-control form-control-sm" required>
            </div>

            <div class="col-md-6">
                <label>Deskripsi</label>
                <input type="text" name="desc_category"
                       value="{{ $category->desc_category }}"
                       class="form-control form-control-sm">
            </div>
        </div>

        <div class="card-footer text-end">
            <a href="{{ route('categories.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
            <button class="btn btn-sm btn-primary">Update</button>
        </div>
    </div>
</form>

@endsection
