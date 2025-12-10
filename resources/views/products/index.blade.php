@extends('layouts.master')

@section('title', 'Produk')
@section('top_title', 'Produk')
@section('page_title', 'Produk')
@section('page_subtitle', 'Daftar produk yang terdaftar dalam sistem.')

@section('content')

@if(session('success'))
    <div class="alert alert-success mb-2">{{ session('success') }}</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">
    <form class="d-flex gap-2" method="GET" action="{{ route('products.index') }}">
        <input type="text" name="q" value="{{ request('q') }}"
               placeholder="Cari nama / kode produk"
               class="form-control form-control-sm" style="width: 220px;">
        <button class="btn btn-sm btn-outline-secondary" type="submit">
            <i class="fa fa-search"></i>
        </button>
        @if(request('q'))
            <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-danger">
                Reset
            </a>
        @endif
    </form>

    <a href="{{ route('products.create') }}" class="btn btn-sm btn-primary">
        <i class="fa-solid fa-plus"></i> Tambah Produk
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-sm mb-0 align-middle">
            <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Kategori</th>
                @if(auth()->user()->role_user === 'superadmin')
                    <th>Pemilik</th>
                @endif
                <th>Stok</th>
                <th>Status</th>
                <th width="130">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($products as $i => $p)
                <tr>
                    <td>{{ $products->firstItem() + $i }}</td>
                    <td>{{ $p->id_product }}</td>
                    <td>
                        {{ $p->name_product }}
                        @if($p->photo_product)
                            <br>
                            <img src="{{ asset('/storage/'.$p->photo_product) }}"
                                 alt="foto"
                                 style="height:36px;border-radius:4px;margin-top:4px;">
                        @endif
                    </td>
                    <td>{{ $p->category->name_category ?? '-' }}</td>
                    @if(auth()->user()->role_user === 'superadmin')
                        <td>{{ $p->user->name_user ?? '-' }}</td>
                    @endif
                    <td>{{ $p->stock_product }} {{ $p->unit_product }}</td>
                    <td>
                        @if($p->is_active)
                            <span class="badge bg-success-subtle text-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('products.edit', $p->id_product) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fa fa-pen"></i>
                            </a>

                            <form action="{{ route('products.destroy', $p->id_product) }}"
                                  method="POST"
                                  onsubmit="return confirm('Hapus produk ini?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->role_user === 'superadmin' ? 8 : 7 }}"
                        class="text-center text-muted py-3">
                        Belum ada produk.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($products instanceof \Illuminate\Pagination\AbstractPaginator)
        <div class="card-footer border-0">
            {{ $products->links() }}
        </div>
    @endif
</div>

@endsection
