<?php

// app/Http/Requests/Aula/ActualizarAulaRequest.php
namespace App\Http\Requests\Aula;

use Illuminate\Foundation\Http\FormRequest;

class ActualizarAulaRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nombre' => 'sometimes|required|string|max:100|unique:aulas,nombre,' . $this->route('id'),
            'descripcion' => 'nullable|string|max:255',
            'ubicacion' => 'nullable|string|max:100',
            'esta_activo' => 'sometimes|required|boolean',
        ];
    }

    public function messages()
    {
        return [
            'nombre.unique' => 'Ya existe un aula con ese nombre.',
            'nombre.max' => 'El nombre no puede exceder 100 caracteres.',
        ];
    }
}
