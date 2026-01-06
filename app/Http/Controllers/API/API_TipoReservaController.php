<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\TipoReserva;
use Illuminate\Http\Request;


class API_TipoReservaController extends Controller
{
    public function guardar(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'prioridad_id' => 'required|exists:prioridades,id',
            'esta_activo' => 'boolean',
        ]);

        $tipoReserva = TipoReserva::create($validated);

        return response()->json([
            'mensaje' => 'Tipo de reserva creado correctamente',
            'tipo_reserva' => $tipoReserva->fresh(),
        ], 201);
    }

    public function listar(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'nullable|string',
            'descripcion' => 'nullable|string',
            'prioridad_id' => 'nullable|exists:prioridades,id',
            'esta_activo' => 'nullable|boolean',
            'order_by' => 'nullable|in:nombre,descripcion,prioridad_id,created_at',
            'order' => 'nullable|in:asc,desc',
        ]);

        $query = TipoReserva::query();

        $this->aplicarFiltrosListar($query, $validated);
        $this->aplicarOrdenamientoListar($query, $validated);

        $tiposReserva = $query->get();

        return response()->json([
            'mensaje' => 'Consulta de tipos de reserva realizada correctamente',
            'total' => $tiposReserva->count(),
            'tipos_reserva' => $tiposReserva->fresh(),
        ], 200);
    }

    public function ver($id)
    {
        $tipoReserva = TipoReserva::find($id);

        if (!$tipoReserva) {
            return response()->json([
                'mensaje' => 'Tipo de reserva no encontrado',
            ], 404);
        }

        return response()->json([
            'mensaje' => 'Tipo de reserva obtenido correctamente',
            'tipo_reserva' => $tipoReserva->fresh(),
        ], 200);
    }

    public function actualizar(Request $request, $id)
    {
        $tipoReserva = TipoReserva::find($id);

        if (!$tipoReserva) {
            return response()->json([
                'mensaje' => 'Tipo de reserva no encontrado.',
            ], 404);
        }

        $validated = $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'descripcion' => 'nullable|string',
            'prioridad_id' => 'sometimes|required|exists:prioridades,id',
            'esta_activo' => 'boolean',
        ]);

        $tipoReserva->update($validated);

        return response()->json([
            'mensaje' => 'Tipo de reserva actualizada correctamente.',
            'tipo_reserva' => $tipoReserva->fresh(),
        ], 200);
    }

    public function eliminar($id)
    {
        $tipoReserva = TipoReserva::find($id);

        if (!$tipoReserva) {
            return response()->json([
                'mensaje' => 'Tipo de reserva no encontrado.',
            ], 404);
        }

        if (!$tipoReserva->esta_activo) {
            return response()->json([
                'mensaje' => 'El tipo de reserva ya está inactivo.',
            ], 409);
        }

        // Desactivar tipo de reserva
        $tipoReserva->esta_activo = false;
        $tipoReserva->save();

        return response()->json([
            'mensaje' => 'Tipo de reserva desactivada correctamente.',
            'tipo_reserva' => $tipoReserva->fresh(),
        ], 200);
    }

    /*
        METODOS AUXILIARES
    */
    private function aplicarFiltrosListar($query, array $validated)
    {
        if (!empty($validated['nombre'])) {
            $query->where('nombre', 'like', '%' . $validated['nombre'] . '%');
        }

        if (!empty($validated['descripcion'])) {
            $query->where('descripcion', 'like', '%' . $validated['descripcion'] . '%');
        }

        if (isset($validated['prioridad_id'])) {
            $query->where('prioridad_id', $validated['prioridad_id']);
        }

        if (isset($validated['esta_activo'])) {
            $query->where('esta_activo', $validated['esta_activo']);
        }
    }

    private function aplicarOrdenamientoListar($query, array $validated)
    {
        $orderBy = $validated['order_by'] ?? 'nombre';
        $order = $validated['order'] ?? 'asc';

        $query->orderBy($orderBy, $order);
    }
}
