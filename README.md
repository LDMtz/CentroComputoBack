# Back-End-Centro-de-computo-
Codigo Back end del centro de computo en el framework de laravel 

## Pasos para levantar proyecto localmente

### 1. Clonar el repositorio
Desde GitLab
```bash
git clone https://gitlab.pero.mx/fic-5-4-2025/equipo-1/controlcentrocomputo-web-y-apis.git
```

### 2. Nos vamos a la rama develop
```bash
git checkout develop
```
> ***NOTA:*** La rama `main` representa la versión estable, mientras que `develop` contiene los cambios más recientes.

### 3. Instalar dependencias de PHP/Laravel
```bash
composer install
```

### 4. Archivo `.env` .
Por motivos de seguridad, el archivo `.env` no se encuentra versionado. Coloca en la raíz del proyecto el archivo `.env.example` previamente compartido en el grupo y renombralo a `.env`.

### 5. Generar la Key
```bash
php artisan key:generate
```

### 6. Configurar variables de entorno en `.env` para conexión a la base de datos.

Ya que se utiliza PostgreSQL, es necesario configurar las siguientes variables de entorno:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=tunombredebd
DB_USERNAME=tuusuario
DB_PASSWORD=tucontrasena
```

> ***NOTA:*** La BD debió haberse creado previamente en el gestor de BD de su preferencia.

### 7. Ejecutar migraciones
```bash
php artisan migrate
```

### 8. Levantar el servidor local
```bash
php artisan serve
```

## Exponer la API en la red local para pruebas

### 1. Obtener tu IP local:
En windows, en la terminal:
```bash
ipconfig
```

Ubicamos la `Dirección IPv4`:
```bash
Dirección IPv4. . . . . . . . . . . . . . : 192.168.100.??
```

### 2. Modificar el `.env`
En la variable de entorno `APP_URL` sustituir por:
```
APP_URL=http://192.168.100.??:8000
```

> ***NOTA:*** Sustituir los `??` por el número real.

### 3. Levantamos el servidor de artisan con:
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

### 4. Test
Desde otro dispositivo hacer una consulta a un endpoint de la API:
```
POST -> http://192.168.100.??:8000/api/usuarios/
```
> ***NOTA:*** Sustituir los `??` por el número real.

En el body:
```json
{
    "id_rol": 1,
    "correo": "p@example.com",
    "contrasena": "secreto123",

    "nombre": "Manuel",
    "apellido_paterno": "Noriega",
    "apellido_materno": "Martinez",
    "fecha_nacimiento": "1990-01-15",
    "telefono": "1234567890"
}
```

Deberias ver:
`Status: 201`
```json
{
  "mensaje": "Usuario y empleado creados correctamente",
  "usuario": {
    "id_rol": 1,
    "id_empleado": 1,
    "correo": "p@example.com",
    "id": 1
  },
  "empleado": {
    "nombre": "Manuel",
    "apellido_paterno": "Noriega",
    "apellido_materno": "Martinez",
    "fecha_nacimiento": "1990-01-15",
    "fecha_de_ingreso": "2025-11-03",
    "telefono": "1234567890",
    "url_foto": null,
    "id": 1
  }
}
```