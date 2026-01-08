# Documentación de los endpoints de horarios

## Guardar horario

**Descripción:** Guarda un horario en la base de datos. El horario define un rango de horas en formato de 24 horas. No se permite registrar un horario con el mismo rango de horas que otro ya existente. Se permite el solapamiento de horarios.

**Método:** POST  
**URI:** `/api/horarios`

### Input
**Body**
```json
{
  "hora_inicio": "11:00",
  "hora_fin": "12:00",
  "esta_activo": true
}
```

### Parámetros
| Campo       | Tipo    | Obligatorio | Formato | Descripción                |
| ------------| ------- | ----------- | ------- | -------------------------- |
| hora_inicio | string  | Sí          | HH:mm   | Hora de inicio del horario |
| hora_fin    | string  | Sí          | HH:mm   | Hora de fin del horario    |
| esta_activo | boolean | No          | --      | Estado del horario         |

### Output
`201 Created`
```json
{
  "mensaje": "Horario creado correctamente",
  "horario": {
    "id": 2,
    "hora_inicio": "12:00",
    "hora_fin": "13:00",
    "esta_activo": true
  }
}
```

ó

`422 Unprocessable Content`
```json
{
  "message": "Ya existe un horario con el mismo rango de horas.",
  "errors": {
    "duplicado": [
      "Ya existe un horario con el mismo rango de horas."
    ]
  }
}
```

### Notas

- No se puede registrar un horario que ya exista con el mismo rango de horas.

- Se permite el solapamiento de horarios.  
  **Ejemplo:**  
  - Si existe el horario `12:00` a `13:00`, es válido registrar el horario `12:30` a `13:30`.

- La hora de fin (`hora_fin`) debe ser posterior a la hora de inicio (`hora_inicio`).

- El sistema utiliza formato de 24 horas.  
  **Ejemplos válidos:**  
  `00:00`, `12:00`, `13:00`, ..., `23:59`.

---