# Documentación de los endpoints de usuarios

## Listar usuarios

**Descripción:** Obtiene un listado de usuarios registrados en el sistema.

El endpoint permite:
- Consultar todos los usuarios
- Aplicar filtros dinámicos
- Aplicar ordenamiento ascendente o descendente  

**Método:** GET  
**URI:** `/api/usuarios`

### Input
**Query Params** (opcionales)

| Campo            | Tipo    | Obligatorio | Formato         | Descripción                                                 |
| ---------------- | ------- | ----------- | --------------- | ----------------------------------------------------------- |
| correo           | string  | No          | email           | Filtra por correo exacto del usuario                        |
| id_rol           | integer | No          | entero          | Filtra por el rol asignado al usuario                       |
| id_empleado      | integer | No          | entero          | Filtra por el ID del empleado                               |
| esta_activo      | boolean | No          | 0 / 1           | Filtra por el estado del usuario                            |
| nombre           | string  | No          | MAX 100         | Filtra por nombre del empleado (búsqueda parcial)           |
| apellido_paterno | string  | No          | MAX 50          | Filtra por apellido paterno del empleado (búsqueda parcial) |
| apellido_materno | string  | No          | MAX 50          | Filtra por apellido materno del empleado (búsqueda parcial) |
| id_materia       | integer | No          | entero          | Filtra usuarios que tengan asignada una materia específica  |
| order_by         | string  | No          | campo permitido | Campo por el cual se realizará el ordenamiento              |
| order            | string  | No          | asc / desc      | Tipo de ordenamiento (ascendente o descendente)             |

> Si no se envía ningún parámetro, el endpoint retorna todos los usuarios.

### Campos permitidos para ordenamiento (`order_by`)

- correo
- id_rol
- id_empleado
- esta_activo
- nombre
- apellido_paterno
- apellido_materno

**Valores por defecto:**
- `order_by`: correo  
- `order`: asc
---

### **Ejemplos de uso**

#### **1. Listar todos los usuarios** 

Request
```
GET http://localhost:8000/api/usuarios
```

> `Nota:` Sin query params

### Output
`200 OK`
```json
{
  "mensaje": "Consulta de usuarios realizada correctamente",
  "total": 3,
  "usuarios": [
    {
      "id": 4,
      "id_rol": 1,
      "id_empleado": 4,
      "correo": "Admin@gmail.com",
      "esta_activo": true,
      "empleado": {
        "id": 4,
        "nombre": "Daniel",
        "apellido_paterno": "Gonzalez",
        "apellido_materno": "Valdez",
        "fecha_nacimiento": "1990-01-15",
        "fecha_de_ingreso": "2026-01-07",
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
    },
    {
      "id": 5,
      "id_rol": 1,
      "id_empleado": 5,
      "correo": "Admin2@gmail.com",
      "esta_activo": true,
      "empleado": {
        "id": 5,
        "nombre": "Jose",
        "apellido_paterno": "Valenzuela",
        "apellido_materno": "Ramirez",
        "fecha_nacimiento": "1990-01-15",
        "fecha_de_ingreso": "2026-01-07",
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
    },
    {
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
  ]
}
```

#### **2. Listar usuarios filtrando por estado y rol** 

Request
```
GET http://localhost:8000/api/usuarios?esta_activo=0&id_rol=1
```

> `Nota:` Dentro de los query params se encuentran los `dos filtros` (esta_activo y id_rol).

### Output
`200 OK`
```json
{
  "mensaje": "Consulta de usuarios realizada correctamente",
  "total": 1,
  "usuarios": [
    {
      "id": 4,
      "id_rol": 1,
      "id_empleado": 4,
      "correo": "Admin@gmail.com",
      "esta_activo": false,
      "empleado": {
        "id": 4,
        "nombre": "Daniel",
        "apellido_paterno": "Gonzalez",
        "apellido_materno": "Valdez",
        "fecha_nacimiento": "1990-01-15",
        "fecha_de_ingreso": "2026-01-07",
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
  ]
}
```

#### **3. Listar usuarios filtrando por rol y ordenando por apellido paterno de manera descendente** 

Request
```
GET http://localhost:8000/api/usuarios?id_rol=1&order_by=apellido_paterno&order=desc
```

> `Nota:` Dentro de los query params se encuentran el `filtro` (id_rol), `campo de ordenamiento` (order_by) y el `ordenamiento` (order)

### Output
`200 OK`
```json
{
  "mensaje": "Consulta de usuarios realizada correctamente",
  "total": 2,
  "usuarios": [
    {
      "id": 5,
      "id_rol": 1,
      "id_empleado": 5,
      "correo": "Admin2@gmail.com",
      "esta_activo": true,
      "empleado": {
        "id": 5,
        "nombre": "Jose",
        "apellido_paterno": "Valenzuela",
        "apellido_materno": "Ramirez",
        "fecha_nacimiento": "1990-01-15",
        "fecha_de_ingreso": "2026-01-07",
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
    },
    {
      "id": 4,
      "id_rol": 1,
      "id_empleado": 4,
      "correo": "Admin@gmail.com",
      "esta_activo": true,
      "empleado": {
        "id": 4,
        "nombre": "Daniel",
        "apellido_paterno": "Gonzalez",
        "apellido_materno": "Valdez",
        "fecha_nacimiento": "1990-01-15",
        "fecha_de_ingreso": "2026-01-07",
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
  ]
}
```

### **Notas importantes**
- Todos los parámetros son opcionales
- Se pueden combinar múltiples filtros en una sola consulta
- Los filtros por nombre y apellidos realizan búsquedas parciales
- El endpoint siempre retorna:
    - Total de registros encontrados
    - Arreglo de usuarios con sus relaciones
---