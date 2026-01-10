# Documentación de los endpoints de materias

## Guardar materia

**Descripción:** Guarda una materia en la base de datos.

**Método:** POST  
**URI:** `/api/materias`

### Input
**Body**
```json
{
  "nombre": "Algoritmia II",
  "descripcion": "Materia del 1er semestre",
  "esta_activo": false
}
```

### Parámetros
| Campo       | Tipo    | Obligatorio | Formato | Descripción               |
| ------------| ------- | ----------- | ------- | ------------------------- |
| nombre      | string  | Sí          | MAX 100 | Nombre de la materia      |
| descripcion | string  | No          | MAX 255 | Descripción de la materia |
| esta_activo | boolean | No          | --      | Estado de la materia      |


### Output
`201 Created`
```json
{
  "mensaje": "Materia creada correctamente",
  "materia": {
    "id": 2,
    "nombre": "Algoritmia II",
    "descripcion": "Materia del 1er semestre",
    "esta_activo": false
  }
}
```

---