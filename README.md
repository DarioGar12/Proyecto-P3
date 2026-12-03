# Proyecto P3

Aplicación Laravel para administrar un catálogo de productos y las solicitudes de los clientes. Incluye acceso por roles, persistencia con SQLite y datos de demostración.

## Requisitos

- PHP 8.3 o superior con las extensiones requeridas por Laravel y PDO SQLite.
- Composer.
- Node.js y npm.

## Instalación desde un clon

Desde la carpeta del proyecto, ejecuta:

```bash
composer run setup
```

El comando instala las dependencias, crea `.env` si no existe, genera la clave de la aplicación, ejecuta las migraciones y los seeders, e instala y compila los recursos frontend.

Después, inicia Laravel:

```bash
php artisan serve
```

Abre la URL que muestra Artisan. Para trabajar en los recursos frontend mientras desarrollas, ejecuta `npm run dev` en otra terminal.

## Cuentas de demostración

El seeder crea estas cuentas locales:

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Administrador | `admin@demo.test` | `Admin12345` |
| Cliente | `cliente@demo.test` | `Cliente12345` |

Son credenciales públicas únicamente para desarrollo y evaluación local. No las uses en producción; cambia o elimina estas cuentas antes de desplegar.

Para volver a cargar los datos de demostración en una base ya migrada:

```bash
php artisan db:seed
```

## Pruebas

```bash
php artisan test --compact
```
