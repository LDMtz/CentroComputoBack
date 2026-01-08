# Documentación de los endpoints de reservas

## Actualizar reserva

**Descripción:** Actualiza la información de una petición de reserva existente mediante su id. Permite actualizar de forma **parcial** los datos de la petición. Al ser un endpoint `PATCH`, **solo es necesario enviar los campos que se desean modificar**.

**Método:** PATCH  
**URI:** `/api/reservas/{id}`


## Input

### Path Params

| Campo | Tipo    | Obligatorio | Formato | Descripción                         |
| ----  | ------- | ----------- | ------- | ----------------------------------- |
| id    | integer | Sí          | entero  | Identificador único de la reserva   |

### Body: Campos permitidos para actualizar

- usuario_id  
- materia_id  
- aula_id  
- tipo_reserva_id  
- horario_id  
- grupo_id  
- estatus_peticiones_reserva_id  
- fecha_dia_reservada  
- esta_activo 

> Todos los campos son **opcionales**, pero **se debe enviar al menos uno**. Si no se envía ningún campo válido, el endpoint retorna un error de validación.

### Ejemplos:

#### **1. Actualizar todos los campos permitidos** 

Request
```
PATCH http://localhost:8000/api/reservas/9
```

**Body**
```json
{
    "usuario_id": 2,
    "materia_id": 2,
    "aula_id": 3,
    "tipo_reserva_id": 3,
    "horario_id": 3,
    "grupo_id": 4,
    "estatus_peticiones_reserva_id": 3,
    "fecha_dia_reservada": "2026-01-09",
    "esta_activo": false
}
```

**Output**  
`200 OK`
```json
{
  "mensaje": "Petición de reserva actualizada correctamente.",
  "peticion_reserva": {
    "id": 9,
    "fecha_peticion": "2026-01-08",
    "fecha_dia_reservada": "2026-01-09",
    "esta_activo": false,
    "usuario": {
      "id": 2,
      "id_rol": 2,
      "id_empleado": 2,
      "correo": "test@gmail.com",
      "esta_activo": false
    },
    "materia": {
      "id": 2,
      "nombre": "Algoritmia III",
      "descripcion": "Materia del 1er semestre",
      "esta_activo": false
    },
    "aula": {
      "id": 3,
      "nombre": "Aula de capacitación B",
      "descripcion": "Módulo 2: Aula de capacitación B",
      "ubicacion": "Módulo 2",
      "esta_activo": true
    },
    "tipo_reserva": {
      "id": 3,
      "nombre": "Examen ordinario",
      "descripcion": "Examen ordinario de alguna materia",
      "prioridad_id": 3,
      "esta_activo": true
    },
    "horario": {
      "id": 3,
      "hora_inicio": "12:00:00",
      "hora_fin": "14:00:00",
      "esta_activo": false
    },
    "grupo": {
      "id": 4,
      "grupo": "1-4"
    },
    "estatus": {
      "id": 3,
      "nombre": "Rechazada",
      "esta_activo": true
    }
  }
}
```
---

#### **2. Actualizar solo un campo** 

Request
```
PATCH http://localhost:8000/api/reservas/9
```

**Body**
```json
{
  "esta_activo": false
}
```

**Output**  
`200 OK`
```json
{
  "mensaje": "Petición de reserva actualizada correctamente.",
  "peticion_reserva": {
    "id": 9,
    "fecha_peticion": "2026-01-08",
    "fecha_dia_reservada": "2026-01-09",
    "esta_activo": false,
    "usuario": {
      "id": 2,
      "id_rol": 2,
      "id_empleado": 2,
      "correo": "test@gmail.com",
      "esta_activo": false
    },
    "materia": {
      "id": 2,
      "nombre": "Algoritmia III",
      "descripcion": "Materia del 1er semestre",
      "esta_activo": false
    },
    "aula": {
      "id": 3,
      "nombre": "Aula de capacitación B",
      "descripcion": "Módulo 2: Aula de capacitación B",
      "ubicacion": "Módulo 2",
      "esta_activo": true
    },
    "tipo_reserva": {
      "id": 3,
      "nombre": "Examen ordinario",
      "descripcion": "Examen ordinario de alguna materia",
      "prioridad_id": 3,
      "esta_activo": true
    },
    "horario": {
      "id": 3,
      "hora_inicio": "12:00",
      "hora_fin": "14:00",
      "esta_activo": false
    },
    "grupo": {
      "id": 4,
      "grupo": "1-4"
    },
    "estatus": {
      "id": 3,
      "nombre": "Rechazada",
      "esta_activo": true
    }
  }
}
```