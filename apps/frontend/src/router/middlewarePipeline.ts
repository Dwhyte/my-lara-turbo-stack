import type { RouteLocationNormalized, NavigationGuardNext } from 'vue-router'

/**
 * Middleware context passed to each middleware function
 */
export interface MiddlewareContext {
  to: RouteLocationNormalized
  from: RouteLocationNormalized
  next: NavigationGuardNext
}

/**
 * Middleware function signature
 */
export type Middleware = (context: MiddlewareContext) => void | Promise<void>

/**
 * Creates a middleware pipeline that chains multiple middleware functions
 * Each middleware receives a context with `to`, `from`, and `next`
 * 
 * The pipeline recursively calls the next middleware in the chain
 * until all middleware have been executed
 * 
 * @param context - The middleware context
 * @param middleware - Array of middleware functions to execute
 * @param index - Current index in the middleware array
 * @returns A function that executes the next middleware in the chain
 */
export function middlewarePipeline(
  context: MiddlewareContext,
  middleware: Middleware[],
  index: number
): NavigationGuardNext {
  const nextMiddleware = middleware[index]

  // If no more middleware, return the original next function
  if (!nextMiddleware) {
    return context.next
  }

  // Return a function that executes the next middleware
  return () => {
    // Create a new next function that points to the next middleware in chain
    const nextPipeline = middlewarePipeline(context, middleware, index + 1)

    // Execute the current middleware with the new next function
    nextMiddleware({ ...context, next: nextPipeline })
  }
}
