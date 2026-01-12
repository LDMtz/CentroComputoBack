<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PeticionReserva;

use App\Http\Requests\Reserva\GuardarReservaRequest;
use App\Http\Requests\Reserva\ListarReservaRequest;
use App\Http\Requests\Reserva\ActualizarReservaRequest;
use Illuminate\Support\Facades\DB;  // ← AGREGAR ESTA LÍNEA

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

public function listarDetallado()
{
    $resultados = DB::select("
        select 
        pr.id reserva_id,
        concat(e.nombre , ' ' , e.apellido_paterno ,' ' , e.apellido_materno) nombre_maestro,
        u.correo,
        concat(tr.nombre, ' de ', m.nombre) tipo_reserva_materia,
        a.nombre,
        pr.fecha_peticion,
        pr.fecha_dia_reservada,
        epr.nombre nombre_estatus_reserva,
        h.hora_inicio horaInicio,
        h.hora_fin horaFin,
        p.nombre prioridad,
        pr.aula_id,
        pr.materia_id,
        pr.tipo_reserva_id,
        pr.horario_id
        from peticiones_reserva pr 
        inner join usuarios u on u.id = pr.usuario_id
        inner join empleados e on e.id = u.id_empleado
        inner join materias m on m.id = pr.materia_id
        inner join aulas a on a.id = pr.aula_id
        inner join tipo_reserva tr on tr.id = pr.tipo_reserva_id
        inner join prioridad p on tr.prioridad_id = p.id
        inner join horarios h on h.id = pr.horario_id
        inner join estatus_peticiones_reserva epr on epr.id = pr.estatus_peticiones_reserva_id
        inner join grupos g on g.id = pr.grupo_id
        WHERE pr.fecha_dia_reservada >= CURRENT_DATE and pr.esta_activo = true
        order by fecha_dia_reservada DESC;
    ");

    return response()->json([
        'mensaje' => 'Reservas futuras obtenidas correctamente',
        'total' => count($resultados),
        'reservas' => $resultados,
    ], 200);
}

public function aceptarReserva(ActualizarReservaRequest $request, $id)
{
    $peticion = PeticionReserva::find($id);

    if (!$peticion) {
        return response()->json([
            'mensaje' => 'Petición de reserva no encontrada.'
        ], 404);
    }

    // ✅ PASO 1: Actualizar la reserva actual (ID específico) a estatus 2
    $peticion->update([
        'estatus_peticiones_reserva_id' => 2
    ]);

    // ✅ PASO 2: Actualizar TODAS las reservas con mismo aula_id, horario_id, fecha_peticion a estatus 3
    $actualizadas = PeticionReserva::where('aula_id', $request->aula_id)
        ->where('horario_id', $request->horario_id)
        ->where('fecha_dia_reservada', $request->fecha_dia_reservada)
        ->where('id', '!=', $id)  // ← ¡ESTA ES LA CLAVE!
        ->update(['estatus_peticiones_reserva_id' => 3]);

    return response()->json([
        'mensaje' => 'Reserva actualizada correctamente',
        'reserva_actual_id' => $id,
        'estatus_reserva_actual' => 2,
        'reservas_actualizadas' => $actualizadas,
        'detalle' => "Reserva ID {$id} → estatus 2, {$actualizadas} reserva(s) → estatus 3"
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
