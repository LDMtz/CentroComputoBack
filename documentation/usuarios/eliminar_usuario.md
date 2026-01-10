# Documentación de los endpoints de usuarios

## Eliminar usuario

**Descripción:** Desactiva un usuario y su empleado relacionado. Este endpoint **NO elimina registros directamente**, únicamente marca `esta_activo` a `false` tanto en la tabla `usuarios` como en `empleados`.

**Método:** DELETE  
**URI:** `/api/usuarios/{id}`


## Input

### Path Params

| Campo | Tipo    | Obligatorio | Formato | Descripción                   |
| ----- | ------- | ----------- | ------- | ----------------------------- |
| id    | integer | Sí          | entero  | ID del usuario a eliminar     |

**Request**
```
DELETE http://localhost:8000/api/usuarios/5
```

## Output
`200 OK`
```json
{
  "mensaje": "Usuario y empleado desactivados correctamente.",
  "usuario": {
    "id": 5,
    "id_rol": 1,
    "id_empleado": 5,
    "correo": "Admin2@gmail.com",
    "esta_activo": false,
    "empleado": {
      "id": 5,
      "nombre": "Jose",
      "apellido_paterno": "Valenzuela",
      "apellido_materno": "Ramirez",
      "fecha_nacimiento": "1990-01-15",
      "fecha_de_ingreso": "2026-01-07",
      "telefono": "1234567890",
      "url_foto": null,
      "esta_activo": false
    },
    "rol": {
      "id": 1,
      "nombre": "Administrador",
      "descripcion": "Rol con acceso total al sistema",
      "esta_activo": true
    }
  }
}
```

ó

`404 Not Found`
```
{
  "mensaje": "Usuario no encontrado."
}
```

ó

`409 Conflict`
```
{
  "mensaje": "El usuario ya está inactivo."
}
```