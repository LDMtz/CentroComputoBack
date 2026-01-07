# Documentación de los endpoints de usuarios

## Actualizar usuario

**Descripción:**  Actualiza la información de un usuario existente mediante su id. Permite actualizar de forma parcial los datos del **usuario** y del **empleado** asociado. Al ser un endpoint `PATCH`, solo es necesario enviar los campos que se desean modificar.

**Método:** PATCH  
**URI:** `/api/usuarios/{id}`

---

## Input

### Path Params

| Campo | Tipo    | Obligatorio | Formato | Descripción                         |
|------|---------|-------------|---------|-------------------------------------|
| id   | integer | Sí          | entero  | Identificador único del usuario     |

### Body: Campos permitidos para actualizar

- id_rol
- contrasena
- nombre
- apellido_paterno
- apellido_materno
- fecha_nacimiento
- telefono
- esta_activo

> Todos los campos son **opcionales**. Si no se envía ningún campo válido, el endpoint retorna un error de validación.

### Ejemplos:

#### **1. Actualizar todos los campos permitidos** 

Request
```
PATCH http://localhost:8000/api/usuarios/1
```

**Body**
```json
{
  "id_rol": 1,
  "contrasena": "123456",
  "nombre": "Jose",
  "apellido_paterno": "Valenzuela",
  "apellido_materno": "Ramirez",
  "fecha_nacimiento": "1990-01-15",
  "telefono": "1234567890",
  "esta_activo": true
}
```

**Output**  
`200 OK`
```json
{
  "mensaje": "Usuario actualizado correctamente.",
  "usuario": {
    "id": 1,
    "id_rol": 1,
    "id_empleado": 1,
    "correo": "leo@gmail.com",
    "esta_activo": true,
    "empleado": {
      "id": 1,
      "nombre": "Jose",
      "apellido_paterno": "Valenzuela",
      "apellido_materno": "Ramirez",
      "fecha_nacimiento": "1990-01-15",
      "fecha_de_ingreso": "2025-12-23",
      "telefono": "1234567890",
      "url_foto": null,
      "esta_activo": true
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
---

#### **2. Actualizar solo un campo** 

Request
```
PATCH http://localhost:8000/api/usuarios/1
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
  "mensaje": "Usuario actualizado correctamente.",
  "usuario": {
    "id": 1,
    "id_rol": 1,
    "id_empleado": 1,
    "correo": "leo@gmail.com",
    "esta_activo": false,
    "empleado": {
      "id": 1,
      "nombre": "Jose",
      "apellido_paterno": "Valenzuela",
      "apellido_materno": "Ramirez",
      "fecha_nacimiento": "1990-01-15",
      "fecha_de_ingreso": "2025-12-23",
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