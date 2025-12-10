@extends('layouts.master')

@section('title', 'Edit Pergerakan Stok')
@section('top_title', 'Edit Pergerakan Stok')
@section('page_title', 'Edit Pergerakan Stok')
@section('page_subtitle', 'Perbarui catatan stok masuk / keluar.')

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

<form action="{{ route('stock-movements.update', $movement->id_stock_movement) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="card border-0 shadow-sm">
        <div class="card-body row g-3">

            <div class="col-md-6">
                <label class="form-label">Produk</label>
                <input type="text" class="form-control form-control-sm"
                       value="{{ $movement->product->id_product ?? '-' }} - {{ $movement->product->name_product ?? '-' }}"
                       disabled>
            </div>

            <div class="col-md-3">
                <label class="form-label">Jenis</label>
                <select name="type_movement" class="form-select form-select-sm" required>
                    <option value="in"  {{ old('type_movement', $movement->type_movement) === 'in'  ? 'selected' : '' }}>Masuk</option>
                    <option value="out" {{ old('type_movement', $movement->type_movement) === 'out' ? 'selected' : '' }}>Keluar</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Qty</label>
                <input type="number" name="qty_movement"
                       class="form-control form-control-sm"
                       value={{ old('qty_movement', $movement->qty_movement) }} min="1" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Tanggal</label>
                <input type="date" name="date_movement"
                       class="form-control form-control-sm"
                       value="{{ old('date_movement', $movement->date_movement) }}">
            </div>

            <div class="col-md-8">
                <label class="form-label">Keterangan / Referensi</label>
                <input type="text" name="ref_movement"
                       class="form-control form-control-sm"
                       value="{{ old('ref_movement', $movement->ref_movement) }}">
            </div>

        </div>

        <div class="card-footer d-flex justify-content-between">
            <a href="{{ route('stock-movements.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
            <button class="btn btn-sm btn-primary">Update</button>
        </div>
    </div>
</form>

@endsection
