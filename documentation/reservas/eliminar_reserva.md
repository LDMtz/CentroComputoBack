# Documentación de los endpoints de reservas

## Eliminar petición de reserva

**Descripción:** Desactiva una **petición de reserva** existente. Este endpoint **NO elimina el registro de la base de datos**, únicamente marca el campo `esta_activo` como `false`.

**Método:** DELETE  
**URI:** `/api/reservas/{id}`


## Input

### Path Params

| Campo | Tipo    | Obligatorio | Formato | Descripción                   |
| ----- | ------- | ----------- | ------- | ----------------------------- |
| id    | integer | Sí          | entero  | ID de la petición de reserva  |

**Request**
```
DELETE http://localhost:8000/api/reservas/2
```

## Output
`200 OK`
```json
{
  "mensaje": "Petición de reserva desactivada correctamente.",
  "peticion_reserva": {
    "id": 2,
    "fecha_peticion": "2025-12-23",
    "fecha_dia_reservada": "2025-12-23",
    "esta_activo": false,
    "usuario": {
      "id": 1,
      "id_rol": 1,
      "id_empleado": 1,
      "correo": "leo@gmail.com",
      "esta_activo": false
    },
    "materia": {
      "id": 1,
      "nombre": "Algoritmia",
      "descripcion": "Materia del 9no semestre",
      "esta_activo": true
    },
    "aula": {
      "id": 1,
      "nombre": "Aula de cómputo",
      "descripcion": "Módulo 1: Aula de cómputo",
      "ubicacion": "Módulo 1",
      "esta_activo": true
    },
    "tipo_reserva": {
      "id": 1,
      "nombre": "Clase",
      "descripcion": "Clase regular de alguna materia",
      "prioridad_id": 1,
      "esta_activo": true
    },
    "horario": {
      "id": 1,
      "hora_inicio": "13:00:00",
      "hora_fin": "14:00:00",
      "esta_activo": false
    },
    "grupo": {
      "id": 1,
      "grupo": "1-1"
    },
    "estatus": {
      "id": 1,
      "nombre": "Pendiente",
      "esta_activo": true
    }
  }
}
```

ó

`404 Not Found`
```
{
  "mensaje": "Petición de reserva no encontrada."
}
```

ó

`409 Conflict`
```
{
  "mensaje": "La petición de reserva ya está inactiva."
}
```