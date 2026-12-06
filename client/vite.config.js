import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'
import path from 'path'

const phpAppPath = process.env.VITE_PHP_APP_PATH || '/Ace-Beralde-PHP-Portfolio'

export default defineConfig(({ command }) => ({
  base: command === 'build' ? './' : '/',
  plugins: [react()],
  define: {
    __PHP_APP_BASE__: JSON.stringify(`${phpAppPath.replace(/\/+$/, '')}/`),
  },
  resolve: {
    alias: {
      '@': path.resolve(__dirname, './src'),
    },
  },
  server: {
    port: 5173,
    proxy: {
      '/api': {
        target: 'http://localhost',
        changeOrigin: true,
        rewrite: (path) => `${phpAppPath}${path}`,
      },
      '/portfolio-assets': {
        target: 'http://localhost',
        changeOrigin: true,
        rewrite: (path) => `${phpAppPath}${path.replace(/^\/portfolio-assets/, '')}`,
      },
    },
  },
}))
