import { defineConfig } from 'vite';

export default defineConfig({
    build: {
        rollupOptions: {
            input: {
                'app.css': 'resources/css/app.css',
                'app.js': 'resources/js/app.js',
            },
        },
        outDir: 'public/build',
        manifest: true,
        sourcemap: false, // Désactiver complètement les source maps
    },
    css: {
        devSourcemap: false, // Désactiver les source maps CSS en dev
    },
    esbuild: {
        sourcemap: false, // Désactiver les source maps esbuild
    },
    server: {
        host: '0.0.0.0',
        port: 5173,
        hmr: {
            host: 'localhost',
            port: 5173,
        },
        allowedHosts: ['localhost', '127.0.0.1'],
        cors: {
            origin: true, // Accepter toutes les origines en développement
            credentials: true,
        },
        headers: {
            'Access-Control-Allow-Origin': '*',
            'Access-Control-Allow-Methods': 'GET, POST, PUT, DELETE, PATCH, OPTIONS',
            'Access-Control-Allow-Headers': 'X-Requested-With, Content-Type, Authorization',
        },
        watch: {
            usePolling: true,
            include: [
                'resources/**/*',
                'routes/**/*',
                'app/**/*',
            ],
        },
    },
    plugins: [
        {
            name: 'blade',
            handleHotUpdate({ file, server }) {
                if (file.endsWith('.blade.php')) {
                    server.ws.send({
                        type: 'full-reload',
                        path: '*',
                    });
                }
            },
        },
    ],
});
