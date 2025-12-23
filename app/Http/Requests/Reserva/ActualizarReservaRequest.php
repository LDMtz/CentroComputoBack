<?php

namespace App\Http\Requests\Reserva;

use Illuminate\Foundation\Http\FormRequest;

class ActualizarReservaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        $permitidos = [
            'usuario_id',
            'materia_id',
            'aula_id',
            'tipo_reserva_id',
            'horario_id',
            'grupo_id',
            'estatus_peticiones_reserva_id',
            'fecha_dia_reservada',
            'esta_activo',
        ];

        $campos = array_keys($this->all());
        $noPermitidos = array_diff($campos, $permitidos);

        if (!empty($noPermitidos)) {
            abort(response()->json([
                'mensaje' => 'Error de validación',
                'error' => 'Parámetros no permitidos: ' . implode(', ', $noPermitidos),
            ], 422));
        }

        if (!$this->hasAny($permitidos)) {
            abort(response()->json([
                'mensaje' => 'Debe proporcionar al menos un campo para actualizar.',
            ], 422));
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'usuario_id' => 'sometimes|integer|exists:usuarios,id',
            'materia_id' => 'sometimes|integer|exists:materias,id',
            'aula_id' => 'sometimes|integer|exists:aulas,id',
            'tipo_reserva_id' => 'sometimes|integer|exists:tipo_reserva,id',
            'horario_id' => 'sometimes|integer|exists:horarios,id',
            'grupo_id' => 'sometimes|integer|exists:grupos,id',
            'estatus_peticiones_reserva_id' => 'sometimes|integer|exists:estatus_peticiones_reserva,id',

            'fecha_peticion' => 'sometimes|date_format:Y-m-d',
            'fecha_dia_reservada' => 'sometimes|date_format:Y-m-d',

            'esta_activo' => 'sometimes|boolean',
        ];  
    }

    public function messages(): array
    {
        return [
            'usuario_id.integer' => 'El usuario debe ser un identificador numérico.',
            'usuario_id.exists' => 'El usuario seleccionado no existe.',

            'materia_id.integer' => 'La materia debe ser un identificador numérico.',
            'materia_id.exists' => 'La materia seleccionada no existe.',

            'aula_id.integer' => 'El aula debe ser un identificador numérico.',
            'aula_id.exists' => 'El aula seleccionada no existe.',

            'tipo_reserva_id.integer' => 'El tipo de reserva debe ser un identificador numérico.',
            'tipo_reserva_id.exists' => 'El tipo de reserva seleccionado no existe.',

            'horario_id.integer' => 'El horario debe ser un identificador numérico.',
            'horario_id.exists' => 'El horario seleccionado no existe.',

            'grupo_id.integer' => 'El grupo debe ser un identificador numérico.',
            'grupo_id.exists' => 'El grupo seleccionado no existe.',

            'estatus_peticiones_reserva_id.integer' => 'El estatus debe ser un identificador numérico.',
            'estatus_peticiones_reserva_id.exists' => 'El estatus seleccionado no existe.',

            'fecha_peticion.date_format' => 'La fecha de petición debe tener el formato YYYY-MM-DD.',

            'fecha_dia_reservada.date_format' => 'La fecha reservada debe tener el formato YYYY-MM-DD.',

            'esta_activo.boolean' => 'El campo esta_activo debe ser verdadero o falso.',
        ];
    }
}
