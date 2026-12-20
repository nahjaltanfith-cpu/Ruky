import { watchEffect, type MaybeRefOrGetter, toValue } from 'vue'

interface Meta {
  title: string
  description: string | null
}

/**
 * Sets the document title and meta description from API SEO data.
 * For full SEO (crawlers without JS) pre-render or SSR these routes —
 * see docs/ARCHITECTURE.md.
 */
export function usePageMeta(meta: MaybeRefOrGetter<Meta | null | undefined>): void {
  const appName = import.meta.env.VITE_APP_NAME ?? ''

  watchEffect(() => {
    const value = toValue(meta)
    if (!value) return

    document.title = appName ? `${value.title} | ${appName}` : value.title

    let tag = document.head.querySelector<HTMLMetaElement>('meta[name="description"]')
    if (!tag) {
      tag = document.createElement('meta')
      tag.name = 'description'
      document.head.appendChild(tag)
    }
    tag.content = value.description ?? ''
  })
}
