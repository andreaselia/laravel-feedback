import tailwindcss from '@tailwindcss/vite';
import { defineConfig } from 'vite';

// Builds the widget and stylesheet to fixed paths under public/, which the
// service provider publishes to public/vendor/feedback and the Blade
// directives reference directly.
export default defineConfig({
    plugins: [tailwindcss()],
    // public/ is the build output, not a directory of static files to copy.
    publicDir: false,
    resolve: {
        alias: {
            // The widget uses an inline template, so it needs the build that
            // includes the template compiler.
            vue: 'vue/dist/vue.esm-bundler.js',
        },
    },
    define: {
        __VUE_OPTIONS_API__: 'true',
        __VUE_PROD_DEVTOOLS__: 'false',
        __VUE_PROD_HYDRATION_MISMATCH_DETAILS__: 'false',
    },
    build: {
        outDir: 'public',
        // The assets are loaded with plain <script> and <link> tags.
        modulePreload: false,
        emptyOutDir: false,
        cssCodeSplit: false,
        rollupOptions: {
            input: {
                app: 'resources/js/app.js',
            },
            output: {
                entryFileNames: 'js/[name].js',
                assetFileNames: (asset) => asset.names?.some((n) => n.endsWith('.css')) ? 'css/app.css' : 'assets/[name][extname]',
            },
        },
    },
});
