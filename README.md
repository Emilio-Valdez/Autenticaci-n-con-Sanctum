# Tienda Online Full-Stack (Proyecto Integrador)

Este proyecto es una SPA (Single Page Application) construida con Vue 3 y Laravel 11. Incluye autenticación por tokens, protección de rutas, manejo de estado global (carrito de compras) y subida de archivos multimedia.

## Requisitos Previos
- PHP 8.2+
- Composer
- Node.js y npm

## Instalación del Backend (Laravel)
1. Entrar a la carpeta `practica2-auth`.
2. Instalar dependencias: `composer install`.
3. Configurar entorno: Copiar `.env.example` a `.env`.
4. Configurar base de datos en `.env` (DB_CONNECTION=sqlite).
5. Ejecutar migraciones: `php artisan migrate:fresh`.
6. Generar enlace de almacenamiento: `php artisan storage:link`.
7. Levantar servidor: `php artisan serve`.

## Instalación del Frontend (Vue 3)
1. Entrar a la carpeta `practica2-frontend`.
2. Instalar dependencias: `npm install`.
3. Levantar servidor: `npm run dev`.

**Nota:** Para acceder al panel de administración, registrar un usuario con el correo `admin@admin.com`.