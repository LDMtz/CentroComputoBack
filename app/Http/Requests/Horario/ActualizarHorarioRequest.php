<?php

namespace App\Http\Requests\Horario;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Horario;

class ActualizarHorarioRequest extends FormRequest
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
        $permitidos = ['hora_inicio', 'hora_fin', 'esta_activo'];

        $campos = $this->all();
        $noPermitidos = array_diff(array_keys($campos), $permitidos);

        if (!empty($noPermitidos))
            abort(response()->json([
                'mensaje' => 'Error de validación',
                'error'   => 'Parámetros incorrectos o no permitidos: ' . implode(', ', $noPermitidos)
            ], 422));

        if (!$this->hasAny($permitidos))
            abort(response()->json([
                'mensaje' => 'Debe proporcionar al menos un campo para actualizar.'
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
            'hora_inicio' => 'sometimes|date_format:H:i',
            'hora_fin'    => 'sometimes|date_format:H:i',
            'esta_activo' => 'sometimes|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'hora_inicio.date_format' => 'La hora de inicio debe tener el formato HH:MM (24 horas).',
            'hora_fin.date_format'    => 'La hora de fin debe tener el formato HH:MM (24 horas).',
            'esta_activo.boolean'     => 'El estado activo debe ser verdadero o falso.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {

            $id = $this->route('id'); // <- viene desde la URL
            $horarioActual = Horario::find($id);

            //Si no ecuentra el horario mediante el ID
            if (!$horarioActual) {
                $validator->errors()->add('id', 'Horario no encontrado.');
                return;
            }

            // Si se modifican horas…
            if ($this->hasAny(['hora_inicio', 'hora_fin'])) {

                // Determinar horas finales a comparar
                $horaInicio = $this->hora_inicio ?? $horarioActual->hora_inicio;
                $horaFin = $this->hora_fin ?? $horarioActual->hora_fin;

                // Validar que fin > inicio
                if (strtotime($horaFin) <= strtotime($horaInicio))
                    $validator->errors()->add(
                        'hora_fin',
                        'La hora de fin debe ser posterior a la hora de inicio.'
                    );

                // Validar duplicado excluyendo el mismo ID
                $existe = Horario::where('hora_inicio', $horaInicio)
                    ->where('hora_fin', $horaFin)
                    ->where('id', '!=', $id)
                    ->exists();

                //Validar duplicados
                if ($existe)
                    $validator->errors()->add(
                        'duplicado',
                        'Ya existe un horario con el mismo rango de horas.'
                    );
            }

        });
    }
}
