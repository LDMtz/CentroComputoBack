# Documentación de los endpoints de usuarios

## Ver usuario

**Descripción:**  Obtiene la información de un usuario específico mediante su id.  

**Método:** GET  
**URI:** `/api/usuarios/{id}`



## Input

### Path Params

| Campo | Tipo    | Obligatorio | Formato | Descripción                         |
| ----- | ------  | ----------- | ------- | ----------------------------------- |
| id    | integer | Sí          | entero  | Identificador único del usuario     |

---
### Ejemplo:

Request
```
GET http://localhost:8000/api/usuarios/1
```

## Output
`200 OK`
```json
{
  "usuario": {
    "id": 1,
    "id_rol": 2,
    "id_empleado": 1,
    "correo": "leo@gmail.com",
    "esta_activo": true,
    "empleado": {
      "id": 1,
      "nombre": "Daniel",
      "apellido_paterno": "Gonzalez",
      "apellido_materno": "Valdez",
      "fecha_nacimiento": "1990-01-15",
      "fecha_de_ingreso": "2025-12-23",
      "telefono": "1234567890",
      "url_foto": null,
      "esta_activo": true
    },
    "rol": {
      "id": 2,
      "nombre": "Maestro",
      "descripcion": "Rol con acceso limitado para docentes",
      "esta_activo": true
    }
  }
}
```

ó 

`404 Not Found`
```json
{
  "mensaje": "Usuario no encontrado"
}
```
---