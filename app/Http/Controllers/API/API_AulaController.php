<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Aula;

use App\Http\Requests\Aula\GuardarAulaRequest;
use App\Http\Requests\Aula\ActualizarAulaRequest;
use App\Http\Requests\Aula\ListarAulaRequest;

class API_AulaController extends Controller
{       
    public function guardar(GuardarAulaRequest $request)
    {
        $validated = $request->validated();

        $aula = Aula::create($validated);

        return response()->json([
            'mensaje' => 'Aula creada correctamente',
            'aula' => $aula->fresh(),
        ], 201);
    }

    public function listar(ListarAulaRequest $request)
    {
        $validated = $request->validated();

        $query = Aula::query();

        $this->aplicarFiltrosListar($query, $validated);
        $this->aplicarOrdenamientoListar($query, $validated);

        $aulas = $query->get();

        return response()->json([
            'mensaje'  => 'Consulta de aulas realizada correctamente',
            'total'    => $aulas->count(),
            'aulas' => $aulas->fresh(),
        ], 200);
    }

    public function ver($id)
    {
        $aula = Aula::find($id);

        if (!$aula)
            return response()->json([
                'mensaje' => 'Aula no encontrada'
            ], 404);

        return response()->json([
            'mensaje' => 'Aula obtenida correctamente',
            'aula' => $aula->fresh(),
        ], 200);
    }

    public function actualizar(ActualizarAulaRequest $request, $id)
    {
        $aula = Aula::find($id);

        if (!$aula)
            return response()->json([
                'mensaje' => 'Aula no encontrada'
            ], 404);

        $validated = $request->validated();

        $aula->update($validated);

        return response()->json([
            'mensaje' => 'Aula actualizada correctamente',
            'aula' => $aula->fresh(),
        ], 200);
    }

    public function eliminar($id)
    {
        $aula = Aula::find($id);

        if (!$aula)
            return response()->json([
                'mensaje' => 'Aula no encontrada.',
            ], 404);

        if (!$aula->esta_activo)
            return response()->json([
                'mensaje' => 'El aula ya está inactiva.',
            ], 409);

        $aula->esta_activo = false;
        $aula->save();

        return response()->json([
            'mensaje' => 'Aula desactivada correctamente.',
            'aula' => $aula->fresh(),
        ], 200);
    }

    /*
        METODOS AUXILIARES
    */
    private function aplicarFiltrosListar($query, array $validated)
    {
        if (!empty($validated['nombre'])) 
            $query->where('nombre', 'like', '%' . $validated['nombre'] . '%');

        if (!empty($validated['descripcion'])) 
            $query->where('descripcion', 'like', '%' . $validated['descripcion'] . '%');

        if (!empty($validated['ubicacion'])) 
            $query->where('ubicacion', 'like', '%' . $validated['ubicacion'] . '%');

        if (isset($validated['esta_activo'])) 
            $query->where('esta_activo', $validated['esta_activo']);
    }

    private function aplicarOrdenamientoListar($query, array $validated)
    {
        $orderBy = $validated['order_by'] ?? 'nombre';
        $order   = $validated['order'] ?? 'asc';

        $query->orderBy($orderBy, $order);
    }
}
