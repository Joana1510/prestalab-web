<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Bitacora;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:60'],
        ]);

        $user = User::where('email', $datos['email'])->first();

        if (! $user || ! Hash::check($datos['password'], $user->password)) {
            Bitacora::registrar('login_api_fallido', 'Intento fallido API: '.$datos['email'], $user?->id);
            return response()->json(['message' => 'Credenciales incorrectas.'], 401);
        }

        if (! $user->activo) {
            return response()->json(['message' => 'Cuenta desactivada.'], 403);
        }

        $token = $user->createToken($datos['device_name'] ?? 'api')->plainTextToken;
        Bitacora::registrar('login_api', 'Token API emitido', $user->id);

        return response()->json([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => ['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'rol' => $user->rol],
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $u = $request->user();
        return response()->json(['id' => $u->id, 'name' => $u->name, 'email' => $u->email, 'rol' => $u->rol]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        Bitacora::registrar('logout_api', 'Token API revocado', $request->user()->id);

        return response()->json(['message' => 'Sesión cerrada, token revocado.']);
    }
}