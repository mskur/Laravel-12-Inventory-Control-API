@extends('layouts.master')

@section('title', 'Tambah Pergerakan Stok')
@section('top_title', 'Tambah Pergerakan Stok')
@section('page_title', 'Tambah Pergerakan Stok')
@section('page_subtitle', 'Catat stok masuk atau keluar.')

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

<form action="{{ route('stock-movements.store') }}" method="POST">
    @csrf

    <div class="card border-0 shadow-sm">
        <div class="card-body row g-3">

            {{-- LIVE SEARCH PRODUK --}}
            <div class="col-md-6 position-relative">
                <label class="form-label">Produk</label>

                {{-- input yang diketik user --}}
                <input type="text"
                       id="productSearch"
                       class="form-control form-control-sm"
                       placeholder="Ketik kode atau nama produk..."
                       autocomplete="off">

                {{-- nilai sebenarnya yang dikirim ke server --}}
                <input type="hidden"
                       name="id_product"
                       id="id_product"
                       value="{{ old('id_product', $selectedProductId ?? null) }}">

                {{-- dropdown suggestion --}}
                <div id="productDropdown"
                     class="list-group position-absolute w-100 shadow-sm"
                     style="z-index: 1000; max-height: 220px; overflow-y: auto; display: none;">

                    @foreach($products as $p)
                        <button type="button"
                                class="list-group-item list-group-item-action product-item"
                                data-id="{{ $p->id_product }}"
                                data-label="{{ $p->id_product }} - {{ $p->name_product }}">
                            <div class="d-flex justify-content-between">
                                <span>{{ $p->id_product }} - {{ $p->name_product }}</span>
                                <small class="text-muted">
                                    {{ $p->stock_product }} {{ $p->unit_product }}
                                </small>
                            </div>
                        </button>
                    @endforeach
                </div>

                <small class="text-muted d-block mt-1" style="font-size: 11px;">
                    Pilih salah satu produk dari daftar. Wajib memilih, tidak boleh kosong.
                </small>
            </div>

            <div class="col-md-3">
                <label class="form-label">Jenis</label>
                <select name="type_movement" class="form-select form-select-sm" required>
                    <option value="in"  {{ old('type_movement') === 'in'  ? 'selected' : '' }}>Masuk</option>
                    <option value="out" {{ old('type_movement') === 'out' ? 'selected' : '' }}>Keluar</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Qty</label>
                <input type="number" name="qty_movement"
                       class="form-control form-control-sm"
                       value="{{ old('qty_movement', 1) }}" min="1" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Tanggal</label>
                <input type="date" name="date_movement"
                       class="form-control form-control-sm"
                       value="{{ old('date_movement', date('Y-m-d')) }}">
            </div>

            <div class="col-md-8">
                <label class="form-label">Keterangan / Referensi</label>
                <input type="text" name="ref_movement"
                       class="form-control form-control-sm"
                       value="{{ old('ref_movement') }}"
                       placeholder="contoh: stok awal, pembelian, koreksi, dll">
            </div>

        </div>

        <div class="card-footer text-end">
            <a href="{{ route('stock-movements.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
            <button class="btn btn-sm btn-primary">Simpan</button>
        </div>
    </div>
</form>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput   = document.getElementById('productSearch');
        const dropdown      = document.getElementById('productDropdown');
        const hiddenInput   = document.getElementById('id_product');
        const items         = dropdown ? dropdown.querySelectorAll('.product-item') : [];

        if (!searchInput || !dropdown) return;

        // fungsi untuk filter list saat diketik
        function filterList() {
            const term = searchInput.value.toLowerCase().trim();
            let hasAny = false;

            items.forEach(function (btn) {
                const text = btn.dataset.label.toLowerCase();
                const match = !term || text.includes(term);
                btn.style.display = match ? '' : 'none';
                if (match) hasAny = true;
            });

            dropdown.style.display = hasAny ? 'block' : 'none';
        }

        // saat ketik di input
        searchInput.addEventListener('input', function () {
            // kosongkan hidden saat user mengubah teks
            hiddenInput.value = '';
            filterList();
        });

        // saat fokus ke input pertama kali, tampilkan dropdown
        searchInput.addEventListener('focus', function () {
            filterList();
        });

        // pilih salah satu produk
        items.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id    = this.dataset.id;
                const label = this.dataset.label;

                hiddenInput.value   = id;
                searchInput.value   = label;
                dropdown.style.display = 'none';
            });
        });

        // sembunyikan dropdown sedikit setelah blur (biar klik masih kebaca)
        searchInput.addEventListener('blur', function () {
            setTimeout(function () {
                dropdown.style.display = 'none';
            }, 150);
        });

        // kalau datang dari ?product=PRD0001 atau dari old() error
        if (hiddenInput.value) {
            const selected = Array.from(items).find(b => b.dataset.id === hiddenInput.value);
            if (selected) {
                searchInput.value = selected.dataset.label;
            }
        }
    });
</script>
@endpush
