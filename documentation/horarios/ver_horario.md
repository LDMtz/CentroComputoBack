# Documentación de los endpoints de horarios

## Ver horario

**Descripción:** Obtiene la información de un horario específico mediante su id.

**Método:** GET  
**URI:** `/api/horarios/{id}`


## Input

### Path Params

| Campo | Tipo    | Obligatorio | Formato | Descripción                       |
|------|---------|-------------|---------|-----------------------------------|
| id   | integer | Sí          | entero  | Identificador único del horario   |

---
### Ejemplo:

Request
```
GET http://localhost:8000/api/horarios/1
```

## Output
`200 OK`
```json
{
  "mensaje": "Horario obtenido correctamente",
  "horario": {
    "id": 1,
    "hora_inicio": "11:00",
    "hora_fin": "12:00",
    "esta_activo": false
  }
}
```

ó 

`404 Not Found`
```json
{
  "mensaje": "Horario no encontrado"
}
```
---