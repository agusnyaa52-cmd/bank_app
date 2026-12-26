<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Teller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'nullable|email|required_without:nip',
            'nip' => 'nullable|string|required_without:email',
            'password' => 'required|string',
        ]);

        if ($request->filled('email') && $request->filled('nip')) {
            return response()->json([
                'message' => 'Gunakan email atau NIP, bukan keduanya.'
            ], 422);
        }

        // Login Admin
        if ($request->filled('email')) {
            $user = User::where('email', $request->email)->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                return response()->json([
                    'message' => 'Email atau password salah.'
                ], 401);
            }

            $role = $user->role;
        }

        // Login Teller
        else {
            $user = Teller::where('nip', $request->nip)->first();

            if (!$user || !Hash::check($request->password, $user->password_hash)) {
                return response()->json([
                    'message' => 'NIP atau password salah.'
                ], 401);
            }

            if ($user->status !== 'aktif') {
                return response()->json([
                    'message' => 'Akun teller tidak aktif.'
                ], 403);
            }

            $role = 'teller';
        }

        $token = $user->createToken('bank-app')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'token' => $token,
            'user' => $user,
            'role' => $role,
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Logout berhasil.'
        ], 200);
    }

    public function profile(Request $request)
    {
        return response()->json([
            'user' => $request->user(),
        ], 200);
    }
}
