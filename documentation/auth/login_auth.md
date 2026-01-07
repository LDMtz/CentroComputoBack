# Documentación de los endpoints de auth

## Iniciar sesión

**Descripción:** Autentica a un usuario y devuelve un token.

**Método:** POST  
**URI:** `/api/auth/login`

### Input
**Body**
```json
{
  "correo": "p3@example.com",
  "contrasena": "prueba123"
}
```

### Parámetros
| Campo      | Tipo   | Obligatorio | Formato   | Descripción                   |
| ---------- | ------ | ----------- | --------- | ----------------------------- |
| correo     | string | Sí          | email     | Correo del usuario |
| contrasena | string | Sí          | --        | Contraseña del usuario        |

### Output
`200 OK`
```json
{
  "ok": true,
  "token": "32|DscdlfmmUpB8bsW9815wUR0iCnQagAz5P4xLx48hcfaf047b",
  "usuario": {
    "id": 3,
    "correo": "p3@example.com",
    "rol": "Administrador",
    "empleado": {
      "id": 3,
      "nombre": "Pedro",
      "apellido_paterno": "Lopez",
      "apellido_materno": "Guzman",
      "fecha_nacimiento": "2025-11-18",
      "fecha_de_ingreso": "2025-11-20",
      "telefono": "1234567890",
      "url_foto": null,
      "esta_activo": 1
    }
  }
}
```

ó 

`401 Unauthorized`
```json
{
  "ok": false,
  "mensaje": "Credenciales incorrectas."
}
```

---