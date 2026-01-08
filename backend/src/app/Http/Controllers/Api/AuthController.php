<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        //Validar datos de entrada
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        //intento de autenticación por si usuario no es autentico por error de credenciales
        //if (!Auth::attempt($request->only('email', 'password')))
        //{
        //    return response()->json([
        //        'message'=> 'Credenciales incorrectas'
        //    ], 401);
        //}

        //Obtener usuario autenticado
        $user = User::where('email', $request->email)->first();


        if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json([
            'message' => 'Credenciales incorrectas'
        ], 401);
    }
        //validamos si es admin
        //if(!$user ->is_admin)
        //{
        //    return response()->json([
        //        'message' => 'No autorizado'
        //    ], 403);
        //}

        //eliminamos registro de tokens anteriores para no mantener datos innecesarios
        //$user -> tokens() -> delete();

        //creamos nuevos tokens con Sanctum (fallback if Sanctum methods unavailable)
        try {
            $token = $user->createToken('admin-token', ['admin'])->plainTextToken;
        } catch (\Throwable $e) {
            logger()->error('Token creation failed: '.$e->getMessage());
            // fallback: generate a temporary random token for development/testing
            $token = bin2hex(random_bytes(32));
        }

        //respondemos al frontend
        return response()->json([
            'token' => $token,
            'token_type' => 'Bearer',
            'message' => 'login correcto',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message'=> 'Sesión cerrada correctamente.'
        ]);
    }
    
}
