<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class ApiTokenAuth
{
    public function handle(Request $request, Closure $next)
    {
        // token dikirim di header: Authorization: Bearer xxx
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json(['message' => 'Token tidak ada'], 401);
        }

        // kita simpan token dalam bentuk hash di DB (lebih aman dikit)
        $hashed = hash('sha256', $token);

        $user = User::where('api_token', $hashed)->first();

        if (! $user) {
            return response()->json(['message' => 'Token tidak valid'], 401);
        }

        // tempel user ke request (seperti auth())
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
