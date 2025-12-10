<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // TAMPILKAN FORM LOGIN
    public function showLogin()
    {
        // Kalau sudah login, langsung ke dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('login');
    }

    // PROSES LOGIN
    public function login(Request $request)
    {
        // Validasi form
        $request->validate([
            'email_user'    => 'required|email',
            'password_user' => 'required',
        ]);

        // Cari user berdasarkan email_user
        $user = User::where('email_user', $request->email_user)->first();

        if (!$user) {
            return back()
                ->withInput()
                ->with('error', 'Email tidak terdaftar.');
        }

        if (!Hash::check($request->password_user, $user->password_user)) {
            return back()
                ->withInput()
                ->with('error', 'Password yang Anda masukkan salah.');
        }

        // session()->put('login_test', 'OK');
        // Login manual
        Auth::login($user);

        // dd(Auth::check(), auth()->user());

        return redirect()->route('dashboard');
    }

    // LOGOUT
    public function logout()
    {
        Auth::logout();

        return redirect()->route('login')
            ->with('success', 'Anda telah logout.');
    }
}
