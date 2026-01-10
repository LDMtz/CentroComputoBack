# Documentación de los endpoints de materias

## Actualizar materia

**Descripción:** Actualiza la información de una materia existente mediante su id. Al ser un endpoint `PATCH`, solo es necesario enviar los campos que se desean modificar.

**Método:** PATCH  
**URI:** `/api/materias/{id}`


## Input

### Path Params

| Campo | Tipo    | Obligatorio | Formato | Descripción                         |
| ----  | ------- | ----------- | ------- | ----------------------------------- |
| id    | integer | Sí          | entero  | Identificador único de la materia   |

### Body: Campos permitidos para actualizar

- nombre
- descripcion
- esta_activo

> Todos los campos son **opcionales**. Si no se envía ningún campo válido, el endpoint retorna un error de validación.

### Ejemplos:

#### **1. Actualizar todos los campos permitidos** 

Request
```
PATCH http://localhost:8000/api/materias/4
```

**Body**
```json
{
    "nombre": "Algoritmia III",
    "descripcion": "Materia del 1er semestre",
    "esta_activo": false
}
```

**Output**  
`200 OK`
```json
{
  "mensaje": "Materia actualizada correctamente.",
  "materia": {
    "id": 2,
    "nombre": "Algoritmia III",
    "descripcion": "Materia del 1er semestre",
    "esta_activo": false
  }
}
```
---

#### **2. Actualizar solo un campo** 

Request
```
PATCH http://localhost:8000/api/materias/2
```

**Body**
```json
{
  "esta_activo": true
}
```

**Output**  
`200 OK`
```json
{
  "mensaje": "Materia actualizada correctamente.",
  "materia": {
    "id": 2,
    "nombre": "Algoritmia III",
    "descripcion": "Materia del 1er semestre",
    "esta_activo": false
  }
}
```
---