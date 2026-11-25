import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';
import tailwindcss from '@tailwindcss/postcss';

const __dirname = path.dirname(fileURLToPath(import.meta.url));

export default defineConfig({
    root: __dirname,
    plugins: [
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    css: {
        postcss: {
            plugins: [tailwindcss()],
        },
    },
    build: {
        outDir: path.resolve(__dirname, 'Resources/dist'),
        emptyOutDir: true,
        cssCodeSplit: false,
        rollupOptions: {
            input: path.resolve(__dirname, 'Resources/js/app.js'),
            output: {
                entryFileNames: 'visual-builder.js',
                chunkFileNames: 'visual-builder-[name].js',
                assetFileNames: (assetInfo) => {
                    if (assetInfo.name && assetInfo.name.endsWith('.css')) {
                        return 'visual-builder.css';
                    }
                    return 'assets/[name][extname]';
                },
            },
        },
    },
});
