import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/estilos.css',
                'resources/css/accessibility.css',
                'resources/js/app.js',
                'resources/js/admin.js',
                'resources/js/products.js',
                'resources/js/filters.js',
                'resources/js/profile.js',
                'resources/js/ratings.js'
            ],
            refresh: true,
        }),
    ],
});
