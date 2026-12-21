import tailwindcss from '@tailwindcss/vite';
import { defineConfig } from 'vite';

// Builds the scripts and stylesheet to fixed paths under public/, which the
// service provider publishes to public/vendor/firefly and the layout
// references with plain asset() tags.
export default defineConfig({
    plugins: [tailwindcss()],
    // public/ is the build output, not a directory of static files to copy.
    publicDir: false,
    build: {
        outDir: 'public',
        emptyOutDir: false,
        cssCodeSplit: false,
        // The assets are loaded with plain <script> and <link> tags.
        modulePreload: false,
        rollupOptions: {
            input: {
                app: 'resources/js/app.js',
                emojis: 'resources/js/emojis.js',
            },
            output: {
                entryFileNames: 'js/[name].js',
                assetFileNames: (asset) => asset.names?.some((n) => n.endsWith('.css')) ? 'css/app.css' : 'assets/[name][extname]',
            },
        },
    },
});
