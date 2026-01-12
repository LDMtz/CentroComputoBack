<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PeticionReserva;
use App\Models\Aula;
use App\Models\Horario;
use App\Models\Usuario;

class API_OcupacionController extends Controller
{
    public function obtenerOcupacion(Request $request)
    {
        $usuarioId = $request->input('usuario_id');
        $fechaOcupacion = $request->input('fecha_ocupacion');
        
        if (!$usuarioId || !$fechaOcupacion) {
            return response()->json(['error' => 'Faltan usuario_id o fecha_ocupacion'], 400);
        }

        $aulas = Aula::all();
        $horarios = Horario::all();

        $todasReservas = PeticionReserva::with(['usuario.empleado', 'aula', 'horario'])
            ->where('esta_activo', true)
            ->where('estatus_peticiones_reserva_id', '!=', 3)
            ->whereDate('fecha_dia_reservada', $fechaOcupacion)
            ->get();

        $ocupacion = [];

        foreach ($aulas as $aula) {
            foreach ($horarios as $horario) {
                $reserva = $todasReservas->first(function ($reserva) use ($aula, $horario) {
                    return $reserva->aula_id == $aula->id && $reserva->horario_id == $horario->id;
                });

                if ($reserva) {
                    $estatusId = $reserva->estatus_peticiones_reserva_id;
                    $esPropia = $reserva->usuario_id == $usuarioId;
                    
                    $estadoBackend = match($estatusId) {
                        1 => 'Solicitada',
                        2 => 'Reservado',
                        3 => 'Ocupado',
                        default => 'Ocupado'
                    };

                    $estadoFrontend = match(true) {
                        $esPropia && $estadoBackend === 'Solicitada' => 'Solicitada',
                        $esPropia && $estadoBackend === 'Reservado' => 'Tu Reservación',
                        $estadoBackend === 'Reservado' => 'Reservado',
                        $estadoBackend === 'Ocupado' => 'Ocupado',
                        default => 'Disponible'
                    };

                    $nombreEmpleado = $reserva->usuario->empleado 
                        ? trim($reserva->usuario->empleado->nombre . ' ' . $reserva->usuario->empleado->apellido_paterno)
                        : 'Usuario';

                    $texto = $esPropia 
                        ? ($estadoBackend === 'Solicitada' ? 'Tu solicitud pendiente' : 'Tu Reservación')
                        : "Prof. {$nombreEmpleado}";

                    // ✅ ID SOLO para Solicitada (estatus 1) o Reservado (estatus 2)
                    $reservaId = in_array($estatusId, [1, 2]) ? $reserva->id : null;

                    $ocupacion[] = [
                        'reserva_id' => $reservaId,  // ✅ NUEVO: ID reserva (null si Ocupado)
                        'aula' => $aula->id,
                        'usuario_id' => $reserva->usuario_id,
                        'empleado_id' => $reserva->usuario->id_empleado ?? null,
                        'horario_id' => $reserva->horario->id,
                        'estado' => $estadoFrontend,
                        'estado_backend' => $estadoBackend,
                        'texto' => $texto,
                        'estatus_id' => $estatusId,
                    ];
                } else {
                    $ocupacion[] = [
                        'reserva_id' => null,  
                        'aula' => $aula->id,
                        'usuario_id' => null,
                        'horario_id' => $horario->id,
                        'estado' => 'Disponible',
                        'texto' => 'Disponible',
                        'estatus_id' => null,
                    ];
                }
            }
        }

        return response()->json($ocupacion);
    }
}
