# Inventario de productos

Requiere PHP 8.3 o superior con `pdo_mysql`, Composer y un servidor MySQL.

Desde esta carpeta, instala las dependencias y crea el archivo de configuración.

```powershell
composer install
if (!(Test-Path .env)) {
    Copy-Item .env.example .env
    php artisan key:generate
}
```

En MySQL, crea la base de datos `inventario` con `CREATE DATABASE inventario CHARACTER SET utf8mb4;`. En `.env`, ajusta `DB_HOST`, `DB_PORT`, `DB_USERNAME` y `DB_PASSWORD` según tu instalación. Si ya tienes un archivo `.env`, edítalo y configura `DB_CONNECTION=mysql` y `DB_DATABASE=inventario`.

```powershell
php artisan migrate --seed
php artisan serve
```

Abre `http://127.0.0.1:8000/login` e inicia sesión con el usuario `admin` y la contraseña de práctica `12345678`.
Desde el inicio puedes consultar, crear, editar y eliminar registros en `/productos`.

## Datos de prueba

- **Migración.** Crea `productos` con código único, nombre, precio de dos decimales, existencias y marcas de tiempo.
- **Factory.** Genera códigos distintos, nombres ficticios, precios positivos y existencias enteras.
- **Seeders.** `DatabaseSeeder` ejecuta `UsuarioDemoSeeder`, que crea o actualiza el usuario de práctica con contraseña almacenada como hash, y `ProductoSeeder`, que inserta diez registros de la factory si la tabla está vacía.
