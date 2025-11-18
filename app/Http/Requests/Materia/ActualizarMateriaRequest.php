<?php

namespace App\Http\Requests\Materia;

use Illuminate\Foundation\Http\FormRequest;

class ActualizarMateriaRequest extends FormRequest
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
        $permitidos = ['nombre', 'descripcion', 'esta_activo'];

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
        $id = $this->route('id');

        return [
            'nombre' => 'sometimes|string|max:100|unique:materias,nombre,' . $id,
            'descripcion' => 'nullable|string|max:255',
            'esta_activo' => 'sometimes|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.string' => 'El nombre debe ser una cadena de texto.',
            'nombre.max' => 'El nombre no puede contener más de 100 caracteres.',
            'nombre.unique' => 'Ya existe una materia registrada con este nombre.',

            'descripcion.string' => 'La descripción debe ser una cadena de texto.',
            'descripcion.max' => 'La descripción no puede contener más de 255 caracteres.',

            'esta_activo.boolean' => 'El estado debe ser verdadero o falso.',
        ];
    }
}
