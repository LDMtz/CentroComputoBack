<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Grupo;

use App\Http\Requests\Grupo\GuardarGrupoRequest;
use App\Http\Requests\Grupo\ActualizarGrupoRequest;
use App\Http\Requests\Grupo\ListarGrupoRequest;

class API_GrupoController extends Controller
{    
    public function guardar(GuardarGrupoRequest $request)
    {
        $validated = $request->validated();

        $grupo = Grupo::create($validated);

        return response()->json([
            'mensaje' => 'Grupo creado correctamente',
            'grupo' => $grupo->fresh(),
        ], 201);
    }

    public function listar(ListarGrupoRequest $request)
    {
        $validated = $request->validated();

        $query = Grupo::query();

        $this->aplicarFiltrosListar($query, $validated);
        $this->aplicarOrdenamientoListar($query, $validated);

        $grupos = $query->get();

        return response()->json([
            'mensaje'  => 'Consulta de grupos realizada correctamente',
            'total'    => $grupos->count(),
            'grupos' => $grupos->fresh(),
        ], 200);
    }

    public function ver($id)
    {
        $grupo = Grupo::find($id);

        if (!$grupo)
            return response()->json([
                'mensaje' => 'Grupo no encontrado'
            ], 404);

        return response()->json([
            'mensaje' => 'Grupo obtenido correctamente',
            'grupo' => $grupo->fresh(),
        ], 200);
    }

    public function actualizar(ActualizarGrupoRequest $request, $id)
    {
        $grupo = Grupo::find($id);

        if (!$grupo)
            return response()->json([
                'mensaje' => 'Grupo no encontrado'
            ], 404);

        $validated = $request->validated();

        $grupo->update($validated);

        return response()->json([
            'mensaje' => 'Grupo actualizado correctamente',
            'grupo' => $grupo->fresh(),
        ], 200);
    }

    public function eliminar($id)
    {
        $grupo = Grupo::find($id);

        if (!$grupo)
            return response()->json([
                'mensaje' => 'Grupo no encontrado.',
            ], 404);

        if (!$grupo->esta_activo)
            return response()->json([
                'mensaje' => 'El grupo ya está inactivo.',
            ], 409);

        $grupo->esta_activo = false;
        $grupo->save();

        return response()->json([
            'mensaje' => 'Grupo desactivado correctamente.',
            'grupo' => $grupo->fresh(),
        ], 200);
    }

    /*
        METODOS AUXILIARES
    */
    private function aplicarFiltrosListar($query, array $validated)
    {
        if (!empty($validated['grupo'])) 
            $query->where('grupo', 'like', '%' . $validated['grupo'] . '%');

        // Si agregas campo esta_activo al modelo
        if (isset($validated['esta_activo'])) 
            $query->where('esta_activo', $validated['esta_activo']);
    }

    private function aplicarOrdenamientoListar($query, array $validated)
    {
        $orderBy = $validated['order_by'] ?? 'grupo';
        $order   = $validated['order'] ?? 'asc';

        $query->orderBy($orderBy, $order);
    }
}
