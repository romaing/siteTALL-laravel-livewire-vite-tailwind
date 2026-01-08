import { defineConfig } from 'vite';

export default defineConfig({
    root: 'backend/resources',
    build: {
        outDir: '../../../public/build',
        emptyOutDir: true,
        manifest: true,
        rollupOptions: {
            input: {
                'app.css': 'css/app.css',
                'app.js': 'js/app.js',
            },
        },
    },
    server: {
        host: '0.0.0.0',
        port: 5173,
        hmr: {
            host: 'localhost',
            port: 5173,
        },
    },
});