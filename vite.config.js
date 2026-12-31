import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';
import { resolve } from 'path';

export default defineConfig({
  plugins: [vue()],
  resolve: {
    alias: {
      '@': resolve(__dirname, 'resources/js'),
      '$': resolve(__dirname, 'resources/js'),
    },
  },
  build: {
    manifest: true,
    outDir: 'public/build',
    emptyOutDir: true,
    rollupOptions: {
      input: {
        main: resolve(__dirname, 'resources/js/app.js'),
      },
    },
  },
  publicDir: null,
  server: {
    hmr: false,
  },
});
