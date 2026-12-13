<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    use ApiResponse;

    public function login(Request $request): JsonResponse
    {
        $request->merge([
            'login' => $request->input('login')
                ?? $request->input('username')
                ?? $request->input('email'),
        ]);

        $validated = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ], [
            'login.required' => 'Username atau email wajib diisi.',
            'login.string' => 'Username atau email harus berupa teks.',
            'login.max' => 'Username atau email maksimal 255 karakter.',
            'password.required' => 'Password wajib diisi.',
            'password.string' => 'Password harus berupa teks.',
            'password.max' => 'Password maksimal 255 karakter.',
            'device_name.string' => 'Nama perangkat harus berupa teks.',
            'device_name.max' => 'Nama perangkat maksimal 100 karakter.',
        ]);

        $login = trim($validated['login']);

        $key = 'api-login:' . hash(
            'sha256',
            Str::lower($login) . '|' . $request->ip()
        );

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return $this->errorResponse(
                "Terlalu banyak percobaan login. Coba kembali dalam {$seconds} detik.",
                429
            )->header('Retry-After', (string) $seconds);
        }

        $column = filter_var($login, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'username';

        $user = User::query()
            ->where($column, $login)
            ->first();

        if (!$user || !Hash::check(
            $validated['password'],
            $user->password
        )) {
            RateLimiter::hit($key, 60);

            return $this->errorResponse(
                'Username, email, atau password salah.',
                401
            );
        }

        RateLimiter::clear($key);

        $token = $user->createToken(
            $validated['device_name'] ?? 'SIMPEL-LU Mobile',
            ['*'],
            now()->addDays(7)
        )->plainTextToken;

        return $this->successResponse([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $this->formatUser($user),
        ], 'Login berhasil.');
    }

    public function me(Request $request): JsonResponse
    {
        return $this->successResponse(
            $this->formatUser($request->user()),
            'Data pengguna berhasil diambil.'
        );
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->currentAccessToken();

        if (!$token instanceof PersonalAccessToken) {
            return $this->errorResponse(
                'Token autentikasi tidak valid.',
                401
            );
        }

        $token->delete();

        return $this->successResponse(
            null,
            'Logout berhasil.'
        );
    }

    private function formatUser(User $user): array
    {
        $user->loadMissing('perangkatDaerah');

        return [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'peran' => $user->peran,
            'perangkat_daerah_id' => $user->perangkat_daerah_id,
            'perangkat_daerah' => $user->perangkatDaerah?->nama,
        ];
    }
}
