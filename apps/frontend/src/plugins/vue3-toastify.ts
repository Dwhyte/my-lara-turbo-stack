import { App } from 'vue'
import Vue3Toastify from 'vue3-toastify'
import 'vue3-toastify/dist/index.css'
// Note: toastify-overrides.css is loaded via nuxt.config.ts to ensure proper load order

const vue3Toastify = {
  install: (app: App) => {
    app.use(Vue3Toastify, {
      autoClose: 3000,
      transition: 'slide',
      dangerouslyHTMLString: true,
      position: 'bottom-center',
    })
  },
}

export default vue3Toastify
