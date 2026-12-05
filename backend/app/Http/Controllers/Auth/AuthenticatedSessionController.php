<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'remember' => ['sometimes', 'boolean'],
        ]);

        $isAuthenticated = Auth::guard('web')->attempt(
            [
                'username' => $credentials['username'],
                'password' => $credentials['password'],
            ],
            $credentials['remember'] ?? false,
        );

        if (! $isAuthenticated) {
            throw ValidationException::withMessages([
                'username' => ['Username atau kata sandi tidak sesuai.'],
            ]);
        }

        $request->session()->regenerate();

        return response()->json([
            'message' => 'Berhasil masuk.',
            'user' => $request->user(),
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'Berhasil keluar.',
        ]);
    }
}
