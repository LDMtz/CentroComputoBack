<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Horario;

use App\Http\Requests\Horario\GuardarHorarioRequest;
use App\Http\Requests\Horario\ActualizarHorarioRequest;
use App\Http\Requests\Horario\ListarHorarioRequest;

class API_HorarioController extends Controller
{       
    public function guardar(GuardarHorarioRequest $request)
    {
        $validated = $request->validated();

        $horario = Horario::create($validated);

        return response()->json([
            'mensaje' => 'Horario creado correctamente',
            'horario' => $horario->fresh(),
        ], 201);
    }

    public function listar(ListarHorarioRequest $request)
    {
        $validated = $request->validated();

        $query = Horario::query();

        $this->aplicarFiltrosListar($query, $validated);
        $this->aplicarOrdenamientoListar($query, $validated);

        $horarios = $query->get();

        return response()->json([
            'mensaje'  => 'Consulta de horarios realizada correctamente',
            'total'    => $horarios->count(),
            'horarios' => $horarios->fresh(),
        ], 200);
    }

    public function ver($id)
    {
        $horario = Horario::find($id);

        if (!$horario)
            return response()->json([
                'mensaje' => 'Horario no encontrado'
            ], 404);

        return response()->json([
            'mensaje' => 'Horario obtenido correctamente',
            'horario' => $horario->fresh(),
        ], 200);
    }

    public function actualizar(ActualizarHorarioRequest $request, $id)
    {
        $horario = Horario::find($id);

        if (!$horario)
            return response()->json([
                'mensaje' => 'Horario no encontrado'
            ], 404);

        $validated = $request->validated();

        // Guardar cambios
        $horario->update($validated);

        return response()->json([
            'mensaje' => 'Horario actualizado correctamente',
            'horario' => $horario->fresh(),
        ], 200);
    }

    public function eliminar($id)
    {
        $horario = Horario::find($id);

        if (!$horario)
            return response()->json([
                'mensaje' => 'Horario no encontrado.',
            ], 404);

        if (!$horario->esta_activo)
            return response()->json([
                'mensaje' => 'El horario ya está inactivo.',
            ], 409);

        // Desactivar horario
        $horario->esta_activo = false;
        $horario->save();

        return response()->json([
            'mensaje' => 'Horario desactivado correctamente.',
            'horario' => $horario->fresh(),
        ], 200);
    }
    /*
        METODOS AUXILIARES
    */
    private function aplicarFiltrosListar($query, array $validated)
    {
        if (!empty($validated['hora_inicio'])) 
            $query->where('hora_inicio', $validated['hora_inicio']);

        if (!empty($validated['hora_fin'])) 
            $query->where('hora_fin', $validated['hora_fin']);

        if (isset($validated['esta_activo'])) 
            $query->where('esta_activo', $validated['esta_activo']);
    }

    private function aplicarOrdenamientoListar($query, array $validated)
    {
        $orderBy = $validated['order_by'] ?? 'hora_inicio';
        $order   = $validated['order'] ?? 'asc';

        $query->orderBy($orderBy, $order);
    }

}
