<?php

namespace App\Http\Requests\Horario;

use Illuminate\Foundation\Http\FormRequest;

class ListarHorarioRequest extends FormRequest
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
        /* NOTAS
            Parámetros disponibles para filtrar
                - hora_inicio : Formato HH:MM (24 horas)
                - hora_fin    : Formato HH:MM (24 horas)
                - esta_activo : 1=Activo, 0=Inactivo
                - order_by : id, hora_inicio, hora_fin, esta_activo
                - order    : asc (por defecto), desc

            Todos los filtros son opcionales
            Los filtros se pueden combinar entre sí
        */

        $permitidos = ['hora_inicio','hora_fin','esta_activo', 'order_by','order'];

        $campos = $this->all();
        $noPermitidos = array_diff(array_keys($campos), $permitidos);

        if (!empty($noPermitidos))
            abort(response()->json([
                'mensaje' => 'Error de validación',
                'error'   => 'Parámetros incorrectos o no permitidos: ' . implode(', ', $noPermitidos)
            ], 422));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'hora_inicio' => 'nullable|date_format:H:i',
            'hora_fin'    => 'nullable|date_format:H:i',
            'esta_activo' => 'nullable|boolean',
            'order_by'    => 'nullable|in:id,hora_inicio,hora_fin,esta_activo',
            'order'       => 'nullable|in:asc,desc',
        ];
    }

    public function messages(): array
    {
        return [
            'hora_inicio.date_format' => 'La hora de inicio debe tener el formato HH:MM (24 horas).',
            'hora_fin.date_format'    => 'La hora de fin debe tener el formato HH:MM (24 horas).',
            'esta_activo.boolean'     => 'El estado activo debe ser verdadero o falso.',
            'order_by.in'             => 'Solo se permiten los campos: id, hora_inicio, hora_fin, esta_activo.',
            'order.in'                => 'El orden debe ser asc o desc.',
        ];
    }
}
