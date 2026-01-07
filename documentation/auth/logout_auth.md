# Documentación de los endpoints de auth

## Cerrar sesión

**Descripción:** Invalida el token actual y cierra la sesión del usuario autenticado.

**Método:** POST  
**URI:** `/api/auth/logout`

### Input

| Header          | Valor                     | Descripción                     |
| --------------- | ------------------------- |---------------------------------|
| Authorization   | Bearer *{token}*          | Token generado en el login      |

**Ejemplo:**

Authorization: Bearer 25|W8n4N84BoEMyO4auQcDIaRUaeikvXcB5ctlO1Hfm7d935b47

### Output
`200 OK`
```json
{
  "ok": true,
  "mensaje": "Sesión cerrada correctamente."
}
```

ó

`401 Unauthorized`
```json
{
  "message": "Unauthenticated."
}
```
---