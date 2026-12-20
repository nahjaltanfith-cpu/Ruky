/// <reference types="vite/client" />

interface ImportMetaEnv {
  /** API origin. Empty in development: Vite proxies /api and /sanctum to Laravel. */
  readonly VITE_API_URL: string
  readonly VITE_APP_NAME: string
}

interface ImportMeta {
  readonly env: ImportMetaEnv
}
