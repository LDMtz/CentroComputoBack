<?php

namespace App\Http\Requests\Usuario;

use Illuminate\Foundation\Http\FormRequest;

class ActualizarUsuarioRequest extends FormRequest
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
            'id_rol','esta_activo','contrasena',
            'nombre','apellido_paterno','apellido_materno',
            'fecha_nacimiento', 'telefono', 'url_foto'
        ];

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
            'id_rol' => 'sometimes|exists:roles,id',
            'contrasena' => 'sometimes|string',
            'esta_activo' => 'sometimes|boolean',

            'nombre' => 'sometimes|string|max:100',
            'apellido_paterno' => 'sometimes|string|max:50',
            'apellido_materno' => 'sometimes|string|max:50',
            'fecha_nacimiento' => 'sometimes|date_format:Y-m-d',
            'telefono' => 'sometimes|string|size:10',
            'url_foto' => 'sometimes|string|nullable',
        ];
    }

    public function messages(): array{
        return [
            'id_rol.exists' => 'El rol proporcionado no existe.',
            'contrasena.string' => 'La contraseña debe ser un texto.',
            'esta_activo.boolean' => 'El estado debe ser verdadero o falso.',

            'nombre.string' => 'El nombre debe ser texto.',
            'nombre.max' => 'El nombre no debe superar 100 caracteres.',

            'apellido_paterno.string' => 'El apellido paterno debe ser texto.',
            'apellido_paterno.max' => 'El apellido paterno no debe superar 50 caracteres.',

            'apellido_materno.string' => 'El apellido materno debe ser texto.',
            'apellido_materno.max' => 'El apellido materno no debe superar 50 caracteres.',

            'fecha_nacimiento.date_format' => 'La fecha de nacimiento debe tener el formato YYYY-MM-DD.',
            'telefono.string' => 'El teléfono debe ser texto.',
            'telefono.size' => 'El teléfono debe tener exactamente 10 dígitos.',
            'url_foto.string' => 'La URL debe ser texto.',
        ];
    }
}
