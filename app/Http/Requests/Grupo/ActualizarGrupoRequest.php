<?php

namespace App\Http\Requests\Grupo;

use Illuminate\Foundation\Http\FormRequest;

class ActualizarGrupoRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'grupo' => 'required|string|max:100|unique:grupos,grupo,' . $this->id,
        ];
    }

    public function messages()
    {
        return [
            'grupo.required' => 'El nombre del grupo es obligatorio.',
            'grupo.string' => 'El nombre del grupo debe ser texto.',
            'grupo.max' => 'El nombre del grupo no puede exceder 100 caracteres.',
            'grupo.unique' => 'Este grupo ya existe.',
        ];
    }
}
