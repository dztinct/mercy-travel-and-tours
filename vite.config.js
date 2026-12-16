import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/css/filament/admin.css'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        fs: {
            strict: true,
            deny: [
                '.env',
                '.env.*',
                '*.{crt,pem,key,p12,pfx,cer,der}',
                '.npmrc',
                '.yarnrc.yml',
                '**/.git/**',
                '**/docs/**',
            ],
        },
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
