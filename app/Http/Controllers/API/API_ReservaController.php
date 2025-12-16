<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PeticionReserva;

use App\Http\Requests\Reserva\GuardarReservaRequest;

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

}
