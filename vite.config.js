import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/sidebar.css',
                'resources/js/dashboard.css',
                'resources/css/topbar.css',
                'resources/js/app.js',
                'resources/js/index.css'
            ],
            refresh: true,
        }),
    ],
});
