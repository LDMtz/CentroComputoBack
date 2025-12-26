<?php

namespace App\Http\Requests\Reserva;

use Illuminate\Foundation\Http\FormRequest;

class ListarReservaRequest extends FormRequest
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
        /*
            NOTAS:
            Parámetros disponibles para filtrar:
            - usuario_id
            - materia_id
            - aula_id
            - grupo_id
            - horario_id
            - tipo_reserva_id
            - estatus_peticiones_reserva_id
            - materia (nombre)
            - aula (nombre)
            - grupo (1-1, 2-3, etc.)
            - estatus (Pendiente, Aceptada...)
            - tipo_reserva (Clase, Examen...)
            - fecha_peticion (formato: 2025-12-23)
            - fecha_dia_reservada (formato: 2025-12-23)
            - esta_activo (0 ó 1)
            - order_by (campo)
            - order (asc ó desc)
        */

        $permitidos = [
            'usuario_id',
            'materia_id',
            'aula_id',
            'grupo_id',
            'horario_id',
            'tipo_reserva_id',
            'estatus_peticiones_reserva_id',
            'materia',
            'aula',
            'grupo',
            'estatus',
            'tipo_reserva',
            'fecha_peticion',
            'fecha_dia_reservada',
            'esta_activo',
            'order_by',
            'order'
        ];

        $campos = $this->all();
        $noPermitidos = array_diff(array_keys($campos), $permitidos);

        if (!empty($noPermitidos)) {
            abort(response()->json([
                'mensaje' => 'Error de validación',
                'error'   => 'Parámetros incorrectos o no permitidos: ' . implode(', ', $noPermitidos)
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
            'usuario_id' => 'nullable|integer|exists:usuarios,id',
            'materia_id' => 'nullable|integer|exists:materias,id',
            'aula_id' => 'nullable|integer|exists:aulas,id',
            'grupo_id' => 'nullable|integer|exists:grupos,id',
            'horario_id' => 'nullable|integer|exists:horarios,id',
            'tipo_reserva_id' => 'nullable|integer|exists:tipo_reserva,id',
            'estatus_peticiones_reserva_id' => 'nullable|integer|exists:estatus_peticiones_reserva,id',

            'materia' => 'nullable|string|max:100|filled',
            'aula' => 'nullable|string|max:100|filled',
            'grupo' => 'nullable|string|max:3|filled',
            'estatus' => 'nullable|string|max:100|filled',
            'tipo_reserva' => 'nullable|string|max:100|filled',

            'fecha_peticion' => 'nullable|date|date_format:Y-m-d',
            'fecha_dia_reservada' => 'nullable|date|date_format:Y-m-d',

            'esta_activo' => 'nullable|boolean',

            'order_by' => 'nullable|in:fecha_peticion,fecha_dia_reservada,estatus_peticiones_reserva_id',
            'order' => 'nullable|in:asc,desc'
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

            'grupo_id.integer' => 'El grupo debe ser un identificador numérico.',
            'grupo_id.exists' => 'El grupo seleccionado no existe.',

            'horario_id.integer' => 'El horario debe ser un identificador numérico.',
            'horario_id.exists' => 'El horario seleccionado no existe.',

            'tipo_reserva_id.integer' => 'El tipo de reserva debe ser un identificador numérico.',
            'tipo_reserva_id.exists' => 'El tipo de reserva seleccionado no existe.',

            'estatus_peticiones_reserva_id.integer' => 'El estatus debe ser un identificador numérico.',
            'estatus_peticiones_reserva_id.exists' => 'El estatus seleccionado no existe.',

            'materia.string' => 'El nombre de la materia debe ser texto.',
            'materia.max' => 'El nombre de la materia no debe exceder los 100 caracteres.',
            'materia.filled' => 'El nombre de la materia no puede estar vacío.',

            'aula.string' => 'El nombre del aula debe ser texto.',
            'aula.max' => 'El nombre del aula no debe exceder los 100 caracteres.',
            'aula.filled' => 'El nombre del aula no puede estar vacío.',

            'grupo.string' => 'El grupo debe ser texto.',
            'grupo.max' => 'El grupo no debe exceder 3 caracteres.',
            'grupo.filled' => 'El grupo no puede estar vacío.',

            'estatus.string' => 'El estatus debe ser texto.',
            'estatus.max' => 'El estatus no debe exceder los 100 caracteres.',
            'estatus.filled' => 'El estatus no puede estar vacío.',

            'tipo_reserva.string' => 'El tipo de reserva debe ser texto.',
            'tipo_reserva.max' => 'El tipo de reserva no debe exceder los 100 caracteres.',
            'tipo_reserva.filled' => 'El tipo de reserva no puede estar vacío.',

            'fecha_peticion.date' => 'La fecha de petición debe ser del tipo fecha',
            'fecha_peticion.date_format' =>
                'La fecha de la petición debe tener el formato YYYY-MM-DD (ejemplo: 2025-12-23).',

            'fecha_dia_reservada.date' => 'La fecha de reserva debe ser del tipo fecha',
            'fecha_dia_reservada.date_format' =>
                'La fecha del día reservado debe tener el formato YYYY-MM-DD (ejemplo: 2025-12-23).',

            'esta_activo.boolean' => 'El estado debe ser verdadero o falso.',

            'order_by.in' =>
                'El campo de ordenamiento solo puede ser fecha_peticion, fecha_dia_reservada o estatus_peticiones_reserva_id.',

            'order.in' => 'El orden solo puede ser ascendente (asc) o descendente (desc).',
        ];
    }
}
