<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use App\Models\Empleado;
use App\Models\Usuario;

use App\Http\Requests\Usuario\GuardarUsuarioRequest;
use App\Http\Requests\Usuario\ActualizarUsuarioRequest;
use App\Http\Requests\Usuario\ListarUsuarioRequest;
use App\Http\Requests\Usuario\CambiarContrasenaRequest;

class API_UsuarioController extends Controller
{
    public function cambiarContrasena(CambiarContrasenaRequest $request, $id)
    {
        $validated = $request->validated();

        $usuario = Usuario::findOrFail($id);
        $usuario->contrasena = Hash::make($validated['nueva_contrasena']);
        $usuario->save();

        return response()->json([
            'mensaje' => 'Contraseña actualizada correctamente.',
        ], 200);
    }

    public function guardar(GuardarUsuarioRequest $request)
    {
        $validated = $request->validated();

        DB::beginTransaction();

        try {
            // Crear empleado
            $empleado = Empleado::create([
                'nombre' => $validated['nombre'],
                'apellido_paterno' => $validated['apellido_paterno'],
                'apellido_materno' => $validated['apellido_materno'],
                'fecha_nacimiento' => $validated['fecha_nacimiento'],
                'fecha_de_ingreso' => now()->toDateString(),
                'telefono' => $validated['telefono'],
                'url_foto' => $validated['url_foto'] ?? null,
            ]);

            //TODO: Guardar la foto en el local storage (si viene)

            // Crear usuario vinculado al empleado
            $usuario = Usuario::create([
                'id_rol' => $validated['id_rol'],
                'id_empleado' => $empleado->id,
                'correo' => $validated['correo'],
                'contrasena' => Hash::make($validated['contrasena']),
            ]);

            DB::commit();

            return response()->json([
                'mensaje' => 'Usuario y empleado creados correctamente',
                'usuario' => $usuario->fresh(['empleado', 'rol']),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'mensaje' => 'Error al guardar los datos',
                'error' => $e->getMessage(),
            ], 500);
        }

    }

    public function ver($id)
    {
        $usuario = Usuario::with('empleado', 'rol')->find($id);

        if (!$usuario) {
            return response()->json([
                'mensaje' => 'Usuario no encontrado'
            ], 404);
        }

        return response()->json([
            'usuario' => $usuario
        ], 200);
    }

