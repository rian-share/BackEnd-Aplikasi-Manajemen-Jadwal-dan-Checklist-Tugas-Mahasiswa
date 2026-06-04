<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function registrasi(Request $r)
    {
        $r->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|confirmed|min:8',
        ]);

        $user = User::create([
            'name' => $r->name,
            'email' => $r->email,
            'password' => $r->password,
        ]);
        return response()->json([
            'message' => 'Anda berhasil registrasi'
        ], 201);
    }

    public function login(Request $r)
    {
        try {
            $r->validate([
                'password' => 'required',
                'email' => 'required|email'
            ]);
            $user = User::where('email', $r->email)->first();
            $token = $user->createToken('auth_token')->plainTextToken;
            if (!$user || !password_verify($r->password, $user->password)) {
                return response()->json([
                    'message' => 'Login gagal, pastikan email dan password benar'
                ], 401);
            }
            return response()->json([
                'message' => 'Login berhasil',
                'user' => $user,
                'token' => $token
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Login gagal',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
