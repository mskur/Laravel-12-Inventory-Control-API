@extends('layouts.master')

@section('title', 'Manajemen User – Inventory')
@section('top_title', 'Manajemen User')
@section('page_title', 'Manajemen User')
@section('page_subtitle', 'Daftar akun yang terdaftar dalam sistem.')

@section('content')

    @if(session('success'))
        <div class="alert alert-success mb-3">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mb-3">
            {{ session('error') }}
        </div>
    @endif

    <div class="mb-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Daftar Pengguna</h6>
        <a href="{{ route('users.create') }}" class="btn btn-sm btn-primary">
            <i class="fa-solid fa-user-plus me-1"></i> Tambah User
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm mb-0 align-middle">
                    <thead class="table-light">
                    <tr>
                        <th style="width:40px;">#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Dibuat</th>
                        <th style="width:130px;">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($users as $index => $user)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $user->name_user }}</td>
                            <td>{{ $user->email_user }}</td>
                            <td>
                                @if($user->role_user === 'superadmin')
                                    <span class="badge bg-dark">superadmin</span>
                                @else
                                    <span class="badge bg-secondary">user</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at?->format('d-m-Y H:i') }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('users.edit', $user->id_user) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    <form action="{{ route('users.destroy', $user->id_user) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">
                                Belum ada pengguna lain.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
