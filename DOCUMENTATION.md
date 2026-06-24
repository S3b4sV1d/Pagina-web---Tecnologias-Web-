# Documentación Técnica: Plataforma Trux-up

## 1. Descripción General
Trux-up es una plataforma de comercio electrónico moderna construida sobre el ecosistema Laravel. El sistema permite la gestión de catálogos de productos, carritos de compra persistentes, perfiles de usuario avanzados y un flujo de compra completo con generación de boletas electrónicas.

---

## 2. Arquitectura de Datos (Base de Datos)

### Tablas Principales y Relaciones
*   **Usuarios (`users`)**: Gestiona la autenticación y datos personales (DNI, teléfono).
*   **Categorías (`categorias`)**: Organización de productos con soporte para URLs amigables (`slug`).
*   **Productos (`productos`)**: Almacena información técnica, precios, stock y códigos únicos (`SKU`).
*   **Direcciones (`direcciones`)**: Sistema de gestión múltiple de direcciones por usuario, permitiendo marcar una como principal.
*   **Ventas (`ventas`)**: Registra la cabecera del pedido, incluyendo estado (enum: pendiente, pagado, enviado, completado, cancelado), método de pago y relación con la dirección de envío.
*   **Detalle de Ventas (`detalle_ventas`)**: Registro itemizado de productos comprados, cantidades y precios unitarios al momento de la venta.
*   **Carrito (`carritos`)**: Persistencia del carrito en base de datos para usuarios autenticados.

---

## 3. Componentes de Software

### Controladores Core
*   **`PageController`**: Gestiona las vistas principales y las APIs de perfil (direcciones, pedidos, actualización de datos).
*   **`CheckoutController`**: Procesa la lógica transaccional, valida el stock (simulado) y convierte el carrito en una venta real en la base de datos.
*   **`CarritoController`**: Maneja la lógica de adición y remoción de productos.

### Lógica de Frontend (Javascript + Vite)
*   **`profile.js`**: Módulo reactivo que gestiona:
    *   Carga asíncrona de pedidos recientes y direcciones.
    *   CRUD de direcciones mediante `fetch` API.
    *   Filtros dinámicos en el historial de compras.
    *   Generación de modales de detalle y enlaces a boletas.
*   **`alerts.js`**: Sistema global de notificaciones (Toast) y confirmaciones personalizadas.

---

## 4. Flujos Críticos

### Flujo de Compra (Checkout)
1.  El usuario selecciona productos (guardados en `localStorage` y sincronizados con el backend).
2.  En la vista de pago, se eligen datos de envío y método de pago.
3.  Al confirmar, el frontend envía un JSON al `CheckoutController`.
4.  Se inicia una **Transacción de BD** para asegurar la integridad.
5.  Se crea el registro en `ventas` y los registros vinculados en `detalle_ventas`.
6.  Se limpia el carrito y se redirige a confirmación.

### Generación de Boletas
*   Acceso desde el Historial o Detalles del Pedido.
*   Genera una vista optimizada para impresión con RUC, datos del cliente y desglose de IGV/Totales.

---

## 5. Guía de Desarrollo y Despliegue

### Requisitos
*   PHP 8.1+
*   Composer
*   Node.js & NPM
*   MySQL 8.0

### Instalación Rápida
```bash
# 1. Instalar dependencias
composer install
npm install

# 2. Configurar entorno
cp .env.example .env
php artisan key:generate

# 3. Migrar y Poblar Base de Datos
php artisan migrate:fresh --seed

# 4. Ejecutar Servidores
php artisan serve
npm run dev
```

---

## 6. Convenciones de Diseño
*   **Estilos**: Vanilla CSS con variables personalizadas (`--trux-primary`, `--bg-card`).
*   **Iconografía**: FontAwesome 6.
*   **Frontend**: Uso de Blade para estructura y AJAX (Fetch API) para interactividad sin recarga de página.
