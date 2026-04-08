import {
  ApolloClient,
  ApolloLink,
  InMemoryCache,
  createHttpLink,
  from,
} from '@apollo/client/core'
import Observable from 'zen-observable'
import NProgress from 'nprogress'

NProgress.configure({ showSpinner: false })

const API_URI =
  import.meta.env.VITE_API_URL ?? 'https://api.my-lara-turbo-stack.test/graphql'

let nprogressPending = 0

const nprogressLink = new ApolloLink((operation, forward) => {
  nprogressPending++
  if (nprogressPending === 1) {
    NProgress.start()
  }

  const result = new Observable((observer) => {
    const sub = forward(operation).subscribe({
      next: (value) => observer.next(value),
      error: (err) => {
        nprogressPending = Math.max(0, nprogressPending - 1)
        if (nprogressPending === 0) {
          NProgress.done()
        }
        observer.error?.(err)
      },
      complete: () => {
        nprogressPending = Math.max(0, nprogressPending - 1)
        if (nprogressPending === 0) {
          NProgress.done()
        }
        observer.complete?.()
      },
    })
    return () => sub?.unsubscribe?.()
  })
  return result as unknown as ReturnType<typeof forward>
})

const httpLink = createHttpLink({
  uri: API_URI,
  credentials: 'include',
})

export const apolloClient = new ApolloClient({
  link: from([nprogressLink, httpLink]),
  cache: new InMemoryCache(),
})
