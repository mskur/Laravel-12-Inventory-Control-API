@extends('layouts.master')

@section('title', 'Edit User – Inventory')
@section('top_title', 'Edit User')
@section('page_title', 'Edit User')
@section('page_subtitle', 'Perbarui data akun pengguna.')

@section('content')

    @if($errors->any())
        <div class="alert alert-danger mb-3">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li style="font-size: 13px;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('users.update', $user->id_user) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name_user" class="form-label">Nama</label>
                        <input type="text" name="name_user" id="name_user"
                               class="form-control form-control-sm"
                               value="{{ old('name_user', $user->name_user) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="email_user" class="form-label">Email</label>
                        <input type="email" name="email_user" id="email_user"
                               class="form-control form-control-sm"
                               value="{{ old('email_user', $user->email_user) }}" required>
                    </div>

                    <div class="col-md-4">
                        <label for="role_user" class="form-label">Role</label>
                        <select name="role_user" id="role_user"
                                class="form-select form-select-sm" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="superadmin" {{ old('role_user', $user->role_user) === 'superadmin' ? 'selected' : '' }}>
                                Superadmin
                            </option>
                            <option value="user" {{ old('role_user', $user->role_user) === 'user' ? 'selected' : '' }}>
                                User Biasa
                            </option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="password_user" class="form-label">
                            Password (opsional)
                        </label>
                        <input type="password" name="password_user" id="password_user"
                               class="form-control form-control-sm">
                        <small class="text-muted" style="font-size: 11px;">
                            Kosongkan jika tidak ingin mengubah password.
                        </small>
                    </div>

                    <div class="col-md-4">
                        <label for="password_user_confirmation" class="form-label">
                            Konfirmasi Password
                        </label>
                        <input type="password" name="password_user_confirmation" id="password_user_confirmation"
                               class="form-control form-control-sm">
                    </div>
                </div>

                <div class="mt-3 d-flex justify-content-between">
                    <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="fa-solid fa-save me-1"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
