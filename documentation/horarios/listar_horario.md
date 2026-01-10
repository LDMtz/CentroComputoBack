# Documentación de los endpoints de horarios

## Listar horarios

**Descripción:** Obtiene un listado de horarios registrados en el sistema.

El endpoint permite:
- Consultar todos los horarios
- Aplicar filtros dinámicos
- Aplicar ordenamiento ascendente o descendente

**Método:** GET  
**URI:** `/api/horarios`

### Input
**Query Params** (opcionales)

| Campo       | Tipo    | Obligatorio | Formato         | Descripción                                     |
| ----------- | ------- | ----------- | --------------- | ----------------------------------------------- |
| hora_inicio | string  | No          | HH:mm           | Filtra por hora de inicio exacta                |
| hora_fin    | string  | No          | HH:mm           | Filtra por hora de fin exacta                   |
| esta_activo | boolean | No          | 0 / 1           | Filtra por el estado del horario                |
| order_by    | string  | No          | campo permitido | Campo por el cual se realizará el ordenamiento  |
| order       | string  | No          | asc / desc      | Tipo de ordenamiento (ascendente o descendente) |

> Si no se envía ningún parámetro, el endpoint retorna todos los horarios.

### Campos permitidos para ordenamiento (`order_by`)

- id
- hora_inicio
- hora_fin
- esta_activo

**Valores por defecto:**
- `order_by`: hora_inicio  
- `order`: asc

---

### **Ejemplos de uso**

#### **1. Listar todos los horarios**

Request
```
GET http://localhost:8000/api/horarios
```

> `Nota:` Sin query params

**Output**  
`200 OK`
```json
{
  "mensaje": "Consulta de horarios realizada correctamente",
  "total": 3,
  "horarios": [
    {
      "id": 1,
      "hora_inicio": "11:00:00",
      "hora_fin": "12:00:00",
      "esta_activo": false
    },
    {
      "id": 2,
      "hora_inicio": "12:00:00",
      "hora_fin": "13:00:00",
      "esta_activo": true
    },
    {
      "id": 3,
      "hora_inicio": "12:00:00",
      "hora_fin": "14:00:00",
      "esta_activo": true
    }
  ]
}
```

#### **2. Listar horarios filtrando por estado** 

Request
```
GET http://localhost:8000/api/horarios?esta_activo=0
```

> `Nota:` Dentro de los query params se encuentra el `filtro` (esta_activo).

**Output**  
`200 OK`
```json
{
  "mensaje": "Consulta de horarios realizada correctamente",
  "total": 1,
  "horarios": [
    {
      "id": 1,
      "hora_inicio": "11:00:00",
      "hora_fin": "12:00:00",
      "esta_activo": false
    }
  ]
}
```

#### **3. Listar horarios ordenados por hora de fin de manera descendente** 

Request
```
GET http://localhost:8000/api/horarios?order_by=hora_fin&order=desc
```

> `Nota:` Dentro de los query params se encuentran el `campo de ordenamiento` (order_by) y el `tipo de orden` (order).

**Output**  
`200 OK`
```json
{
  "mensaje": "Consulta de horarios realizada correctamente",
  "total": 3,
  "horarios": [
    {
      "id": 3,
      "hora_inicio": "12:00",
      "hora_fin": "14:00",
      "esta_activo": true
    },
    {
      "id": 2,
      "hora_inicio": "12:00:",
      "hora_fin": "13:00",
      "esta_activo": true
    },
    {
      "id": 1,
      "hora_inicio": "11:00",
      "hora_fin": "12:00",
      "esta_activo": false
    }
  ]
}
```

### **Notas importantes**
- Todos los parámetros son opcionales
- Los filtros se pueden combinar entre sí
- Los filtros por `hora_inicio` y `hora_fin` requieren coincidencia exacta
- El endpoint siempre retorna:
    - Total de registros encontrados
    - Arreglo de horarios
---