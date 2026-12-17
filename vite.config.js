import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import tailwindcss from '@tailwindcss/vite'
import react from '@vitejs/plugin-react'
import path from 'node:path'

export default defineConfig({
  plugins: [
    laravel({
      // Dua entri terpisah: Blade/Livewire (app) dan Inertia Pelaporan (ADR 0001)
      input: [
        'resources/css/app.css',
        'resources/js/app.js',
        'resources/css/pelaporan.css',
        'resources/js/pelaporan/app.jsx',
      ],
      refresh: true,
    }),
    tailwindcss(),
    react(),
  ],
  resolve: {
    alias: {
      '@': path.resolve(__dirname, 'resources/js/pelaporan'),
    },
  },
})
