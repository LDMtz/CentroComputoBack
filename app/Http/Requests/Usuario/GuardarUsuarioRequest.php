<?php

namespace App\Http\Requests\Usuario;

use Illuminate\Foundation\Http\FormRequest;

class GuardarUsuarioRequest extends FormRequest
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
            'id_rol', 'correo', 'contrasena', 'esta_activo',
            'nombre', 'apellido_paterno', 'apellido_materno',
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
            'id_rol' => 'required|exists:roles,id',
            'correo' => 'required|email|unique:usuarios,correo',
            'contrasena' => 'required|string',
            'esta_activo' => 'sometimes|boolean',

            'nombre' => 'required|string|max:100',
            'apellido_paterno' => 'required|string|max:50',
            'apellido_materno' => 'required|string|max:50',
            'fecha_nacimiento' => 'required|date_format:Y-m-d',

            'telefono' => 'required|string|size:10',
            'url_foto' => 'nullable|string',
        ];
    }

    public function messages(): array{
        return [
            'id_rol.required' => 'El rol es obligatorio.',
            'id_rol.exists' => 'El rol seleccionado no existe.',

            'correo.required' => 'El correo es obligatorio.',
            'correo.email' => 'El correo no es válido.',
            'correo.unique' => 'El correo ya está registrado.',

            'contrasena.required' => 'La contraseña es obligatoria.',
            'contrasena.string' => 'La contraseña debe ser texto.',

            'esta_activo.boolean' => 'El estado debe ser verdadero o falso.',

            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser texto.',
            'nombre.max' => 'El nombre no debe superar 100 caracteres.',

            'apellido_paterno.required' => 'El apellido paterno es obligatorio.',
            'apellido_paterno.string' => 'El apellido paterno debe ser texto.',
            'apellido_paterno.max' => 'El apellido paterno no debe superar 50 caracteres.',

            'apellido_materno.required' => 'El apellido materno es obligatorio.',
            'apellido_materno.string' => 'El apellido materno debe ser texto.',
            'apellido_materno.max' => 'El apellido materno no debe superar 50 caracteres.',

            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nacimiento.date_format' => 'La fecha de nacimiento debe tener el formato YYYY-MM-DD.',

            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.string' => 'El teléfono debe ser texto.',
            'telefono.size' => 'El teléfono debe tener exactamente 10 dígitos.',

            'url_foto.string' => 'La URL debe ser texto.'
        ];
    }
}
