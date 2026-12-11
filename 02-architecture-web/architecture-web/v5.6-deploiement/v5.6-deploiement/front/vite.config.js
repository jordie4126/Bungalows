import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
  plugins: [vue()],

  // Développement (npm run dev) : inchangé, le proxy transmet /api au serveur PHP
  server: {
    port: 5173,
    proxy: {
      '/api': 'http://localhost:8000'
    }
  },

  // Production (npm run build) : le résultat est écrit directement
  // dans la racine web du serveur PHP. Le contenu de front/public/
  // (.htaccess, api.php) y est copié tel quel.
  build: {
    outDir: '../serveur/public',
    emptyOutDir: true
  }
})
