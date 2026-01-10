# Documentación de los endpoints de materias

## Ver materia

**Descripción:**  Obtiene la información de una materia específica mediante su id. 

**Método:** GET  
**URI:** `/api/materias/{id`



## Input

### Path Params

| Campo | Tipo    | Obligatorio | Formato | Descripción                         |
| ----- | ------  | ----------- | ------- | ----------------------------------- |
| id    | integer | Sí          | entero  | Identificador único de la materia   |

---
### Ejemplo:

Request
```
GET http://localhost:8000/api/materias/1
```

## Output
`200 OK`
```json
{
  "mensaje": "Materia obtenida correctamente",
  "materia": {
    "id": 1,
    "nombre": "Algoritmia",
    "descripcion": "Materia del 9no semestre",
    "esta_activo": true
  }
}
```

ó 

`404 Not Found`
```json
{
  "mensaje": "Materia no encontrada"
}
```
---