/// <reference types="vite/client" />

declare module 'zen-observable' {
  export default class Observable<T> {
    constructor(subscriber?: (observer: { next: (v: T) => void; error?: (e: unknown) => void; complete?: () => void }) => () => void)
    static from<T>(x: Iterable<T> | Promise<T> | Observable<T>): Observable<T>
    flatMap<R>(fn: (value: T) => Observable<R> | Promise<R> | Iterable<R>): Observable<R>
  }
}

interface ImportMetaEnv {
  readonly VITE_API_URL: string
  readonly VITE_API_BASE_URL?: string
}

interface ImportMeta {
  readonly env: ImportMetaEnv
}
