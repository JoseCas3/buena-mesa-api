# Buena Mesa API

API RESTful para gestionar el menú del restaurante **"La Buena Mesa"**, construida con Laravel y PostgreSQL. Permite realizar operaciones CRUD sobre los platillos del menú y filtrarlos por categoría.

## Funcionalidades

- CRUD completo de platillos (`menu_items`).
- Filtrado de platillos por categoría.
- Respuestas en formato JSON con códigos de estado HTTP correctos (200, 201, 204).
- Validación de datos mediante Form Requests personalizados.
- Datos iniciales de prueba mediante seeders.

## Requisitos

- PHP >= 8.3
- Composer
- PostgreSQL (local o vía Docker)
- Node.js (opcional, solo para assets)

## Instalación y configuración local

1. **Clonar el repositorio**

   ```bash
   git clone https://github.com/tu-usuario/buena-mesa-api.git
   cd buena-mesa-api
   ```

2. **Instalar dependencias**

   ```bash
   composer install
   ```

3. **Configurar variables de entorno**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Edita el archivo `.env` y configura tu conexión a PostgreSQL:

   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=buena_mesa_db
   DB_USERNAME=postgres
   DB_PASSWORD=tu_password
   ```

   Crea la base de datos en PostgreSQL:

   ```sql
   CREATE DATABASE buena_mesa_db;
   ```

4. **Ejecutar migraciones y seeders**

   ```bash
   php artisan migrate --seed
   ```

   Este comando crea las tablas y puebla la base de datos con los platillos de prueba.

5. **Levantar el servidor**

   ```bash
   php artisan serve
   ```

   La API quedará disponible en `http://localhost:8000/api`.

## Endpoints de la API

| Método | URI                                        | Acción                              | Códigos de respuesta |
|--------|--------------------------------------------|-------------------------------------|----------------------|
| GET    | `/api/menu-items`                          | Lista todos los platillos           | 200                  |
| POST   | `/api/menu-items`                          | Crea un nuevo platillo              | 201, 422             |
| GET    | `/api/menu-items/{id}`                     | Muestra un platillo específico      | 200, 404             |
| PUT    | `/api/menu-items/{id}`                     | Actualiza un platillo               | 200, 422, 404        |
| DELETE | `/api/menu-items/{id}`                     | Elimina un platillo                 | 204, 404             |
| GET    | `/api/menu-items/category/{category}`      | Lista platillos por categoría       | 200                  |

### Ejemplos

**Listar todos los platillos**

```bash
curl http://localhost:8000/api/menu-items
```

**Crear un platillo**

```bash
curl -X POST http://localhost:8000/api/menu-items \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Hamburguesa Clásica",
    "description": "Carne 100% de res con queso cheddar y lechuga.",
    "price": 15.00,
    "category": "Platos Fuertes",
    "is_available": true
  }'
```

**Filtrar por categoría**

```bash
curl http://localhost:8000/api/menu-items/category/Postres
```

**Actualizar un platillo**

```bash
curl -X PUT http://localhost:8000/api/menu-items/1 \
  -H "Content-Type: application/json" \
  -d '{"price": 13.50}'
```

**Eliminar un platillo**

```bash
curl -X DELETE http://localhost:8000/api/menu-items/1
```

### Códigos de estado HTTP

- `200 OK`: Petición exitosa.
- `201 Created`: Recurso creado correctamente.
- `204 No Content`: Recurso eliminado (sin cuerpo en la respuesta).
- `404 Not Found`: Recurso no encontrado.
- `422 Unprocessable Entity`: Error de validación de datos.

## Estructura del proyecto

```
app/
├── Http/
│   ├── Controllers/Api/MenuItemController.php   # Controlador de la API
│   └── Requests/                                # Form Requests de validación
├── Models/MenuItem.php                          # Modelo Eloquent
database/
├── migrations/                                  # Esquema de la base de datos
└── seeders/                                     # Datos de prueba
routes/api.php                                   # Rutas de la API
```

## Tecnologías

- [Laravel](https://laravel.com)
- PostgreSQL
- Eloquent ORM
- Laravel Sanctum

## Licencia

Este proyecto está bajo la licencia MIT.
