@extends('layouts.master')

@section('title', 'Dashboard – Inventory')
@section('top_title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan singkat data inventory Anda.')

@section('content')

    @if(session('success'))
        <div class="alert alert-success mb-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card card-stat">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted" style="font-size: 12px;">Total Produk</div>
                        <div style="font-size: 24px; font-weight: 600;">
                            {{ $productCount ?? 0 }}
                        </div>
                    </div>
                    <div class="card-stat-icon" style="background:#fee2e2;">
                        <i class="fa-solid fa-box text-danger"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-stat">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted" style="font-size: 12px;">Total Kategori</div>
                        <div style="font-size: 24px; font-weight: 600;">
                            {{ $categoryCount ?? 0 }}
                        </div>
                    </div>
                    <div class="card-stat-icon" style="background:#dbeafe;">
                        <i class="fa-solid fa-tags text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-stat">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted" style="font-size: 12px;">Total Pergerakan Stok</div>
                        <div style="font-size: 24px; font-weight: 600;">
                            {{ $movementCount ?? 0 }}
                        </div>
                    </div>
                    <div class="card-stat-icon" style="background:#ecfeff;">
                        <i class="fa-solid fa-arrow-right-arrow-left text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <strong>Pergerakan Stok Terbaru</strong>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0 align-middle">
                            <thead class="table-light">
                            <tr>
                                <th style="width: 40px;">#</th>
                                <th>Produk</th>
                                <th>Jenis</th>
                                <th>Qty</th>
                                <th>Tanggal</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($recentMovements ?? [] as $index => $mv)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $mv->product->name_product ?? '-' }}</td>
                                    <td>
                                        @if($mv->type_movement === 'in')
                                            <span class="badge bg-success-subtle text-success">Masuk</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger">Keluar</span>
                                        @endif
                                    </td>
                                    <td>{{ $mv->qty_movement }}</td>
                                    <td>{{ $mv->date_movement }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">
                                        Belum ada pergerakan stok.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <strong>Info Akun</strong>
                </div>
                <div class="card-body">
                    <p class="mb-1 text-muted" style="font-size: 13px;">Nama</p>
                    <p style="font-size: 14px; font-weight: 500;">
                        {{ auth()->user()->name_user }}
                    </p>

                    <p class="mb-1 text-muted" style="font-size: 13px;">Email</p>
                    <p style="font-size: 14px;">
                        {{ auth()->user()->email_user }}
                    </p>

                    <p class="mb-1 text-muted" style="font-size: 13px;">Role</p>
                    <p style="font-size: 14px;">
                        <span class="badge bg-dark">{{ auth()->user()->role_user }}</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
