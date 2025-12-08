<?php

namespace App\Http\Requests\Grupo;

use Illuminate\Foundation\Http\FormRequest;

class ListarGrupoRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'grupo' => 'nullable|string|max:100',
            'esta_activo' => 'nullable|boolean',
            'order_by' => 'nullable|in:grupo,created_at,esta_activo',
            'order' => 'nullable|in:asc,desc',
            'per_page' => 'nullable|integer|min:1|max:100',
        ];
    }
}
