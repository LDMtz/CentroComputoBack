<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PeticionReserva;

use App\Http\Requests\Reserva\GuardarReservaRequest;
use App\Http\Requests\Reserva\ListarReservaRequest;
use App\Http\Requests\Reserva\ActualizarReservaRequest;

use App\Http\Resources\ListarReservaResource;

class API_ReservaController extends Controller
{
    public function guardar(GuardarReservaRequest $request)
    {
        $validated = $request->validated();

        //Establecer campos que NO vienen del cliente
        $validated['fecha_peticion'] = now()->format('Y-m-d');
        $validated['estatus_peticiones_reserva_id'] = 1;
        $validated['esta_activo'] = $validated['esta_activo'] ?? true;

        //Crear peticion de reserva
        $peticion = PeticionReserva::create($validated);

        return response()->json([
            'mensaje' => 'Petición de reserva creada correctamente',
            'peticion_reserva' => $peticion->load('usuario','materia','aula','tipoReserva','horario','grupo','estatus'),
        ], 201);
    }

    public function listar(ListarReservaRequest $request)
    {
        $validated = $request->validated();

        $query = PeticionReserva::query()
        ->with([
            'usuario.empleado',
            'usuario.rol',
            'materia',
            'aula',
            'tipoReserva.prioridad',
            'horario',
            'grupo',
            'estatus'
        ]);

        $this->aplicarFiltrosListar($query, $validated);
        $this->aplicarOrdenamientoListar($query, $validated);

        $peticiones = $query->get();

        return response()->json([
            'mensaje' => 'Consulta de peticiones de reservas realizada correctamente',
            'total' => $peticiones->count(),
            'peticiones_reserva' => ListarReservaResource::collection($peticiones),
        ], 200);
    }

    public function ver($id)
    {
        $peticion = PeticionReserva::with([
            'usuario',
            'materia',
            'aula',
            'tipoReserva',
            'horario',
            'grupo',
            'estatus'
        ])->find($id);

        if (!$peticion)
            return response()->json([
                'mensaje' => 'Petición de reserva no encontrada'
            ], 404);

        return response()->json([
            'mensaje' => 'Petición de reserva obtenida correctamente',
            'peticion_reserva' => $peticion,
        ], 200);
    }

    public function actualizar(ActualizarReservaRequest $request, $id)
    {
        $peticion = PeticionReserva::find($id);

        if (!$peticion)
            return response()->json([
                'mensaje' => 'Petición de reserva no encontrada.'
            ], 404);

        $validated = $request->validated();

        $peticion->update($validated);

        return response()->json([
            'mensaje' => 'Petición de reserva actualizada correctamente.',
            'peticion_reserva' => $peticion->fresh()->load('usuario','materia','aula','tipoReserva','horario','grupo','estatus'),
        ], 200);

    }

    public function eliminar($id)
    {
        $peticion = PeticionReserva::find($id);

        if (!$peticion)
            return response()->json([
                'mensaje' => 'Petición de reserva no encontrada.',
            ], 404);

        if (!$peticion->esta_activo)
            return response()->json([
                'mensaje' => 'La petición de reserva ya está inactiva.',
            ], 409);
        
        // Desactivar petición
        $peticion->esta_activo = false;
        $peticion->save();

        return response()->json([
            'mensaje' => 'Petición de reserva desactivada correctamente.',
            'peticion_reserva' => $peticion->fresh()->load('usuario','materia','aula','tipoReserva','horario','grupo','estatus'),
        ], 200);
    }

    /*
        METODOS AUXILIARES
    */
    private function aplicarFiltrosListar($query, array $validated)
    {
        // Filtros por campos 
        if (isset($validated['esta_activo']))
            $query->where('esta_activo', $validated['esta_activo']);

        if (!empty($validated['fecha_peticion']))
            $query->whereDate('fecha_peticion', $validated['fecha_peticion']);

        if (!empty($validated['fecha_dia_reservada']))
            $query->whereDate('fecha_dia_reservada', $validated['fecha_dia_reservada']);

        foreach ([
            'usuario_id',
            'materia_id',
            'aula_id',
            'grupo_id',
            'horario_id',
            'tipo_reserva_id',
            'estatus_peticiones_reserva_id'
        ] as $campo) {
            if (!empty($validated[$campo])) {
                $query->where($campo, $validated[$campo]);
            }
        }

        // Filtros por relaciones con otras tablas
        if (!empty($validated['materia'])) {
            $query->whereHas('materia', function ($q) use ($validated) {
                $q->where('nombre', 'like', '%' . $validated['materia'] . '%');
            });
        }

        if (!empty($validated['aula'])) {
            $query->whereHas('aula', function ($q) use ($validated) {
                $q->where('nombre', 'like', '%' . $validated['aula'] . '%');
            });
        }

        if (!empty($validated['grupo'])) {
            $query->whereHas('grupo', function ($q) use ($validated) {
                $q->where('grupo', $validated['grupo']);
            });
        }

        if (!empty($validated['estatus'])) {
            $query->whereHas('estatus', function ($q) use ($validated) {
                $q->where('nombre', 'like', '%' . $validated['estatus'] . '%');
            });
        }

        if (!empty($validated['tipo_reserva'])) {
            $query->whereHas('tipoReserva', function ($q) use ($validated) {
                $q->where('nombre', 'like', '%' . $validated['tipo_reserva'] . '%');
            });
        }
    }

    private function aplicarOrdenamientoListar($query, array $validated)
    {
        $orderBy = $validated['order_by'] ?? 'fecha_peticion';
        $order   = $validated['order'] ?? 'desc';

        $query->orderBy($orderBy, $order);
    }

}
