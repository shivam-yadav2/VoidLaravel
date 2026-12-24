import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

// The built files in public/build are committed, so the server needs no Node.
// After changing anything in resources/css or resources/js, run `npm run build`.
export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/site.css', 'resources/js/site.js', 'resources/js/home.js'],
            refresh: true,
        }),
    ],
    // three.js alone is about 600 kB (160 kB sent); it is only fetched on the home page.
    build: { chunkSizeWarningLimit: 700 },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