    public function listar(ListarUsuarioRequest $request)
    {
        $validated = $request->validated();

        $query = Usuario::query()->with(['empleado','rol']);

        $this->aplicarFiltrosListar($query, $validated);
        $this->aplicarOrdenamientoListar($query, $validated);

        $usuarios = $query->get();

        return response()->json([
            'mensaje' => 'Consulta de usuarios realizada correctamente',
            'total' => $usuarios->count(),
            'usuarios' => $usuarios
        ], 200);
    }

public function listarMaestros()
{
    $maestros = DB::table('usuarios')
        ->join('empleados', 'usuarios.id_empleado', '=', 'empleados.id')
        ->select([
            'usuarios.id',
            DB::raw("TRIM(
                COALESCE(empleados.nombre, '') || ' ' || 
                COALESCE(empleados.apellido_paterno, '') || ' ' ||
                COALESCE(empleados.apellido_materno, '')
            ) as nombre"),
            'usuarios.correo as email',
            'empleados.fecha_de_ingreso as fechaRegistro',
            DB::raw("NULL as ultimoAcceso"),  // Pendiente para implementar después
            DB::raw("CASE 
                WHEN usuarios.esta_activo THEN 'activo' 
                ELSE 'inactivo' 
            END as estado")
        ])
        ->orderBy('empleados.apellido_paterno')
        ->get();

    return response()->json([
        'mensaje' => 'Maestros encontrados',
        'total' => $maestros->count(),
        'maestros' => $maestros
    ], 200);
}





    public function actualizar(ActualizarUsuarioRequest $request, $id)
    {
        $usuario = Usuario::with(relations: 'empleado')->find($id);

        if (!$usuario)
            return response()->json(['mensaje' => 'Usuario no encontrado.'], 404);

        $validated = $request->validated();

        // Datos para la tabla usuarios
        $datosUsuario = array_intersect_key($validated, array_flip([
            'id_rol',
            'contrasena',
            'esta_activo',
        ]));

        if (isset($datosUsuario['contrasena']))
            $datosUsuario['contrasena'] = Hash::make($datosUsuario['contrasena']);

        // Datos para la tabla empleados
        $datosEmpleado = array_intersect_key($validated, array_flip([
            'nombre',
            'apellido_paterno',
            'apellido_materno',
            'fecha_nacimiento',
            'telefono',
            'url_foto',
        ]));

        // Si viene esta_activo, actualizar en tabla empleado y usuario
        if (isset($datosUsuario['esta_activo'])) 
            $datosEmpleado['esta_activo'] = $datosUsuario['esta_activo'];

        if (empty($datosUsuario) && empty($datosEmpleado))
            return response()->json([
                'mensaje' => 'No se envió ningún dato válido para actualizar.'
            ], 422);

        DB::beginTransaction();
        try {

            //Actualizamos al empleado y al usuario
            if (!empty($datosEmpleado))
                $usuario->empleado->update($datosEmpleado);

            if (!empty($datosUsuario))
                $usuario->update($datosUsuario);

            //TODO: Faltaria actualizar fotografia en el local storage

            DB::commit();

            return response()->json([
                'mensaje' => 'Usuario actualizado correctamente.',
                'usuario' => $usuario->fresh(['empleado', 'rol']),
            ], 200);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'mensaje' => 'Error al actualizar.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function eliminar($id)
    {
        $usuario = Usuario::find($id);

        if (!$usuario)
            return response()->json([
                'mensaje' => 'Usuario no encontrado.',
            ], 404);

        if (!$usuario->esta_activo)
            return response()->json([
                'mensaje' => 'El usuario ya está inactivo.',
            ], 409);

        // Desactivar usuario
        $usuario->esta_activo = false;
        $usuario->save();

        // Desactivar empleado relacionado
        $empleado = $usuario->empleado;
        if ($empleado && $empleado->esta_activo) {
            $empleado->esta_activo = false;
            $empleado->save();
        }

        return response()->json([
            'mensaje' => 'Usuario y empleado desactivados correctamente.',
            'usuario' => $usuario->fresh(['empleado', 'rol']),
        ], 200);
    }

    /*
        METODOS AUXILIARES
    */
    private function aplicarFiltrosListar($query, array $validated)
    {
        if (!empty($validated['correo']))
            $query->where('usuarios.correo', $validated['correo']);

        if (!empty($validated['id_rol']))
            $query->where('usuarios.id_rol', $validated['id_rol']);

        if (!empty($validated['id_empleado']))
            $query->where('usuarios.id_empleado', $validated['id_empleado']);

        if (isset($validated['esta_activo']))
            $query->where('usuarios.esta_activo', $validated['esta_activo']);

        if (!empty($validated['nombre']))
            $query->whereHas('empleado', function ($q) use ($validated) {
                $q->where('empleados.nombre', 'like', '%' . $validated['nombre'] . '%');
            });

        if (!empty($validated['apellido_paterno']))
            $query->whereHas('empleado', function ($q) use ($validated) {
                $q->where('empleados.apellido_paterno', 'like', '%' . $validated['apellido_paterno'] . '%');
            });

        if (!empty($validated['apellido_materno']))
            $query->whereHas('empleado', function ($q) use ($validated) {
                $q->where('empleados.apellido_materno', 'like', '%' . $validated['apellido_materno'] . '%');
            });

        if (!empty($validated['id_materia']))
            $query->whereHas('materias', function ($q) use ($validated) {
                $q->where('materias.id', $validated['id_materia']);
            });
    }

    private function aplicarOrdenamientoListar($query, array $validated)
    {
        $orderBy = $validated['order_by'] ?? 'correo';
        $order = $validated['order'] ?? 'asc';

        // Campos permitidos: correo, id_rol, id_empleado, esta_activo ,nombre, apellido_paterno, apellido_materno
        if (in_array($orderBy, ['correo', 'id_rol', 'id_empleado', 'esta_activo'])) {
            $query->orderBy($orderBy, $order);
        } else {
            // Orden por datos del empleado (JOIN)
            $query->join('empleados', 'empleados.id', '=', 'usuarios.id_empleado')
                ->orderBy("empleados.$orderBy", $order)
                ->select('usuarios.*'); // evitar conflicto de columnas
        }
    }

}
