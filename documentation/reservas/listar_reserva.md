# Documentación de los endpoints de reservas

## Listar reservas

**Descripción:** Obtiene un listado de peticiones de reservas registradas en el sistema.

El endpoint permite:  
- Consultar todas las reservas  
- Aplicar filtros dinámicos por usuario, materia, aula, grupo, horario, tipo de reserva, estatus, fechas y estado  
- Aplicar ordenamiento ascendente o descendente  

**Método:** GET  
**URI:** `/api/reservas`

### Input
**Query Params** (opcionales)

| Campo                         | Tipo    | Obligatorio | Formato         | Descripción                                                |
| ----------------------------- | ------- | ----------- | --------------- | ---------------------------------------------------------- |
| usuario_id                    | integer | No          | entero          | Filtra por ID de usuario                                   |
| materia_id                    | integer | No          | entero          | Filtra por ID de materia                                   |
| aula_id                       | integer | No          | entero          | Filtra por ID de aula                                      |
| grupo_id                      | integer | No          | entero          | Filtra por ID de grupo                                     |
| horario_id                    | integer | No          | entero          | Filtra por ID de horario                                   |
| tipo_reserva_id               | integer | No          | entero          | Filtra por tipo de reserva                                 |
| estatus_peticiones_reserva_id | integer | No          | entero          | Filtra por ID de estatus de la reserva                     |
| fecha_peticion                | date    | No          | Y-m-d           | Filtra por fecha en que se solicitó la reserva             |
| fecha_dia_reservada           | date    | No          | Y-m-d           | Filtra por fecha de la reserva                             |
| esta_activo                   | boolean | No          | 0 / 1           | Filtra por estado de la reserva                            |
| materia                       | string  | No          | texto           | Filtra reservas por nombre de materia (búsqueda parcial)   |
| aula                          | string  | No          | texto           | Filtra reservas por nombre de aula (búsqueda parcial)      |
| grupo                         | string  | No          | texto           | Filtra reservas por grupo (búsqueda exacta (1-1))          |
| estatus                       | string  | No          | texto           | Filtra reservas por estatus (búsqueda parcial (Pendiente)) |
| tipo_reserva                  | string  | No          | texto           | Filtra reservas por tipo (búsqueda parcial (Clase))        |
| order_by                      | string  | No          | campo permitido | Campo por el cual se realizará el ordenamiento             |
| order                         | string  | No          | asc / desc      | Tipo de ordenamiento (ascendente o descendente)            |

> Si no se envía ningún parámetro, el endpoint retorna todas las reservas.  

### Campos permitidos para ordenamiento (`order_by`)

- fecha_peticion
- fecha_dia_reservada
- estatus_peticiones_reserva_id

**Valores por defecto:**
- `order_by`: fecha_peticion  
- `order`: desc
---

### **Ejemplos de uso**

#### **1. Listar todas las reservas** 

Request
```
GET http://localhost:8000/api/reservas
```

> `Nota:` Sin query params

**Output**
`200 OK`
```json
{
  "mensaje": "Consulta de peticiones de reservas realizada correctamente",
  "total": 8,
  "peticiones_reserva": [
    {
      "id": 8,
      "fecha_peticion": "2026-01-08",
      "fecha_dia_reservada": "2026-01-08",
      "esta_activo": true,
      "usuario": {
        "id": 1,
        "correo": "leo@gmail.com",
        "empleado": {
          "id": 1,
          "nombre_completo": "Jose Valenzuela Ramirez",
          "telefono": "1234567890"
        },
        "rol": {
          "id": 1,
          "nombre": "Administrador"
        }
      },
      "horario": {
        "id": 1,
        "hora_inicio": "13:00",
        "hora_fin": "14:00"
      },
      "tipo_reserva": {
        "id": 1,
        "nombre": "Clase",
        "prioridad": {
          "id": 1,
          "nombre": "Prioridad 1"
        }
      },
      "aula": {
        "id": 1,
        "nombre": "Aula de cómputo"
      },
      "grupo": {
        "id": 1,
        "grupo": "1-1"
      },
      "materia": {
        "id": 1,
        "nombre": "Algoritmia"
      },
      "estatus": {
        "id": 1,
        "nombre": "Pendiente"
      }
    },
    {
      "id": 7,
      "fecha_peticion": "2025-12-30",
      "fecha_dia_reservada": "2025-12-30",
      "esta_activo": true,
      "usuario": {
        "id": 1,
        "correo": "leo@gmail.com",
        "empleado": {
          "id": 1,
          "nombre_completo": "Jose Valenzuela Ramirez",
          "telefono": "1234567890"
        },
        "rol": {
          "id": 1,
          "nombre": "Administrador"
        }
      },
      "horario": {
        "id": 1,
        "hora_inicio": "13:00",
        "hora_fin": "14:00"
      },
      "tipo_reserva": {
        "id": 1,
        "nombre": "Clase",
        "prioridad": {
          "id": 1,
          "nombre": "Prioridad 1"
        }
      },
      "aula": {
        "id": 1,
        "nombre": "Aula de cómputo"
      },
      "grupo": {
        "id": 1,
        "grupo": "1-1"
      },
      "materia": {
        "id": 1,
        "nombre": "Algoritmia"
      },
      "estatus": {
        "id": 1,
        "nombre": "Pendiente"
      }
    },
    ...
  ]
}
```

