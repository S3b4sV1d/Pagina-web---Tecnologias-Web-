# Arquitectura de Datos e Interacción JS-Backend

Este documento sirve de guía para el equipo de desarrollo encargado de finalizar el backend (Modelos, Migraciones y Controladores).

## 1. Esquema de Base de Datos Planeado

Se recomiendan las siguientes tablas para completar la funcionalidad del e-commerce:

### Tabla: `productos`
*   `id`: Primary Key.
*   `nombre`: String.
*   `descripcion`: Text.
*   `precio`: Decimal(10,2).
*   `stock`: Integer.
*   `imagen`: String (Solo nombre del archivo, ej: `nike.png`).
*   `categoria_id`: Foreign Key a `categorias`.

### Tabla: `categorias`
*   `id`: Primary Key.
*   `nombre`: String (ej: `Ropa`, `Electrónica`).

### Tabla: `pedidos` (Orders)
*   `id`: Primary Key.
*   `order_number`: String (Unique, ej: `PED-2026-001`).
*   `user_id`: Foreign Key a `users`.
*   `total`: Decimal(10,2).
*   `status`: Enum (`pending`, `processing`, `shipped`, `delivered`, `cancelled`).
*   `direccion_id`: Foreign Key a `direcciones`.

### Tabla: `pedido_detalles` (Order Items)
*   `id`: Primary Key.
*   `pedido_id`: Foreign Key a `pedidos`.
*   `producto_id`: Foreign Key a `productos`.
*   `cantidad`: Integer.
*   `precio_unitario`: Decimal(10,2).

## 2. Interacción JavaScript ↔ Backend

El front-end utiliza **Vanilla JS** y la API de Fetch para comunicarse con Laravel.

### Flujo General
1.  **Petición**: El JS solicita datos a una ruta definida en `routes/web.php` (ej: `/api/admin/products`).
2.  **Controlador**: El `AdminController` o `ProductoController` consulta a Eloquent y devuelve un **JSON**.
3.  **Renderizado**: El JS recibe el JSON y utiliza `template strings` para inyectar el HTML dinámicamente.

### Endpoints Clave Implementados
*   `GET /api/admin/products/{id}`: Devuelve los datos de un solo producto para llenar el formulario de edición.
*   `GET /api/admin/orders/{id}`: Devuelve el pedido junto con sus `pedido_detalles` para el modal de vista rápida.
*   `POST /api/admin/add-product`: Recibe un `FormData`. Si incluye un `id`, el controlador debe actualizar el producto existente; de lo contrario, crear uno nuevo.
*   `DELETE /api/admin/products/{id}`: Elimina el registro del producto.

## 3. Consideraciones para el Equipo de Backend

*   **Rutas Base**: El JS utiliza `window.BASE_URL`. Asegúrense de que las rutas en Laravel coincidan exactamente con las llamadas en `admin.js` y `products.js`.
*   **Imágenes**: El backend debe gestionar la subida de imágenes a `public/img/{Categoria}/`. El JS espera que la respuesta de la API ya incluya la ruta relativa construida.
*   **Seguridad CSRF**: Todas las peticiones `POST`, `PUT` o `DELETE` desde JS incluyen el token CSRF en los headers. No es necesario deshabilitar el middleware de protección.

## 4. Prompt de Contexto para Desarrolladores / IA
Si necesitas ayuda para generar código compatible con esta estructura, puedes usar el siguiente prompt:

> "Estoy trabajando en un proyecto Laravel MVC con un front-end desacoplado en Vanilla JS. La arquitectura utiliza Blade para la estructura base y módulos JS (`resources/js/*.js`) para la interactividad. Los activos se gestionan con Vite. El sistema de rutas API está en `web.php` y responde en JSON. Las imágenes se sirven desde `public/img/{Categoria}/{nombre_archivo}.png`. Necesito implementar [INSERTAR FUNCIONALIDAD] siguiendo este patrón: el controlador debe devolver JSON, y el JS debe encargarse de la manipulación del DOM y el feedback visual mediante Toasts."

---
> [!TIP]
> Para la tabla de pedidos, se recomienda usar el método `with(['detalles.producto'])` en Eloquent para devolver toda la información necesaria en una sola petición JSON.
