@extends('layouts.master')

@section('title', 'Kategori')
@section('top_title', 'Kategori')
@section('page_title', 'Kategori')
@section('page_subtitle', 'Manajemen kategori produk.')

@section('content')

@if(session('success'))
    <div class="alert alert-success mb-2">{{ session('success') }}</div>
@endif

<div class="d-flex justify-content-between mb-2">
    <h6>Daftar Kategori</h6>

    @if(auth()->user()->role_user === 'superadmin')
        <a href="{{ route('categories.create') }}" class="btn btn-sm btn-primary">
            <i class="fa-solid fa-plus"></i> Tambah
        </a>
    @endif
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-sm mb-0 align-middle">
            <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                @if(auth()->user()->role_user === 'superadmin')
                    <th width="120">Aksi</th>
                @endif
            </tr>
            </thead>
            <tbody>
            @foreach($categories as $i => $cat)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $cat->id_category }}</td>
                    <td>{{ $cat->name_category }}</td>
                    <td>{{ $cat->desc_category }}</td>

                    @if(auth()->user()->role_user === 'superadmin')
                    <td>
                        <a href="{{ route('categories.edit', $cat->id_category) }}"
                           class="btn btn-sm btn-outline-primary">
                            <i class="fa fa-edit"></i>
                        </a>

                        <form action="{{ route('categories.destroy', $cat->id_category) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    </td>
                    @endif
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
