<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

/**
 * AuthController
 * 
 * Controlador para manejar registro, login y logout con tokens (Sanctum).
 * Comentarios explicativos incluidos.
 */
class AuthController extends Controller
{
    /**
     * Registro de usuario.
     * Valida datos y crea usuario. Retorna token de acceso.
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password, // accesor en User encripta automáticamente
        ]);

        // Crear token de acceso personal (Sanctum)
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ], 201);
    }

    /**
     * Login de usuario.
     * Valida credenciales y devuelve token.
     */
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            return response()->json(['message' => 'Credenciales inválidas'], 401);
        }

        $user = Auth::user();

        // Eliminar tokens anteriores si lo deseas y crear nuevo token
        $user->tokens()->delete();

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }

    /**
     * Logout: revocar tokens del usuario actual.
     */
    public function logout(Request $request)
    {
        $user = $request->user();
        // Revocar todos los tokens del usuario
        $user->tokens()->delete();

        return response()->json(['message' => 'Tokens revocados, sesión cerrada.']);
    }
}
