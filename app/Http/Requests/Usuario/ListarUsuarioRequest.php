<?php

namespace App\Http\Requests\Usuario;

use Illuminate\Foundation\Http\FormRequest;

class ListarUsuarioRequest extends FormRequest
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
            'correo', 'id_rol', 'id_empleado', 'esta_activo',
            'nombre', 'apellido_paterno', 'apellido_materno',
            'id_materia', 'order_by', 'order'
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
        /* NOTAS
            Parámetros disponibles:

            Filtros:
            - correo: string, exacto
            - id_rol: entero
            - id_empleado: entero
            - esta_activo: 0|1
            - nombre: string búsqueda parcial
            - apellido_paterno: string búsqueda parcial
            - apellido_materno: string búsqueda parcial
            - id_materia: entero (usuarios que tengan asignada cierta materia)

            Ordenamiento:
            - order_by:
                correo, id_rol, id_empleado, esta_activo,
                nombre, apellido_paterno, apellido_materno
            - order: asc|desc
        */

        return [
            'correo' => 'nullable|string|email',
            'id_rol' => 'nullable|integer|exists:roles,id',
            'id_empleado' => 'nullable|integer|exists:empleados,id',
            'esta_activo' => 'nullable|boolean',

            'nombre' => 'nullable|string|max:100',
            'apellido_paterno' => 'nullable|string|max:50',
            'apellido_materno' => 'nullable|string|max:50',

            'id_materia' => 'nullable|integer|exists:materias,id',

            'order_by' => 'nullable|in:correo,id_rol,id_empleado,esta_activo,nombre,apellido_paterno,apellido_materno',
            'order' => 'nullable|in:asc,desc',

        ];
    }

    public function messages(): array
    {
        return [
            'correo.string' => 'El correo debe ser una cadena de texto.',
            'correo.email' => 'El correo debe tener un formato válido.',

            'id_rol.integer' => 'El ID del rol debe ser un número entero.',
            'id_rol.exists' => 'El rol seleccionado no existe en el sistema.',

            'id_empleado.integer' => 'El ID del empleado debe ser un número entero.',
            'id_empleado.exists' => 'El empleado seleccionado no existe en el sistema.',

            'esta_activo.boolean' => 'El estado debe ser verdadero (1) o falso (0).',

            'nombre.string' => 'El nombre del empleado debe ser texto.',
            'nombre.max' => 'El nombre del empleado no debe superar los 100 caracteres.',

            'apellido_paterno.string' => 'El apellido paterno debe ser texto.',
            'apellido_paterno.max' => 'El apellido paterno no debe superar los 50 caracteres.',

            'apellido_materno.string' => 'El apellido materno debe ser texto.',
            'apellido_materno.max' => 'El apellido materno no debe superar los 50 caracteres.',

            'id_materia.integer' => 'El ID de la materia debe ser un número entero.',
            'id_materia.exists' => 'La materia seleccionada no existe en el sistema.',

            'order_by.in' => 'El valor de order_by no es válido. Los campos permitidos son: correo, id_rol, id_empleado, esta_activo, nombre, apellido_paterno, apellido_materno.',
            'order.in' => 'El orden solo puede ser ascendente (asc) o descendente (desc).',
        ];
    }
}
