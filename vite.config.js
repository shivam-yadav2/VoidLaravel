import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

// The built files in public/build are committed, so the server needs no Node.
// After changing anything in resources/css or resources/js, run `npm run build`.
export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/site.css', ...['site', 'home', 'services', 'solaros', 'about', 'journal', 'read', 'contact'].map((page) => `resources/js/${page}.js`)],
            refresh: true,
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
