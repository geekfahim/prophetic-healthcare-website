import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/admin/admin.js', 'resources/admin/survey-leads.js'],
            buildDirectory: 'build/admin',
            refresh: ['resources/views/admin/**', 'lang/*/admin.php'],
        }),
    ],
});
