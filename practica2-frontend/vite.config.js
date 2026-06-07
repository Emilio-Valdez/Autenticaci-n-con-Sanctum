import { fileURLToPath, URL } from 'node:url'
import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import vueDevTools from 'vite-plugin-vue-devtools'

// https://vite.dev/config/
export default defineConfig({
  plugins: [
    vue(),
    vueDevTools(), // Mantenemos tus DevTools intactas para seguir depurando
  ],
  resolve: {
    alias: {
      '@': fileURLToPath(new URL('./src', import.meta.url))
    },
  },
  
  // 🧪 NUEVA CONFIGURACIÓN DE TESTING [cite: 629-632]
  test: {
    environment: 'jsdom', // Simula un navegador invisible para que Vitest pueda "dibujar" tus componentes Vue
    globals: true,        // Permite usar palabras como 'describe', 'it', 'expect' sin tener que importarlas en cada archivo
  }
})