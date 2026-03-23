# OniroShop

Tienda online de camisetas desarrollada con Laravel 12. Permite gestionar el catálogo de productos (crear, editar y eliminar) con soporte para imágenes y paginación.

## Tecnologías

- **PHP** 8.2+
- **Laravel** 12
- **Bootstrap** 5.3
- **SQLite** (base de datos por defecto)
- **Vite** (bundler de assets)

## Requisitos

- PHP 8.2 o superior
- Composer
- Node.js y npm

## Instalación

1. Clona el repositorio:

```bash
git clone <url-del-repositorio>
cd OniroShop2
```

2. Instala las dependencias y configura el entorno con un solo comando:

```bash
composer run setup
```

Este comando ejecuta automáticamente:
- `composer install`
- Copia `.env.example` a `.env`
- Genera la clave de la aplicación
- Ejecuta las migraciones
- `npm install` y `npm run build`

3. Crea el enlace simbólico para el almacenamiento de imágenes:

```bash
php artisan storage:link
```

## Uso en desarrollo

```bash
composer run dev
```

Arranca en paralelo el servidor Laravel, la cola, los logs (Pail) y Vite.

La aplicación estará disponible en `http://localhost:8000`.

## Estructura principal

```
app/
├── Http/Controllers/
│   └── ProductoController.php   # CRUD de productos
└── Models/
    └── Producto.php             # Modelo Eloquent

database/
├── migrations/                  # Esquema de la tabla productos
└── factories/
    └── ProductoFactory.php      # Factory para datos de prueba

resources/views/productos/
└── index.blade.php              # Vista principal con modales de crear/editar

routes/
└── web.php                      # Rutas de la aplicación
```

## Rutas

| Método | URL | Descripción |
|--------|-----|-------------|
| GET | `/productos` | Listado paginado de productos |
| POST | `/productos` | Crear producto |
| PUT | `/productos/{id}` | Actualizar producto |
| DELETE | `/productos/{id}` | Eliminar producto |

## Funcionalidades

- Listado de productos con paginación (10 por página)
- Crear producto con nombre, descripción, precio, stock e imagen
- Editar producto desde un modal sin recargar la página
- Eliminar producto con confirmación via fetch (sin recarga)
- Al actualizar la imagen, la anterior se elimina automáticamente del disco
- Imagen de placeholder cuando el producto no tiene imagen

## Tests

```bash
composer run test
```

## Autor

Yassin — DAW

## Licencia

Este proyecto está bajo la licencia **CC BY 4.0** — puedes usarlo y modificarlo siempre que des crédito al autor original. Ver [LICENSE](LICENSE) para más detalles.
