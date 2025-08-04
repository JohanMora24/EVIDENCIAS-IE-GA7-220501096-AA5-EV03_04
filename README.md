# Kabod Clientes

API mínima en Laravel para registrar y hacer login de clientes.

## Configuración

1. Copiar `.env.example` a `.env` y editar:
   ```env
   APP_KEY= (generar con `php artisan key:generate`)
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kabod_muebles
   DB_USERNAME=root
   DB_PASSWORD=

   SESSION_DRIVER=file
   CACHE_STORE=file

2. Instalar dependencias:
composer install

4. Generar clave:
php artisan key:generate

5.Levantar el servidor:
php artisan serve


