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

        $aulas = Aula::all();
        $horarios = Horario::all();
        $reservas = PeticionReserva::with(['usuario.empleado', 'aula', 'horario'])
            ->where('esta_activo', true)
            ->where('estatus_peticiones_reserva_id', 2) // 2 = Aceptada
            ->get();

        $ocupacion = [];

        foreach ($aulas as $aula) {
            foreach ($horarios as $horario) {
                $reserva = $reservas->first(function ($reserva) use ($aula, $horario) {
                    return $reserva->aula_id == $aula->id && $reserva->horario_id == $horario->id;
                });

                if ($reserva) {
                    $estado = ($reserva->usuario_id == $usuarioId) ? 'Reservado' : 'Ocupado';
                    $texto = ($reserva->usuario_id == $usuarioId) ? 'Tu Reservación' : 'Prof. ' . $reserva->usuario->empleado->nombre . ' ' . $reserva->usuario->empleado->apellido_paterno;

                    $ocupacion[] = [
                        'aula' => $aula->id,
                        'usuario_id' => $reserva->usuario_id,
                        'empleado_id' => $reserva->usuario->id_empleado,
                        'horario' => $reserva->horario->id,
                        'estado' => $estado,
                        'texto' => $texto,
                    ];
                } else {
                    $ocupacion[] = [
                        'aula' => $aula->id,
                        'usuario_id' => null,
                        'empleado_id' => null,
                        'horario' => $horario->id,
                        'estado' => 'Disponible',
                        'texto' => 'Disponible',
                    ];
                }
            }
        }

        return response()->json($ocupacion);
    }
}
