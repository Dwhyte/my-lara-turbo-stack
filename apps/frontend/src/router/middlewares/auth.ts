import type { MiddlewareContext } from '../middlewarePipeline'

/**
 * Placeholder: require authentication (cookies / session / token).
 * Wire your Sanctum + GraphQL auth flow here when you add protected routes.
 */
export default function auth({ next }: MiddlewareContext): void {
  next()
}
