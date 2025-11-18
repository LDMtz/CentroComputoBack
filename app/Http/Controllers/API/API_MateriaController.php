<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Materia;
use Illuminate\Http\Request;

class API_MateriaController extends Controller
{
    public function guardar(Request $request)
    {
        $validated = $this->validarRequestGuardar($request);
        $materia = Materia::create($validated);

        return response()->json([
            'mensaje' => 'Materia creada correctamente',
            'materia' => $materia
        ], 201);
    }

    public function listar(Request $request)
    {
        $validated = $this->validarRequestListar($request);

        $query = Materia::query();

        if (!empty($validated['nombre'])) {
            $query->where('nombre', $validated['nombre']);
        }

        if (isset($validated['esta_activo'])) {
            $query->where('esta_activo', $validated['esta_activo']);
        }

        $orderBy = $validated['order_by'] ?? 'nombre';
        $order = $validated['order'] ?? 'asc';

        $materias = $query->orderBy($orderBy, $order)->get();

        return response()->json([
            'mensaje' => 'Consulta de materias realizada correctamente',
            'total' => $materias->count(),
            'materias' => $materias,
        ], 200);
    }

    public function ver($id)
    {
        $materia = Materia::find($id);

        if (!$materia) {
            return response()->json([
                'mensaje' => 'Materia no encontrada'
            ], 404);
        }

        return response()->json([
            'mensaje' => 'Materia obtenida correctamente',
            'materia' => $materia,
        ], 200);
    }

    public function actualizar(Request $request, $id)
    {
        $materia = Materia::find($id);

        if (!$materia) {
            return response()->json([
                'mensaje' => 'Materia no encontrada.'
            ], 404);
        }

        $validated = $this->validarRequestActualizar($request, $id);

        $materia->update($validated);

        return response()->json([
            'mensaje' => 'Materia actualizada correctamente.',
            'materia' => $materia,
        ], 200);
    }

    public function eliminar($id)
    {
        $materia = Materia::find($id);

        if (!$materia) {
            return response()->json([
                'mensaje' => 'Materia no encontrada.',
            ], 404);
        }

        if (!$materia->esta_activo) {
            return response()->json([
                'mensaje' => 'La materia ya está inactiva.',
            ], 409);
        }

        // Desactivar materia
        $materia->esta_activo = false;
        $materia->save();

        return response()->json([
            'mensaje' => 'Materia desactivada correctamente.',
            'materia' => $materia->fresh(),
        ], 200);
    }

    protected function validarRequestGuardar(Request $request)
    {   
        $permitidos = ['nombre', 'descripcion', 'esta_activo'];

        $campos = $request->all();
        $noPermitidos = array_diff(array_keys($campos), $permitidos);

        if (!empty($noPermitidos))
            abort(response()->json([
                'mensaje' => 'Error de validación',
                'error'   => 'Parámetros incorrectos o no permitidos: ' . implode(', ', $noPermitidos)
            ], 422));
            
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|unique:materias,nombre',
            'descripcion' => 'nullable|string|max:255',
            'esta_activo' => 'boolean',
        ], [ 
            //Traducciones a español
            'nombre.required' => 'El nombre de la materia es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de texto.',
            'nombre.max' => 'El nombre no puede contener más de 100 caracteres.',
            'nombre.unique' => 'Ya existe una materia registrada con este nombre.',

            'descripcion.string' => 'La descripción debe ser una cadena de texto.',
            'descripcion.max' => 'La descripción no puede contener más de 255 caracteres.',

            'esta_activo.boolean' => 'El estado debe ser verdadero o falso.',
        ]);

        return $validated;
    }

    private function validarRequestListar(Request $request)
    {
        /* NOTAS
            Parámetros disponibles para filtrar:
                - nombre: Texto (máx. 100 caracteres). Coincidencia exacta.
                - esta_activo: 1 = Activo, 0 = Inactivo
                - order_by: nombre, esta_activo
                - order: asc (por defecto), desc

            Todos los filtros son opcionales
            Los filtros se pueden combinar entre sí
        */

        $permitidos = ['nombre','esta_activo','order_by','order'];

        $recibidos = array_keys($request->all());
        $noPermitidos = array_diff($recibidos, $permitidos);

        if (!empty($noPermitidos))
            abort(response()->json([
                'mensaje' => 'Error de validación',
                'error'   => 'Parámetros incorrectos o no permitidos: ' . implode(', ', $noPermitidos)
            ], 422));

        return $request->validate([
            'nombre' => 'nullable|string|max:100|filled',
            'esta_activo' => 'nullable|boolean',
            'order_by' => 'nullable|in:nombre,esta_activo',
            'order' => 'nullable|in:asc,desc'
        ], [
            'nombre.string' => 'El nombre debe ser texto.',
            'nombre.max' => 'El nombre no debe superar los 100 caracteres.',
            'nombre.filled' => 'El nombre no puede estar vacío.',
            'esta_activo.boolean' => 'El estado debe ser verdadero o falso.',
            'order_by.in' => 'Solo se permite ordenar por nombre o esta_activo.',
            'order.in' => 'El orden solo puede ser ascendente o descendente.'
        ]);
    }

    protected function validarRequestActualizar(Request $request, $id)
    {
        $permitidos = ['nombre', 'descripcion', 'esta_activo'];
        $noPermitidos = array_diff(array_keys($request->all()), $permitidos);

        if (!empty($noPermitidos))
            abort(response()->json([
                'mensaje' => 'Error de validación',
                'error'   => 'Parámetros incorrectos o no permitidos: ' . implode(', ', $noPermitidos)
            ], 422));

        if (!$request->hasAny($permitidos))
            abort(response()->json([
                'mensaje' => 'Debe proporcionar al menos un campo para actualizar.'
            ], 422));

        return $request->validate([
            'nombre' => 'sometimes|string|max:100|unique:materias,nombre,' . $id,
            'descripcion' => 'nullable|string|max:255',
            'esta_activo' => 'sometimes|boolean',
        ], [
            'nombre.string' => 'El nombre debe ser una cadena de texto.',
            'nombre.max' => 'El nombre no puede contener más de 100 caracteres.',
            'nombre.unique' => 'Ya existe una materia registrada con este nombre.',

            'descripcion.string' => 'La descripción debe ser una cadena de texto.',
            'descripcion.max' => 'La descripción no puede contener más de 255 caracteres.',

            'esta_activo.boolean' => 'El estado debe ser verdadero o falso.',
        ]);
    }
}