#### **2. Listar reservas filtrando por fecha de reserva y estatus** 

Request
```
GET http://localhost:8000/api/reservas?fecha_dia_reservada=2025-12-24&estatus=Pendiente
```

> `Nota:` Dentro de los query params se encuentran los `dos filtros` (fecha_dia_reservada y estatus).

**Output**
`200 OK`
```json
{
  "mensaje": "Consulta de peticiones de reservas realizada correctamente",
  "total": 1,
  "peticiones_reserva": [
    {
      "id": 6,
      "fecha_peticion": "2025-12-23",
      "fecha_dia_reservada": "2025-12-24",
      "esta_activo": true,
      "usuario": {
        "id": 1,
        "correo": "leo@gmail.com",
        "empleado": {
          "id": 1,
          "nombre_completo": "Jose Valenzuela Ramirez",
          "telefono": "1234567890"
        },
        "rol": {
          "id": 1,
          "nombre": "Administrador"
        }
      },
      "horario": {
        "id": 1,
        "hora_inicio": "13:00",
        "hora_fin": "14:00"
      },
      "tipo_reserva": {
        "id": 1,
        "nombre": "Clase",
        "prioridad": {
          "id": 1,
          "nombre": "Prioridad 1"
        }
      },
      "aula": {
        "id": 1,
        "nombre": "Aula de cómputo"
      },
      "grupo": {
        "id": 1,
        "grupo": "1-1"
      },
      "materia": {
        "id": 1,
        "nombre": "Algoritmia"
      },
      "estatus": {
        "id": 1,
        "nombre": "Pendiente"
      }
    }
  ]
}
```

#### **3. Listar usuarios filtrando por grupo y ordenando por fecha de petición de manera ascendente** 

Request
```
GET http://localhost:8000/api/reservas?grupo=1-2&order_by=fecha_peticion&order=asc
```

> `Nota:` Dentro de los query params se encuentran el `filtro` (grupo), `campo de ordenamiento` (order_by) y el `ordenamiento` (order)

**Output**
`200 OK`
```json
{
  "mensaje": "Consulta de peticiones de reservas realizada correctamente",
  "total": 1,
  "peticiones_reserva": [
    {
      "id": 9,
      "fecha_peticion": "2026-01-08",
      "fecha_dia_reservada": "2026-01-08",
      "esta_activo": true,
      "usuario": {
        "id": 1,
        "correo": "leo@gmail.com",
        "empleado": {
          "id": 1,
          "nombre_completo": "Jose Valenzuela Ramirez",
          "telefono": "1234567890"
        },
        "rol": {
          "id": 1,
          "nombre": "Administrador"
        }
      },
      "horario": {
        "id": 2,
        "hora_inicio": "12:00",
        "hora_fin": "13:00"
      },
      "tipo_reserva": {
        "id": 2,
        "nombre": "Examen regular",
        "prioridad": {
          "id": 2,
          "nombre": "Prioridad 2"
        }
      },
      "aula": {
        "id": 2,
        "nombre": "Aula de capacitación A"
      },
      "grupo": {
        "id": 2,
        "grupo": "1-2"
      },
      "materia": {
        "id": 1,
        "nombre": "Algoritmia"
      },
      "estatus": {
        "id": 1,
        "nombre": "Pendiente"
      }
    }
  ]
}
```

### **Notas importantes**
- Todos los parámetros son opcionales
- Se pueden combinar múltiples filtros en una sola consulta
- Los filtros por relaciones (`materia`, `aula`, `grupo`, `estatus`, `tipo_reserva`) realizan búsquedas parciales
- El endpoint siempre retorna:
    - Total de registros encontrados
    - Arreglo de reservas con todas sus relaciones cargadas
---