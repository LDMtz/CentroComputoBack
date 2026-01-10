# Documentación de los endpoints de materias

## Listar materias

**Descripción:** Obtiene un listado de materias registradas en el sistema.

El endpoint permite:
- Consultar todas las materias
- Aplicar filtros dinámicos
- Aplicar ordenamiento ascendente o descendente

**Método:** GET  
**URI:** `/api/materias`

### Input
**Query Params** (opcionales)

| Campo       | Tipo    | Obligatorio | Formato         | Descripción                                        |
| ----------- | ------- | ----------- | --------------- | -------------------------------------------------- |
| nombre      | string  | No          | MAX 100         | Filtra por nombre de la materia (búsqueda parcial) |
| esta_activo | boolean | No          | 0 / 1           | Filtra por el estado de la materia                 |
| order_by    | string  | No          | campo permitido | Campo por el cual se realizará el ordenamiento     |
| order       | string  | No          | asc / desc      | Tipo de ordenamiento                               |

> Si no se envía ningún parámetro, el endpoint retorna todas las materias.

### Campos permitidos para ordenamiento (`order_by`)

- nombre
- esta_activo

**Valores por defecto:**
- `order_by`: nombre  
- `order`: asc


### **Ejemplos de uso**

#### **1. Listar todas las materias** 

Request
```
GET http://localhost:8000/api/materias
```

> `Nota:` Sin query params

**Output**  
`200 OK`
```json
{
  "mensaje": "Consulta de materias realizada correctamente",
  "total": 2,
  "materias": [
    {
      "id": 1,
      "nombre": "Algoritmia",
      "descripcion": "Materia del 9no semestre",
      "esta_activo": true
    },
    {
      "id": 2,
      "nombre": "Algoritmia II",
      "descripcion": "Materia del 1er semestre",
      "esta_activo": false
    }
  ]
}
```

#### **2. Listar materias filtrando por estado** 

Request
```
GET http://localhost:8000/api/materias?esta_activo=1
```

> `Nota:` Dentro de los query params se encuentra el `filtro` (esta_activo).

**Output**  
`200 OK`
```json
{
  "mensaje": "Consulta de materias realizada correctamente",
  "total": 1,
  "materias": [
    {
      "id": 1,
      "nombre": "Algoritmia",
      "descripcion": "Materia del 9no semestre",
      "esta_activo": true
    }
  ]
}
```

#### **3. Listar materias filtrando por nombre y ordenando de forma descendente** 

Request
```
GET http://localhost:8000/api/materias?nombre=Algo&order_by=nombre&order=desc
```

> `Nota:` Dentro de los query params se encuentran el `filtro` (nombre), `campo de ordenamiento` (order_by) y el `ordenamiento` (order)

**Output**
`200 OK`
```json
{
  "mensaje": "Consulta de materias realizada correctamente",
  "total": 2,
  "materias": [
    {
      "id": 2,
      "nombre": "Algoritmia II",
      "descripcion": "Materia del 1er semestre",
      "esta_activo": false
    },
    {
      "id": 1,
      "nombre": "Algoritmia",
      "descripcion": "Materia del 9no semestre",
      "esta_activo": true
    }
  ]
}
```

### **Notas importantes**
- Todos los parámetros son opcionales
- Se pueden combinar múltiples filtros en una sola consulta
- El filtro por nombre realiza búsqueda parcial
- El endpoint siempre retorna:
    - Total de registros encontrados
    - Arreglo de materias
- Los parámetros no permitidos generan error 422
---