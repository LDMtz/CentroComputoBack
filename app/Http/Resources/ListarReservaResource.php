<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListarReservaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'fecha_peticion' => optional($this->fecha_peticion)->format('Y-m-d'),
            'fecha_dia_reservada' => optional($this->fecha_dia_reservada)->format('Y-m-d'),
            'esta_activo' => $this->esta_activo,

            'usuario' => $this->whenLoaded('usuario', function () {
                return [
                    'id' => $this->usuario->id,
                    'correo' => $this->usuario->correo,

                    'empleado' => $this->usuario->empleado
                        ? [
                            'id' => $this->usuario->empleado->id,
                            'nombre_completo' => trim(
                                $this->usuario->empleado->nombre . ' ' .
                                $this->usuario->empleado->apellido_paterno . ' ' .
                                $this->usuario->empleado->apellido_materno
                            ),
                            'telefono' => $this->usuario->empleado->telefono,
                        ]
                        : null,

                    'rol' => $this->usuario->rol
                        ? [
                            'id' => $this->usuario->rol->id,
                            'nombre' => $this->usuario->rol->nombre,
                        ]
                        : null,
                ];
            }),

            'horario' => $this->whenLoaded('horario', function () {
                return [
                    'id' => $this->horario->id,
                    'hora_inicio' => $this->horario->hora_inicio,
                    'hora_fin' => $this->horario->hora_fin,
                ];
            }),

            'tipo_reserva' => $this->whenLoaded('tipoReserva', function () {
                return [
                    'id' => $this->tipoReserva->id,
                    'nombre' => $this->tipoReserva->nombre,
                    'prioridad' => $this->tipoReserva->prioridad
                        ? [
                            'id' => $this->tipoReserva->prioridad->id,
                            'nombre' => $this->tipoReserva->prioridad->nombre,
                        ]
                        : null,
                ];
            }),

            'aula' => $this->whenLoaded('aula', function () {
                return [
                    'id' => $this->aula->id,
                    'nombre' => $this->aula->nombre,
                ];
            }),

            'grupo' => $this->whenLoaded('grupo', function () {
                return [
                    'id' => $this->grupo->id,
                    'grupo' => $this->grupo->grupo,
                ];
            }),

            'materia' => $this->whenLoaded('materia', function () {
                return [
                    'id' => $this->materia->id,
                    'nombre' => $this->materia->nombre,
                ];
            }),

            'estatus' => $this->whenLoaded('estatus', function () {
                return [
                    'id' => $this->estatus->id,
                    'nombre' => $this->estatus->nombre,
                ];
            }),
        ];
    }
}
