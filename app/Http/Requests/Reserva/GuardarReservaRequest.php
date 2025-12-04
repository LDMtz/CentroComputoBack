<?php

namespace App\Http\Requests\Reserva;

use Illuminate\Foundation\Http\FormRequest;
use DateTime;
use App\Models\PeticionReserva;

class GuardarReservaRequest extends FormRequest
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
        // campos permitidos que se aceptan desde la request
        $permitidos = [
            'usuario_id',
            'materia_id',
            'aula_id',
            'tipo_reserva_id',
            'horario_id',
            'grupo_id',
            'fecha_dia_reservada',
            'esta_activo', //Opcional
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
            'usuario_id' => 'required|integer|exists:usuarios,id',
            'materia_id' => 'required|integer|exists:materias,id',
            'aula_id' => 'required|integer|exists:aulas,id',
            'tipo_reserva_id' => 'required|integer|exists:tipo_reserva,id',
            'horario_id' => 'required|integer|exists:horarios,id',
            'grupo_id' => 'required|integer|exists:grupos,id',
            'fecha_dia_reservada' => 'required|date|date_format:Y-m-d|after_or_equal:fecha_peticion',
            'esta_activo' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'usuario_id.required' => 'El id del usuario es obligatorio.',
            'usuario_id.integer' => 'El id del usuario debe ser un número entero.',
            'usuario_id.exists' => 'El usuario indicado no existe.',

            'materia_id.required' => 'La materia es obligatoria.',
            'materia_id.integer' => 'La materia debe ser un id válido.',
            'materia_id.exists' => 'La materia indicada no existe.',

            'aula_id.required' => 'El aula es obligatoria.',
            'aula_id.integer' => 'El aula debe ser un id válido.',
            'aula_id.exists' => 'El aula indicada no existe.',

            'tipo_reserva_id.required' => 'El tipo de reserva es obligatorio.',
            'tipo_reserva_id.integer' => 'El tipo de reserva debe ser un id válido.',
            'tipo_reserva_id.exists' => 'El tipo de reserva no existe.',

            'horario_id.required' => 'El horario es obligatorio.',
            'horario_id.integer' => 'El horario debe ser un id válido.',
            'horario_id.exists' => 'El horario no existe.',

            'grupo_id.required' => 'El grupo es obligatorio.',
            'grupo_id.integer' => 'El grupo debe ser un id válido.',
            'grupo_id.exists' => 'El grupo no existe.',

            'fecha_dia_reservada.required' => 'La fecha que se quiere reservar es obligatoria.',
            'fecha_dia_reservada.date' => 'La fecha reservada debe ser una fecha válida.',
            'fecha_dia_reservada.date_format' => 'La fecha reservada debe tener el formato YYYY-MM-DD.',
            'fecha_dia_reservada.after_or_equal' => 'La fecha reservada no puede ser anterior a la fecha de petición.',

            'esta_activo.boolean' => 'El campo esta_activo debe ser verdadero o falso.',
        ];
    }

    //Validaciones posteriores
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {

            if ($validator->errors()->any()) {
                return;
            }

            $fechaReservada = new DateTime($this->fecha_dia_reservada);
            $hoy = new DateTime(now()->format('Y-m-d'));

            // Fecha pasada
            if ($fechaReservada < $hoy) {
                $validator->errors()->add('fecha_dia_reservada', 'La fecha a reservar no puede ser anterior a hoy.');
            }

            // Validar si el horario está aceptado (ocupado)
            $conflicto = PeticionReserva::where('aula_id', $this->aula_id)
                ->where('horario_id', $this->horario_id)
                ->where('fecha_dia_reservada', $this->fecha_dia_reservada)
                ->where('esta_activo', true)
                ->whereIn('estatus_peticiones_reserva_id', [2])
                ->exists();

            if ($conflicto) {
                $validator->errors()->add('horario_id', 'El horario ya está ocupado para esa aula en la fecha indicada.');
            }

        });
    }
}
