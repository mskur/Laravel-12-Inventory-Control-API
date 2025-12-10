<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // LIST USER
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();

        return view('users.index', compact('users'));
    }

    // FORM TAMBAH USER
    public function create()
    {
        return view('users.create');
    }

    // SIMPAN USER BARU
    public function store(Request $request)
    {
        $request->validate([
            'name_user'     => 'required|string|max:100',
            'email_user'    => 'required|email|max:150|unique:users,email_user',
            'password_user' => 'required|min:6|confirmed',
            'role_user'     => 'required|in:superadmin,user',
        ]);

        User::create([
            'name_user'     => $request->name_user,
            'email_user'    => $request->email_user,
            'password_user' => Hash::make($request->password_user),
            'role_user'     => $request->role_user,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User baru berhasil dibuat.');
    }

    // FORM EDIT USER
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // UPDATE USER
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name_user'  => 'required|string|max:100',
            'email_user' => 'required|email|max:150|unique:users,email_user,' . $user->id_user . ',id_user',
            'role_user'  => 'required|in:superadmin,user',
            'password_user' => 'nullable|min:6|confirmed',
        ]);

        $user->name_user  = $request->name_user;
        $user->email_user = $request->email_user;
        $user->role_user  = $request->role_user;

        // password hanya diupdate kalau diisi
        if ($request->filled('password_user')) {
            $user->password_user = Hash::make($request->password_user);
        }

        $user->save();

        return redirect()->route('users.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    // HAPUS USER
    public function destroy(User $user)
    {
        // Jangan izinkan hapus diri sendiri
        if (auth()->id() === $user->id_user) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
