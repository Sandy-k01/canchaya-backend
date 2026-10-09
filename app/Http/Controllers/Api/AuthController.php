<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // HU-001: registrar cliente
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'telefono' => $data['telefono'] ?? null,
            'rol' => 'cliente',
            'password' => $data['password'], // se guarda con hash (cast 'hashed')
        ]);

        return response()->json([
            'token' => $user->createToken('canchaya')->plainTextToken,
            'user' => $this->datosUsuario($user),
        ], 201);
    }

    // HU-002: iniciar sesión
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Credenciales incorrectas.'], 422);
        }

        return response()->json([
            'token' => $user->createToken('canchaya')->plainTextToken,
            'user' => $this->datosUsuario($user),
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json($this->datosUsuario($request->user()));
    }

    // Cerrar sesión: elimina el token actual
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Sesión cerrada.']);
    }

    private function datosUsuario(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'rol' => $user->rol,
        ];
    }
}
