<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use App\Models\Empleado;
use App\Models\Usuario;

class API_UsuarioController extends Controller
{
    public function guardar(Request $request)
    {
        $this->validarRequestGuardar($request);

        DB::beginTransaction();

        try {
            // Crear empleado
            $empleado = Empleado::create([
                'nombre' => $request->nombre,
                'apellido_paterno' => $request->apellido_paterno,
                'apellido_materno' => $request->apellido_materno,
                'fecha_nacimiento' => $request->fecha_nacimiento,
                'fecha_de_ingreso' => now()->toDateString(),
                'telefono' => $request->telefono,
                'url_foto' => $request->url_foto,
            ]);

            //TODO: Guardar la foto en el local storage (si viene)

            // Crear usuario vinculado al empleado
            $usuario = Usuario::create([
                'id_rol' => $request->id_rol,
                'id_empleado' => $empleado->id,
                'correo' => $request->correo,
                'contrasena' => Hash::make($request->contrasena),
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

    public function listar(Request $request)
    {
        $validated = $this->validarRequestListar($request);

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

    public function actualizar(Request $request, $id)
    {
        $usuario = Usuario::with('empleado')->find($id);

        if (!$usuario)
            return response()->json(['mensaje' => 'Usuario no encontrado.'], 404);

        $validated = $this->validarRequestActualizar($request);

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

    private function validarRequestGuardar(Request $request)
    {
        $permitidos = [
            'id_rol', 'correo', 'contrasena', 'esta_activo',
            'nombre', 'apellido_paterno', 'apellido_materno',
            'fecha_nacimiento', 'telefono', 'url_foto'
        ];

        $campos = $request->all();
        $noPermitidos = array_diff(array_keys($campos), $permitidos);

        if (!empty($noPermitidos))
            abort(response()->json([
                'mensaje' => 'Error de validación',
                'error'   => 'Parámetros incorrectos o no permitidos: ' . implode(', ', $noPermitidos)
            ], 422));

        return $request->validate([
            'id_rol' => 'required|exists:roles,id',
            'correo' => 'required|email|unique:usuarios,correo',
            'contrasena' => 'required|string',
            'esta_activo' => 'sometimes|boolean',

            'nombre' => 'required|string|max:100',
            'apellido_paterno' => 'required|string|max:50',
            'apellido_materno' => 'required|string|max:50',
            'fecha_nacimiento' => 'required|date',

            'telefono' => 'required|string|size:10',
            'url_foto' => 'nullable|string',
        ], [
            'id_rol.required' => 'El rol es obligatorio.',
            'id_rol.exists' => 'El rol seleccionado no existe.',

            'correo.required' => 'El correo es obligatorio.',
            'correo.email' => 'El correo no es válido.',
            'correo.unique' => 'El correo ya está registrado.',

            'contrasena.required' => 'La contraseña es obligatoria.',
            'contrasena.string' => 'La contraseña debe ser texto.',

            'esta_activo.boolean' => 'El estado debe ser verdadero o falso.',

            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser texto.',
            'nombre.max' => 'El nombre no debe superar 100 caracteres.',

            'apellido_paterno.required' => 'El apellido paterno es obligatorio.',
            'apellido_paterno.string' => 'El apellido paterno debe ser texto.',
            'apellido_paterno.max' => 'El apellido paterno no debe superar 50 caracteres.',

            'apellido_materno.required' => 'El apellido materno es obligatorio.',
            'apellido_materno.string' => 'El apellido materno debe ser texto.',
            'apellido_materno.max' => 'El apellido materno no debe superar 50 caracteres.',

            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nacimiento.date' => 'Debe ser una fecha válida.',

            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.string' => 'El teléfono debe ser texto.',
            'telefono.size' => 'El teléfono debe tener exactamente 10 dígitos.',

            'url_foto.string' => 'La URL debe ser texto.'
        ]);
    }

    private function validarRequestActualizar(Request $request)
    {
        $permitidos = [
            'id_rol','esta_activo','contrasena',
            'nombre','apellido_paterno','apellido_materno',
            'fecha_nacimiento', 'telefono', 'url_foto'
        ];

        // Obtener campos enviados
        $campos = $request->all();
        $noPermitidos = array_diff(array_keys($campos), $permitidos);

        if (!empty($noPermitidos))
            abort(response()->json([
                'mensaje' => 'Error de validación',
                'error'   => 'Parámetros incorrectos o no permitidos: ' . implode(', ', $noPermitidos)
            ], 422));

        return $request->validate([
            'id_rol' => 'sometimes|exists:roles,id',
            'contrasena' => 'sometimes|string',
            'esta_activo' => 'sometimes|boolean',

            'nombre' => 'sometimes|string|max:100',
            'apellido_paterno' => 'sometimes|string|max:50',
            'apellido_materno' => 'sometimes|string|max:50',
            'fecha_nacimiento' => 'sometimes|date',
            'telefono' => 'sometimes|string|size:10',
            'url_foto' => 'sometimes|string|nullable',
        ], [
            'id_rol.exists' => 'El rol proporcionado no existe.',
            'contrasena.string' => 'La contraseña debe ser un texto.',
            'esta_activo.boolean' => 'El estado debe ser verdadero o falso.',

            'nombre.string' => 'El nombre debe ser una cadena.',
            'nombre.max' => 'El nombre no debe superar 100 caracteres.',

            'apellido_paterno.string' => 'El apellido paterno debe ser texto.',
            'apellido_paterno.max' => 'El apellido paterno no debe superar 50 caracteres.',

            'apellido_materno.string' => 'El apellido materno debe ser texto.',
            'apellido_materno.max' => 'El apellido materno no debe superar 50 caracteres.',

            'fecha_nacimiento.date' => 'La fecha debe ser válida.',
            'telefono.string' => 'El teléfono debe ser texto.',
            'url_foto.string' => 'La URL debe ser texto.',
        ]);
    }
    
    private function validarRequestListar(Request $request)
    {
        /* NOTAS
            Parámetros disponibles:

            Filtros:
            - correo: string, exacto
            - id_rol: entero
            - id_empleado: entero
            - esta_activo: 0|1
            - nombre: string búsqueda parcial
            - apellido_paterno: string búsqueda parcial
            - apellido_materno: string búsqueda parcial
            - id_materia: entero (usuarios que tengan asignada cierta materia)

            Ordenamiento:
            - order_by:
                correo, id_rol, id_empleado, esta_activo,
                nombre, apellido_paterno, apellido_materno
            - order: asc|desc
        */

        //Verificar parámetros no permitidos
        $permitidos = [
            'correo', 'id_rol', 'id_empleado', 'esta_activo',
            'nombre', 'apellido_paterno', 'apellido_materno',
            'id_materia', 'order_by', 'order'
        ];
        
        $recibidos = array_keys($request->all());
        $noPermitidos = array_diff($recibidos, $permitidos);
        
        if (!empty($noPermitidos))
            abort(response()->json([
                'mensaje' => 'Error de validación',
                'error'   => 'Parámetros incorrectos o no permitidos: ' . implode(', ', $noPermitidos)
            ], 422));

        return $request->validate([
            'correo' => 'nullable|string|email',
            'id_rol' => 'nullable|integer|exists:roles,id',
            'id_empleado' => 'nullable|integer|exists:empleados,id',
            'esta_activo' => 'nullable|boolean',

            'nombre' => 'nullable|string|max:100',
            'apellido_paterno' => 'nullable|string|max:50',
            'apellido_materno' => 'nullable|string|max:50',

            'id_materia' => 'nullable|integer|exists:materias,id',

            'order_by' => 'nullable|in:correo,id_rol,id_empleado,esta_activo,nombre,apellido_paterno,apellido_materno',
            'order' => 'nullable|in:asc,desc',

        ], [
            'correo.string' => 'El correo debe ser una cadena de texto.',
            'correo.email' => 'El correo debe tener un formato válido.',

            'id_rol.integer' => 'El ID del rol debe ser un número entero.',
            'id_rol.exists' => 'El rol seleccionado no existe en el sistema.',

            'id_empleado.integer' => 'El ID del empleado debe ser un número entero.',
            'id_empleado.exists' => 'El empleado seleccionado no existe en el sistema.',

            'esta_activo.boolean' => 'El estado debe ser verdadero (1) o falso (0).',

            'nombre.string' => 'El nombre del empleado debe ser texto.',
            'nombre.max' => 'El nombre del empleado no debe superar los 100 caracteres.',

            'apellido_paterno.string' => 'El apellido paterno debe ser texto.',
            'apellido_paterno.max' => 'El apellido paterno no debe superar los 50 caracteres.',

            'apellido_materno.string' => 'El apellido materno debe ser texto.',
            'apellido_materno.max' => 'El apellido materno no debe superar los 50 caracteres.',

            'id_materia.integer' => 'El ID de la materia debe ser un número entero.',
            'id_materia.exists' => 'La materia seleccionada no existe en el sistema.',

            'order_by.in' => 'El valor de order_by no es válido. Los campos permitidos son: correo, id_rol, id_empleado, esta_activo, nombre, apellido_paterno, apellido_materno.',
            'order.in' => 'El orden solo puede ser ascendente (asc) o descendente (desc).',
        ]);
    }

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
