# Documentación de los endpoints de reservas

## Ver reserva

**Descripción:**  Obtiene la información de una petición de reserva específica mediante su id.

**Método:** GET  
**URI:** `/api/reservas/{id}`


## Input

### Path Params

| Campo | Tipo    | Obligatorio | Formato | Descripción                                   |
| ----- | ------  | ----------- | ------- | --------------------------------------------- |
| id    | integer | Sí          | entero  | Identificador único de la petición de reserva |

---
### Ejemplo:

Request
```
GET http://localhost:8000/api/reservas/4
```

## Output
`200 OK`
```json
{
  "mensaje": "Petición de reserva obtenida correctamente",
  "peticion_reserva": {
    "id": 4,
    "fecha_peticion": "2025-12-23",
    "fecha_dia_reservada": "2025-12-23",
    "esta_activo": true,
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
```json
{
  "mensaje": "Petición de reserva no encontrada"
}
```
---