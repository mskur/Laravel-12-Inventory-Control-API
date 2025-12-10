@extends('layouts.master')

@section('title', 'Pergerakan Stok')
@section('top_title', 'Pergerakan Stok')
@section('page_title', 'Pergerakan Stok')
@section('page_subtitle', 'Catatan stok masuk dan keluar.')

@section('content')

@if(session('success'))
    <div class="alert alert-success mb-2">{{ session('success') }}</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">
    <form class="d-flex gap-2" method="GET" action="{{ route('stock-movements.index') }}">
        <input type="text" name="q" value="{{ request('q') }}"
               placeholder="Cari produk"
               class="form-control form-control-sm" style="width: 220px;">

        <select name="type" class="form-select form-select-sm" style="width: 130px;">
            <option value="">Semua jenis</option>
            <option value="in"  {{ request('type') === 'in'  ? 'selected' : '' }}>Masuk</option>
            <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>Keluar</option>
        </select>

        <button class="btn btn-sm btn-outline-secondary" type="submit">
            <i class="fa fa-search"></i>
        </button>
        @if(request('q') || request('type'))
            <a href="{{ route('stock-movements.index') }}" class="btn btn-sm btn-outline-danger">
                Reset
            </a>
        @endif
    </form>

    <a href="{{ route('stock-movements.create') }}" class="btn btn-sm btn-primary">
        <i class="fa-solid fa-plus"></i> Tambah Pergerakan
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-sm mb-0 align-middle">
            <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Tanggal</th>
                <th>Produk</th>
                <th>Jenis</th>
                <th>Qty</th>
                <th>Keterangan</th>
                @if(auth()->user()->role_user === 'superadmin')
                    <th>Pengguna</th>
                @endif
                <th width="110">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($movements as $i => $mv)
                <tr>
                    <td>{{ $movements->firstItem() + $i }}</td>
                    <td>{{ $mv->date_movement }}</td>
                    <td>{{ $mv->product->name_product ?? '-' }}</td>
                    <td>
                        @if($mv->type_movement === 'in')
                            <span class="badge bg-success-subtle text-success">Masuk</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger">Keluar</span>
                        @endif
                    </td>
                    <td>{{ $mv->qty_movement }}</td>
                    <td>{{ $mv->ref_movement }}</td>
                    @if(auth()->user()->role_user === 'superadmin')
                        <td>{{ $mv->user->name_user ?? '-' }}</td>
                    @endif
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('stock-movements.edit', $mv->id_stock_movement) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fa fa-pen"></i>
                            </a>
                            <form action="{{ route('stock-movements.destroy', $mv->id_stock_movement) }}"
                                  method="POST"
                                  onsubmit="return confirm('Hapus pergerakan ini? Stok akan dikembalikan.');">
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
                        Belum ada pergerakan stok.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($movements instanceof \Illuminate\Pagination\AbstractPaginator)
    <div class="mt-3 d-flex justify-content-between align-items-center">
        <div style="font-size: 13px;">
            Menampilkan {{ $movements->firstItem() }} sampai {{ $movements->lastItem() }}
            dari {{ $movements->total() }} data
        </div>
        <div>
            {{ $movements->links() }}
        </div>
    </div>
@endif

@endsection
