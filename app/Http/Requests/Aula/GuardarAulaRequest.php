<?php

// app/Http/Requests/Aula/GuardarAulaRequest.php
namespace App\Http\Requests\Aula;

use Illuminate\Foundation\Http\FormRequest;

class GuardarAulaRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nombre' => 'required|string|max:100|unique:aulas,nombre',
            'descripcion' => 'nullable|string|max:255',
            'ubicacion' => 'nullable|string|max:100',
            'esta_activo' => 'required|boolean|default:true',
        ];
    }

    public function messages()
    {
        return [
            'nombre.required' => 'El nombre del aula es obligatorio.',
            'nombre.unique' => 'Ya existe un aula con ese nombre.',
            'nombre.max' => 'El nombre no puede exceder 100 caracteres.',
        ];
    }
}
