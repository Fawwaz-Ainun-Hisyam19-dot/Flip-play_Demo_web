<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Mendaftarkan pengguna baru dengan role default 'user'.
     * Role sengaja tidak dibaca dari request agar tidak bisa disalahgunakan.
     */
    public function register(RegisterRequest $request)
    {
        $user = User::create($request->validated());
        $user->refresh(); // Memuat nilai default kolom 'role' dari database

        return response()->json([
            'status'  => 'success',
            'message' => 'Registrasi akun berhasil.',
            'data'    => new UserResource($user),
        ], 201);
    }

    /**
     * Autentikasi pengguna menggunakan email & password, mengembalikan JWT token.
     */
    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        if (! $token = auth('api')->attempt($credentials)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Email atau password salah.',
            ], 401);
        }

        return response()->json([
            'status'       => 'success',
            'message'      => 'Login berhasil.',
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => auth('api')->factory()->getTTL() * 60,
            'user'         => new UserResource(auth('api')->user()),
        ], 200);
    }

    /**
     * Mengambil profil pengguna yang sedang aktif berdasarkan JWT token.
     */
    public function me()
    {
        return response()->json([
            'status' => 'success',
            'data'   => new UserResource(auth('api')->user()),
        ], 200);
    }

    /**
     * Mengakhiri sesi dan memasukkan JWT token ke blacklist agar tidak bisa dipakai lagi.
     */
    public function logout()
    {
        auth('api')->logout();

        return response()->json([
            'status'  => 'success',
            'message' => 'Logout berhasil, token telah dinonaktifkan.',
        ], 200);
    }
}
