<?php

// app/Http/Requests/Aula/ListarAulaRequest.php
namespace App\Http\Requests\Aula;

use Illuminate\Foundation\Http\FormRequest;

class ListarAulaRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nombre' => 'nullable|string|max:100',
            'descripcion' => 'nullable|string|max:255',
            'ubicacion' => 'nullable|string|max:100',
            'esta_activo' => 'nullable|boolean',
            'order_by' => 'nullable|in:nombre,descripcion,ubicacion,esta_activo,created_at,updated_at',
            'order' => 'nullable|in:asc,desc',
            'per_page' => 'nullable|integer|min:1|max:100',
        ];
    }
}
