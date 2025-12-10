<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthApiController extends Controller
{
    // POST /api/login
    public function login(Request $request)
    {
        $request->validate([
            'email_user'    => 'required|email',
            'password_user' => 'required',
        ]);

        // cari user berdasarkan email_user (bukan kolom email)
        $user = User::where('email_user', $request->email_user)->first();

        if (! $user || ! Hash::check($request->password_user, $user->password_user)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah',
                'data'    => null,
            ], 401);
        }

        // generate token acak
        $plainToken = Str::random(60);

        // simpan hash token ke DB
        $user->api_token = hash('sha256', $plainToken);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'data'    => [
                'token'     => $plainToken,       // dipakai di Postman / client
                'id_user'   => $user->id_user,
                'name_user' => $user->name_user,
                'email_user'=> $user->email_user,
                'role_user' => $user->role_user,
            ],
        ]);
    }

    // GET /api/me  (butuh token)
    public function me(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'message' => 'Profil user',
            'data'    => [
                'id_user'   => $user->id_user,
                'name_user' => $user->name_user,
                'email_user'=> $user->email_user,
                'role_user' => $user->role_user,
            ],
        ]);
    }

    // POST /api/logout (butuh token)
    public function logout(Request $request)
    {
        $user = $request->user();
        $user->api_token = null;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil',
            'data'    => null,
        ]);
    }
}
