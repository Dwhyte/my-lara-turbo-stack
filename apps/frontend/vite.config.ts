import tailwindcss from '@tailwindcss/vite'
import vue from '@vitejs/plugin-vue'
import { existsSync, readFileSync } from 'node:fs'
import { resolve } from 'node:path'
import { defineConfig } from 'vite'
import vuetify from 'vite-plugin-vuetify'
import VueRouter from 'vue-router/vite'

const isDev = process.env.NODE_ENV === 'development'
const certPath = resolve(__dirname, 'certs/cert.pem')
const keyPath = resolve(__dirname, 'certs/key.pem')

const httpsConfig =
  isDev && existsSync(certPath) && existsSync(keyPath)
    ? {
        key: readFileSync(keyPath),
        cert: readFileSync(certPath),
      }
    : undefined

export default defineConfig(({ command }) => ({
  plugins: [
    VueRouter({
      dts: command === 'build' ? 'src/route-map.d.ts' : false,
    }),
    vue(),
    vuetify({
      autoImport: true,
      styles: 'sass',
    }),
    tailwindcss(),
  ],
  resolve: {
    alias: {
      '@': resolve(__dirname, './src'),
      '~': resolve(__dirname, './src'),
    },
  },
  server: {
    https: httpsConfig,
    port: 5173,
    strictPort: true,
    host: true,
    hmr: {
      protocol: httpsConfig ? 'wss' : 'ws',
    },
    watch: {
      ignored: ['**/node_modules/**', '**/.git/**', '**/dist/**', '**/route-map.d.ts'],
    },
  },
  optimizeDeps: {
    include: ['vue', 'vue-router', 'pinia', 'vuetify', '@apollo/client', '@vue/apollo-composable'],
  },
  preview: {
    port: 4173,
  },
}))
