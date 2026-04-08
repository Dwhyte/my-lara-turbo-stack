import { useHead } from '@unhead/vue'
import { createRouter, createWebHistory } from 'vue-router'
import { handleHotUpdate, routes } from 'vue-router/auto-routes'
import { middlewarePipeline, type Middleware } from './middlewarePipeline'

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(_to, _from, savedPosition) {
    if (savedPosition) {
      return savedPosition
    }
    return { top: 0 }
  },
})

router.beforeEach((to, from, next) => {
  const middleware = to.meta.middleware as Middleware[] | undefined

  if (!middleware || middleware.length === 0) {
    return next()
  }

  const context = { to, from, next }
  const nextPipeline = middlewarePipeline(context, middleware, 1)
  middleware[0]({ ...context, next: nextPipeline })
})

router.afterEach((to) => {
  const head = to.meta.head as {
    title?: string
    meta?: Array<Record<string, string>>
    link?: Array<Record<string, string>>
    htmlAttrs?: Record<string, string>
  }

  if (head) {
    const appName = import.meta.env.VITE_APP_NAME
    const title = head.title ? `${appName} - ${head.title}` : appName
    useHead({
      title,
      meta: head.meta,
      link: head.link,
      htmlAttrs: head.htmlAttrs,
    })
  }
})

if (import.meta.hot) {
  handleHotUpdate(router)
}

export default router
