<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Materia;

use App\Http\Requests\Materia\GuardarMateriaRequest;
use App\Http\Requests\Materia\ActualizarMateriaRequest;
use App\Http\Requests\Materia\ListarMateriaRequest;


class API_MateriaController extends Controller
{
    public function guardar(GuardarMateriaRequest $request)
    {
        $validated = $request->validated();
        $materia = Materia::create($validated);

        return response()->json([
            'mensaje' => 'Materia creada correctamente',
            'materia' => $materia->fresh(),
        ], 201);
    }

    public function listar(ListarMateriaRequest $request)
    {
        $validated = $request->validated();

        $query = Materia::query();

        $this->aplicarFiltrosListar($query, $validated);
        $this->aplicarOrdenamientoListar($query, $validated);

        $materias = $query->get();

        return response()->json([
            'mensaje' => 'Consulta de materias realizada correctamente',
            'total' => $materias->count(),
            'materias' => $materias->fresh(),
        ], 200);
    }

    public function ver($id)
    {
        $materia = Materia::find($id);

        if (!$materia) 
            return response()->json([
                'mensaje' => 'Materia no encontrada'
            ], 404);

        return response()->json([
            'mensaje' => 'Materia obtenida correctamente',
            'materia' => $materia->fresh(),
        ], 200);
    }

    public function actualizar(ActualizarMateriaRequest $request, $id)
    {
        $materia = Materia::find($id);

        if (!$materia)
            return response()->json([
                'mensaje' => 'Materia no encontrada.'
            ], 404);

        $validated = $request->validated();

        $materia->update($validated);

        return response()->json([
            'mensaje' => 'Materia actualizada correctamente.',
            'materia' => $materia->fresh(),
        ], 200);
    }

    public function eliminar($id)
    {
        $materia = Materia::find($id);

        if (!$materia)
            return response()->json([
                'mensaje' => 'Materia no encontrada.',
            ], 404);

        if (!$materia->esta_activo)
            return response()->json([
                'mensaje' => 'La materia ya está inactiva.',
            ], 409);
        
        // Desactivar materia
        $materia->esta_activo = false;
        $materia->save();

        return response()->json([
            'mensaje' => 'Materia desactivada correctamente.',
            'materia' => $materia->fresh(),
        ], 200);
    }

    /*
        METODOS AUXILIARES
    */
    private function aplicarFiltrosListar($query, array $validated)
    {
        if (!empty($validated['nombre']))
            $query->where('nombre', 'like', '%' . $validated['nombre'] . '%');

        if (isset($validated['esta_activo']))
            $query->where('esta_activo', $validated['esta_activo']);
    }

    private function aplicarOrdenamientoListar($query, array $validated)
    {
        $orderBy = $validated['order_by'] ?? 'nombre';
        $order = $validated['order'] ?? 'asc';

        $query->orderBy($orderBy, $order);
    }
    
}
