import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                // Tipografías principales del manual (docs/lineamientos.md §3).
                bunny('Montserrat', {
                    weights: [500, 600, 700],
                    preload: [{ weight: 700 }],
                }),
                bunny('Roboto', {
                    weights: [400, 500, 600, 700],
                    preload: [{ weight: 400 }],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
