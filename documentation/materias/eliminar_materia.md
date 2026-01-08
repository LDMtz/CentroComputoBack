# Documentación de los endpoints de materias

## Eliminar materia

**Descripción:** Desactiva una materia. Este endpoint **NO elimina registros directamente**, únicamente marca `esta_activo` a `false` en la tabla `materias`.

**Método:** DELETE  
**URI:** `/api/materias/{id}`


## Input

### Path Params

| Campo | Tipo    | Obligatorio | Formato | Descripción                   |
| ----- | ------- | ----------- | ------- | ----------------------------- |
| id    | integer | Sí          | entero  | ID de la materia a eliminar   |

**Request**
```
DELETE http://localhost:8000/api/materias/2
```

**Output**
`200 OK`
```json
{
  "mensaje": "Materia desactivada correctamente.",
  "materia": {
    "id": 2,
    "nombre": "Algoritmia III",
    "descripcion": "Materia del 1er semestre",
    "esta_activo": false
  }
}
```

ó

`404 Not Found`
```
{
  "mensaje": "Materia no encontrada."
}
```

ó

`409 Conflict`
```
{
  "mensaje": "La materia ya está inactiva."
}
```