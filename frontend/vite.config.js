import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

export default defineConfig({
  plugins: [react()],
  server: {
    port: 3000,
    proxy: {
      '/pages': {
        target: 'http://localhost/custom_shop',
        changeOrigin: true,
        rewrite: (path) => path.replace(/^\/pages/, '/pages')
      },
      '/api': {
        target: 'http://localhost/custom_shop',
        changeOrigin: true
      },
      '/images': {
        target: 'http://localhost/custom_shop',
        changeOrigin: true
      }
    }
  }
})
