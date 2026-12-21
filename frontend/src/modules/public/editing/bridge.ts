import type { Router } from 'vue-router'
import type { SectionKey } from '../content/sections'

/**
 * The link between the public site and the dashboard's visual editor (/admin/live shows the site in an
 * iframe of the same origin).
 *
 * Inside the editor:
 *  - texts and pictures carry `data-edit="section|path"` (see `ed()`); a click on one asks the editor to
 *    open that field instead of following the link;
 *  - the editor sends unsaved drafts, which the site shows straight away (stores/sections.ts);
 *  - the site reports the page it is on, so the editor can list that page's parts.
 * Visitors never get any of this: outside the editor `inEditor` is false and `ed()` returns nothing.
 */

const base = import.meta.env.BASE_URL.replace(/\/+$/, '')

export const inEditor: boolean = (() => {
  if (typeof window === 'undefined' || window.parent === window) return false
  try {
    return window.parent.location.pathname.startsWith(`${base}/admin`)
  } catch {
    return false // framed by another origin: never tag, never listen
  }
})()

/** Editor messages (both directions). */
export type EditorMessage =
  | { type: 'ruqi:draft'; key: SectionKey; data: unknown }
  | { type: 'ruqi:edit'; key: SectionKey; path: string }
  | { type: 'ruqi:route'; path: string; name: string }

/** `v-bind="ed('values', 'items.2.title')"` on any text or picture that comes from a section. */
export function ed(key: SectionKey, path: string): Record<string, string> {
  return inEditor ? { 'data-edit': `${key}|${path}` } : {}
}

function toEditor(message: EditorMessage): void {
  window.parent.postMessage(message, window.location.origin)
}

/** Messages from the editor only: same origin, sent by the parent window. */
export function onEditorMessage(handler: (m: EditorMessage) => void): void {
  if (!inEditor) return
  window.addEventListener('message', (e: MessageEvent) => {
    if (e.origin !== window.location.origin || e.source !== window.parent) return
    const m = e.data as EditorMessage | null
    if (m && typeof m === 'object' && typeof m.type === 'string' && m.type.startsWith('ruqi:')) handler(m)
  })
}

/** Called once by the public layout. */
export function installEditorBridge(router: Router): void {
  if (!inEditor) return
  document.documentElement.classList.add('ruqi-editing')

  document.addEventListener(
    'click',
    (e) => {
      const el = (e.target as Element | null)?.closest<HTMLElement>('[data-edit]')
      if (!el?.dataset.edit) return
      e.preventDefault()
      e.stopPropagation()
      const [key, path] = el.dataset.edit.split('|') as [SectionKey, string]
      toEditor({ type: 'ruqi:edit', key, path })
    },
    true,
  )

  const report = () =>
    toEditor({ type: 'ruqi:route', path: router.currentRoute.value.path, name: String(router.currentRoute.value.name ?? '') })
  router.afterEach(report)
  void router.isReady().then(report)
}
