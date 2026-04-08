// Mute Apollo Client deprecation warnings (e.g. getLastResult from DevTools)
;(globalThis as Record<symbol, boolean>)[Symbol.for('apollo.deprecations')] = true

import { DefaultApolloClient } from '@vue/apollo-composable'
import { createHead } from '@unhead/vue'
import { createPinia } from 'pinia'
import { createApp } from 'vue'
import vue3Toastify from './plugins/vue3-toastify'
import vuetify from './plugins/vuetify'

import App from './App.vue'
import { apolloClient } from './lib/apollo-client'
import router from './router'

// Fonts — Poppins UI + Lora display; colors stay purple in CSS tokens
import '@fontsource/poppins/300.css'
import '@fontsource/poppins/400.css'
import '@fontsource/poppins/500.css'
import '@fontsource/poppins/600.css'
import '@fontsource/lora/400.css'
import '@fontsource/lora/400-italic.css'
import '@fontsource/lora/500.css'
import '@fontsource/lora/600.css'

// Styles (Vuetify styles loaded via plugin)
import 'nprogress/nprogress.css'
import './assets/css/main.css'
import './assets/css/toastify-overrides.css'
import './assets/css/vuetify-overrides.css'

// Root component + Apollo at app level so Vue's HMR can reliably replace <App /> and children.
const app = createApp(App)
app.provide(DefaultApolloClient, apolloClient)

// Plugins
app.use(createPinia())
app.use(router)
app.use(createHead())
app.use(vue3Toastify)
app.use(vuetify)
// Mount
app.mount('#app')
