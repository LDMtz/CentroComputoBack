# Documentación de los endpoints de horarios

## Actualizar horario

**Descripción:**  
Actualiza la información de un horario existente mediante su id. Al ser un endpoint `PATCH`, solo es necesario enviar los campos que se desean modificar.

**Método:** PATCH  
**URI:** `/api/horarios/{id}`


## Input

### Path Params

| Campo | Tipo    | Obligatorio | Formato | Descripción                         |
| ----- | ------- | ----------- | ------- | ----------------------------------- |
| id    | integer | Sí          | entero  | Identificador único del horario     |

---

### Body: Campos permitidos para actualizar

- hora_inicio
- hora_fin
- esta_activo

> Todos los campos son **opcionales**, pero se debe enviar **al menos uno**. Si no se envía ningún campo válido, el endpoint retorna un error de validación.

---

### Ejemplos

#### **1. Actualizar todos los campos permitidos**

Request
```
PATCH http://localhost:8000/api/horarios/1
```

**Body**
```json
{
  "hora_inicio": "13:00",
  "hora_fin": "14:00",
  "esta_activo": true
}
```

**Output**  
`200 OK`
```json
{
  "mensaje": "Horario actualizado correctamente",
  "horario": {
    "id": 1,
    "hora_inicio": "13:00:00",
    "hora_fin": "14:00:00",
    "esta_activo": true
  }
}
```
---

#### **2. Actualizar solo un campo** 

Request
```
PATCH http://localhost:8000/api/horarios/1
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
  "mensaje": "Horario actualizado correctamente",
  "horario": {
    "id": 1,
    "hora_inicio": "13:00:00",
    "hora_fin": "14:00:00",
    "esta_activo": false
  }
}
```
---

