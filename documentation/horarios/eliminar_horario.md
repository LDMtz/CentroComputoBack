# Documentación de los endpoints de horarios

## Eliminar horario

**Descripción:** Desactiva un horario existente. Este endpoint **NO elimina el registro de la base de datos**, únicamente marca el campo `esta_activo` como `false`.

**Método:** DELETE  
**URI:** `/api/horarios/{id}`


## Input

### Path Params

| Campo | Tipo    | Obligatorio | Formato | Descripción                   |
| ----- | ------- | ----------- | ------- | ----------------------------- |
| id    | integer | Sí          | entero  | ID del horario a eliminar     |

**Request**
```
DELETE http://localhost:8000/api/horarios/3
```

## Output
`200 OK`
```json
{
  "mensaje": "Horario desactivado correctamente.",
  "horario": {
    "id": 3,
    "hora_inicio": "12:00:00",
    "hora_fin": "14:00:00",
    "esta_activo": false
  }
}
```

ó

`404 Not Found`
```
{
  "mensaje": "Horario no encontrado."
}
```

ó

`409 Conflict`
```
{
  "mensaje": "El horario ya está inactivo."
}
```