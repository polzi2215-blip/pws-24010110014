<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use Dedoc\Scramble\Attributes\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Login pengguna
     *
     * Menukar email dan password dengan JWT.
     * Maksimal 5 percobaan per menit.
     */
    public function login(LoginRequest $request)
    {
        $token = auth('api')->attempt($request->validated());

        if (! $token) {
            return response()->json([
                'message' => 'Invalid credentials.'
            ], 401);
        }

        return $this->tokenResponse($token);
    }

    /**
     * Profil pengguna yang sedang login
     *
     * Mengembalikan informasi pengguna berdasarkan token aktif.
     */
    public function me(Request $request)
    {
        return new UserResource($request->user());
    }

    /**
     * Perbarui token JWT
     *
     * Menggunakan token lama untuk mendapatkan token baru.
     * Token lama tidak berlaku lagi setelah proses refresh.
     */
    #[Response(
        401,
        'Token tidak valid atau tidak dapat diperbarui',
        type: 'array{message: string}',
    )]
    public function refresh()
    {
        return $this->tokenResponse(auth('api')->refresh());
    }

    /**
     * Logout pengguna
     *
     * Membatalkan token JWT yang sedang digunakan.
     */
    public function logout()
    {
        auth('api')->logout();

        return response()->noContent();
    }

    /**
     * Membuat response token
     *
     * Mengembalikan access token, jenis token,
     * dan waktu kedaluwarsa.
     */
    private function tokenResponse(string $token): JsonResponse
    {
        return response()->json([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => auth('api')->factory()->getTTL() * 60,
        ]);
    }
}