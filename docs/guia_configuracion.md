# Guía de Configuración Inicial: Trux-up

Esta guía detalla los pasos necesarios para desplegar el proyecto en un nuevo equipo de desarrollo.

## 1. Requisitos Previos
Asegúrate de tener instalados los siguientes componentes:
*   **XAMPP** (con PHP 8.1 o superior).
*   **Composer** (gestor de dependencias de PHP).
*   **Node.js y npm** (para la gestión de activos con Vite).
*   **Git** (opcional, para control de versiones).

## 2. Instalación Paso a Paso

1.  **Desempacar el Proyecto**: 
    Extrae el contenido del ZIP en la carpeta `C:\xampp\htdocs\Trux-up` (o el nombre que prefieras dentro de htdocs).
2.  **Instalar Dependencias de PHP**:
    Abre una terminal en la raíz del proyecto y ejecuta:
    ```bash
    composer install
    ```
3.  **Instalar Dependencias de JS**:
    En la misma terminal, ejecuta:
    ```bash
    npm install
    ```
4.  **Configurar Variables de Entorno**:
    *   Copia el archivo `.env.example` y renombralo a `.env`.
    *   Genera la clave de aplicación:
        ```bash
        php artisan key:generate
        ```
    *   Configura la base de datos en el archivo `.env`:
        ```env
        DB_CONNECTION=mysql
        DB_HOST=127.0.0.1
        DB_PORT=3306
        DB_DATABASE=nombre_de_tu_bd
        DB_USERNAME=root
        DB_PASSWORD=
        ```
5. **Configuración de Base de Datos**:
    Crea la base de datos en `phpMyAdmin` con el nombre que definiste en el `.env`. Luego, ejecuta las migraciones y **carga los datos iniciales (Seeders)**:
    ```bash
    php artisan migrate --seed
    ```
    *O, si ya migraste:* `php artisan db:seed`

## 3. Ejecución del Proyecto

Para que el proyecto funcione correctamente (especialmente los estilos y scripts), debes tener dos procesos corriendo:

1.  **Servidor PHP (XAMPP)**: Asegúrate de que Apache y MySQL estén iniciados en el panel de XAMPP.
2.  **Compilador de Activos (Vite)**: Ejecuta el siguiente comando en la terminal del proyecto:
    ```bash
    npm run dev
    ```

Accede al proyecto desde tu navegador: `http://127.0.0.1:8000`

---
> [!IMPORTANT]
> Si el proyecto no carga las imágenes correctamente, asegúrate de que la variable `APP_URL` en tu `.env` coincida con la URL de tu navegador (ej: `http://127.0.0.1:8000`).
