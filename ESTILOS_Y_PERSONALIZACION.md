# Guía de Estilos: Bootstrap vs. Custom CSS (Trux-up)

Esta documentación explica la filosofía de diseño detrás del proyecto **Trux-up** y por qué el uso de un archivo `estilos.css` es fundamental, incluso utilizando un framework potente como **Bootstrap 5**.

---

## 1. La Filosofía: Cimientos vs. Identidad

En el desarrollo web profesional, dividimos las responsabilidades de diseño de la siguiente manera:

*   **Bootstrap (Los Cimientos):** Lo usamos para la rejilla (Grid), la respuesta móvil básica, el manejo de formularios estándar y la estructura de componentes como modales o dropdowns. Nos ahorra miles de líneas de código en "layout".
*   **Custom CSS (La Identidad):** Lo usamos para diferenciar a Trux-up de cualquier otra página "genérica". Es donde reside el **branding**, la psicología del color y la experiencia de usuario (UX) única.

---

## 2. ¿Por qué no usar solo Bootstrap?

### A. Limitación Estética
Si usáramos solo las clases de Bootstrap (ej: `btn-primary`, `bg-light`), la página tendría el color azul estándar de Bootstrap y fondos grises planos. El proyecto Trux-up requiere un nivel **Premium** que Bootstrap por sí solo no ofrece.

### B. Funcionalidades Modernas (UI/UX)
Bootstrap no incluye por defecto efectos modernos como:
*   **Glassmorphism:** El efecto de desenfoque y transparencia en el encabezado.
*   **Gradientes Dinámicos:** Los botones con transiciones de color Rose/Blue.
*   **Micro-interacciones:** Los efectos de elevación (`transform: translateY`) y cambio de color suave en las tarjetas.

---

## 3. Ejemplos Aplicados en Trux-up

En el archivo `resources/css/estilos.css` hemos implementado soluciones que Bootstrap no cubre:

### Ejemplo 1: El Sistema de Temas (Dark Mode)
Bootstrap 5 tiene soporte básico para dark mode, pero en Trux-up usamos **Variables CSS (`:root`)** para tener un control total:
```css
/* Esto permite que TODA la página cambie de color suavemente */
[data-theme="dark"] {
  --bg-color: #020617;
  --bg-card: #0f172a;
}
```

### Ejemplo 2: Efectos de Cristal (Glassmorphism)
El encabezado usa `backdrop-filter`, algo que requiere CSS personalizado para lograr ese look moderno:
```css
.navbar-truxup {
  background: rgba(59, 130, 246, 0.9) !important;
  backdrop-filter: blur(10px); /* Efecto premium */
}
```

### Ejemplo 3: Tarjetas de Categoría Personalizadas
Hemos creado clases únicas como `.categoria-card` que manejan estados de "hover" específicos:
```css
.categoria-card:hover {
  transform: translateY(-8px);
  border-color: var(--trux-primary);
}
```

---

## 4. Mejores Prácticas en el Proyecto

1.  **Variables Primero:** Siempre que necesites un color, usa las variables definidas en la parte superior de `estilos.css` (ej: `var(--trux-primary)`). Esto garantiza que si cambias el color de la marca, se actualice en todo el sitio.
2.  **Sobreescritura Limpia:** Cuando Bootstrap no te da el espacio exacto, usa el CSS personalizado. Ejemplo: `padding-top: 70px;` en el body para acomodar el header fijo.
3.  **No repetir:** Si Bootstrap ya tiene una clase de utilidad (como `d-flex` o `text-center`), úsala. No crees clases nuevas para cosas que el framework ya resuelve.

---

## Conclusión
Bootstrap nos da la **velocidad** y el CSS propio nos da la **calidad**. Mantener el archivo `estilos.css` organizado permite que Trux-up sea un proyecto escalable, fácil de mantener y visualmente superior a la competencia.
