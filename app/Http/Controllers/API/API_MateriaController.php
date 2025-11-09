<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Materia;
use Illuminate\Http\Request;

class API_MateriaController extends Controller
{
    public function guardar(Request $request)
    {
        $validated = $this->validarRequestGuardar($request);
        $materia = Materia::create($validated);

        return response()->json([
            'mensaje' => 'Materia creada correctamente',
            'materia' => $materia
        ], 201);
    }

    protected function validarRequestGuardar(Request $request)
    {   
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|unique:materias,nombre',
            'descripcion' => 'nullable|string|max:255',
            'esta_activo' => 'boolean',
        ], [ 
            //Traducciones a español
            'nombre.required' => 'El nombre de la materia es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de texto.',
            'nombre.max' => 'El nombre no puede contener más de 100 caracteres.',
            'nombre.unique' => 'Ya existe una materia registrada con este nombre.',

            'descripcion.string' => 'La descripción debe ser una cadena de texto.',
            'descripcion.max' => 'La descripción no puede contener más de 255 caracteres.',

            'esta_activo.boolean' => 'El estado debe ser verdadero o falso.',
        ]);

        return $validated;
    }
}
