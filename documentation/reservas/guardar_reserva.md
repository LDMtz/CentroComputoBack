# Documentación de los endpoints de reservas

## Guardar reserva

**Descripción:** Crea una nueva petición de reserva.

**Método:** POST  
**URI:** `/api/reservas`

### Input
**Body**
```json
{
    "usuario_id": 1,
    "materia_id": 1,
    "aula_id": 1,
    "tipo_reserva_id": 1,
    "horario_id": 1,
    "grupo_id": 1,
    "fecha_dia_reservada": "2026-01-08",
    "esta_activo": true
}
```

### Parámetros
| Campo               | Tipo    | Obligatorio | Formato            | Descripción                     |
| ------------------- | ------- | ----------- | ------------------ | ------------------------------- |
| usuario_id          | integer | Sí          | FK usuarios.id     | Usuario que solicita la reserva |
| materia_id          | integer | Sí          | FK materias.id     | Materia asociada a la reserva   |
| aula_id             | integer | Sí          | FK aulas.id        | Aula a reservar                 |
| tipo_reserva_id     | integer | Sí          | FK tipo_reserva.id | Tipo de reserva                 |
| horario_id          | integer | Sí          | FK horarios.id     | Horario de la reserva           |
| grupo_id            | integer | Sí          | FK grupos.id       | Grupo asociado a la reserva     |
| fecha_dia_reservada | date    | Sí          | Y-m-d              | Fecha que se desea reservar     |
| esta_activo         | boolean | No          | --                 | Estado de la reserva            |


### Output
`201 Created`
```json
{
  "mensaje": "Petición de reserva creada correctamente",
  "peticion_reserva": {
    "fecha_dia_reservada": "2026-01-08",
    "esta_activo": true,
    "fecha_peticion": "2026-01-08",
    "id": 8,
    "usuario": {
      "id": 1,
      "id_rol": 1,
      "id_empleado": 1,
      "correo": "leo@gmail.com",
      "esta_activo": false
    },
    "materia": {
      "id": 1,
      "nombre": "Algoritmia",
      "descripcion": "Materia del 9no semestre",
      "esta_activo": true
    },
    "aula": {
      "id": 1,
      "nombre": "Aula de cómputo",
      "descripcion": "Módulo 1: Aula de cómputo",
      "ubicacion": "Módulo 1",
      "esta_activo": true
    },
    "tipo_reserva": {
      "id": 1,
      "nombre": "Clase",
      "descripcion": "Clase regular de alguna materia",
      "prioridad_id": 1,
      "esta_activo": true
    },
    "horario": {
      "id": 1,
      "hora_inicio": "13:00",
      "hora_fin": "14:00",
      "esta_activo": false
    },
    "grupo": {
      "id": 1,
      "grupo": "1-1"
    },
    "estatus": {
      "id": 1,
      "nombre": "Pendiente",
      "esta_activo": true
    }
  }
}
```

---