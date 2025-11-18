<?php

namespace App\Http\Requests\Materia;

use Illuminate\Foundation\Http\FormRequest;

class ListarMateriaRequest extends FormRequest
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
        /* NOTAS
            Parámetros disponibles para filtrar:
                - nombre: Texto (máx. 100 caracteres). Coincidencia exacta.
                - esta_activo: 1 = Activo, 0 = Inactivo
                - order_by: nombre, esta_activo
                - order: asc (por defecto), desc

            Todos los filtros son opcionales
            Los filtros se pueden combinar entre sí
        */

        $permitidos = ['nombre','esta_activo','order_by','order'];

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
            'nombre' => 'nullable|string|max:100|filled',
            'esta_activo' => 'nullable|boolean',
            'order_by' => 'nullable|in:nombre,esta_activo',
            'order' => 'nullable|in:asc,desc'
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.string' => 'El nombre debe ser texto.',
            'nombre.max' => 'El nombre no debe superar los 100 caracteres.',
            'nombre.filled' => 'El nombre no puede estar vacío.',
            'esta_activo.boolean' => 'El estado debe ser verdadero o falso.',
            'order_by.in' => 'Solo se permite ordenar por nombre o esta_activo.',
            'order.in' => 'El orden solo puede ser ascendente o descendente.'
        ];
    }
}
