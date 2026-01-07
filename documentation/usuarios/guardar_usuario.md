# Documentación de los endpoints de usuarios

## Guardar usuario

**Descripción:** Guarda un usuario en la BD. El usuario contiene un objeto empleado y rol.

**Método:** POST  
**URI:** `/api/usuarios`

### Input
**Body**
```json
{
    "id_rol": 2,
    "correo": "test1@gmail.com",
    "contrasena": "123456",
    "nombre": "Daniel",
    "apellido_paterno": "Gonzalez",
    "apellido_materno": "Valdez",
    "fecha_nacimiento": "1990-01-15",
    "telefono": "1234567890",
    "esta_activo": true
}
```

### Parámetros
| Campo              | Tipo    | Obligatorio | Formato     | Descripción                     |
| ------------------ | ------- | ----------- | ----------- | ------------------------------- |
| id_rol             | integer | Sí          | FK roles.id | Relación con tabla roles        |
| correo             | string  | Sí          | email       | Correo del usuario              |
| contrasena         | string  | Sí          | --          | Contraseña del usuario          |
| nombre             | string  | Sí          | MAX 100     | Nombre(s) del usuario           |
| apellido_paterno   | string  | Sí          | MAX 50      | Apellido paterno del usuario    |
| apellido_materno   | string  | Sí          | MAX 50      | Apellido materno del usuario    |
| fecha_nacimiento   | date    | Sí          | Y-m-d       | Fecha de nacimiento del usuario |
| telefono           | string  | Sí          | MAX 10      | Teléfono del usuario            |
| esta_activo        | boolean | No          | --          | Estado del usuario              |


### Output
`201 Created`
```json
{
  "mensaje": "Usuario y empleado creados correctamente",
  "usuario": {
    "id": 3,
    "id_rol": 2,
    "id_empleado": 3,
    "correo": "test1@gmail.com",
    "esta_activo": true,
    "empleado": {
      "id": 3,
      "nombre": "Daniel",
      "apellido_paterno": "Gonzalez",
      "apellido_materno": "Valdez",
      "fecha_nacimiento": "1990-01-15",
      "fecha_de_ingreso": "2026-01-06",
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

---