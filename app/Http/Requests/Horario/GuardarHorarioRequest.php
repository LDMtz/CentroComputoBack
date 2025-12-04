<?php

namespace App\Http\Requests\Horario;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Horario;


class GuardarHorarioRequest extends FormRequest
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
            - No se puede registrar un horario que ya existe

            - Se permite el solapamiento de horarios es decir:
                    Ejemplo, si existe el horario 12:00 a 13:00
                Es valido el horario 12:30 a 13:30

            - El horario es 24 hrs, ejemplo:
                00:00, ...,  12:00, 13:00, ..., 23:59
        */

        $permitidos = ['hora_inicio', 'hora_fin', 'esta_activo'];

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
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin'    => 'required|date_format:H:i|after:hora_inicio',
            'esta_activo' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'hora_inicio.required'    => 'La hora de inicio es obligatoria.',
            'hora_inicio.date_format' => 'La hora de inicio debe tener el formato HH:MM (24 horas).',
            'hora_fin.required'       => 'La hora de fin es obligatoria.',
            'hora_fin.date_format'    => 'La hora de fin debe tener el formato HH:MM (24 horas).',
            'hora_fin.after'          => 'La hora de fin debe ser posterior a la hora de inicio.',
            'esta_activo.boolean'     => 'El estado activo debe ser verdadero o falso.',
        ];
    }

    public function withValidator($validator)
    {
        //Valida que no exista otro horario previamente registrado que sea igual
        $validator->after(function ($validator) {
            if ($this->hora_inicio && $this->hora_fin) {
                $existe = Horario::where('hora_inicio', $this->hora_inicio)
                    ->where('hora_fin', $this->hora_fin)
                    ->exists();

                if ($existe)
                    $validator->errors()->add(
                        'duplicado',
                        'Ya existe un horario con el mismo rango de horas.'
                    );
                    
            }
        });
    }
}
