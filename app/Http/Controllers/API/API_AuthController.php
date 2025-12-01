<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;
use App\Models\Materia;
use App\Models\UsuarioMateria;


class API_AuthController extends Controller
{
    public function iniciar(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'contrasena' => 'required',
        ]);

        $usuario = Usuario::where('correo', $request->correo)->first();

        if (!$usuario || !Hash::check($request->contrasena, $usuario->contrasena)) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Credenciales incorrectas.',
            ], 401);
        }

        if (!$usuario->esta_activo) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'El usuario está inactivo.',
            ], 403);
        }

        $materias_maestro = UsuarioMateria::where('usuario_id', $usuario->id)
                            ->where('esta_activo', true)
                            ->with('materia')
                            ->get()
                            ->map(function($um) {
                                return $um->materia;
                            });


        

        // Generar token con Sanctum
        $token = $usuario->createToken('auth_token')->plainTextToken;

        return response()->json([
            'ok' => true,
            'token' => $token,
            'usuario' => [
                'id' => $usuario->id,
                'correo' => $usuario->correo,
                'rol' => $usuario->rol->nombre ?? null,
                'empleado' => $usuario->empleado,
                'materias_maestro' => $materias_maestro,            ],
        ],200);
    }

    public function cerrar(Request $request)
    {   
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'ok' => true,
            'mensaje' => 'Sesión cerrada correctamente.'
        ],200);
    }
}
