import { defineConfig } from 'vite';
import { resolve } from 'path';

export default defineConfig({
  root: '.',

  build: {
    outDir: 'assets',
    assetsDir: '',
    emptyOutDir: false,
    manifest: true,

    rollupOptions: {
      input: {
        main: resolve(import.meta.dirname, 'src/js/main.js'),
        style: resolve(import.meta.dirname, 'src/css/main.css')
      }
    }
  }
});