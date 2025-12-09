<?php

namespace App\Http\Requests\Usuario;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;

class CambiarContrasenaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'contrasena_actual' => [
                'required',
                function ($attribute, $value, $fail) {
                    $userId = $this->route('id');
                    $usuario = Usuario::find($userId);

                    if (!$usuario || !Hash::check($value, $usuario->contrasena)) {
                        $fail('La contraseña actual es incorrecta.');
                    }
                },
            ],
            'nueva_contrasena' => 'required|min:8|confirmed|different:contrasena_actual',
        ];
    }
}