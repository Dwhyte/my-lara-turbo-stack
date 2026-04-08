import type { MiddlewareContext } from '../middlewarePipeline'

/**
 * Placeholder: guest-only routes (e.g. login). Extend when you add auth pages.
 */
export default function guest({ next }: MiddlewareContext): void {
  next()
}
