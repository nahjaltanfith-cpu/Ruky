import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import { publicApi } from '../api/content'
import { sectionKeys, shippedSections, type SectionKey, type SiteSections } from '../content/sections'
import { onEditorMessage } from '../editing/bridge'

/**
 * The editable parts of the site. Starts with the shipped text, then takes what the CMS saved.
 * If the API cannot be reached the shipped text stays, so a page never breaks.
 * Inside the visual editor, unsaved drafts sent by the dashboard override the saved data.
 */
export const useSiteSections = defineStore('site-sections', () => {
  const saved = ref<SiteSections>(shippedSections())
  const drafts = ref<Partial<SiteSections>>({})
  const ready = ref(false)
  let pending: Promise<void> | null = null

  const sections = computed<SiteSections>(() => ({ ...saved.value, ...drafts.value }))

  function load(): Promise<void> {
    pending ??= publicApi
      .sections()
      .then((data) => {
        const next = shippedSections()
        for (const key of sectionKeys) {
          const value = data[key]
          // Keep shipped fields the stored document may not have yet (new fields added later).
          if (value && typeof value === 'object') Object.assign(next[key], value)
        }
        saved.value = next
      })
      .catch(() => {
        /* the shipped text stays */
      })
      .finally(() => {
        ready.value = true
      })
    return pending
  }

  function setDraft<K extends SectionKey>(key: K, data: SiteSections[K] | null): void {
    const next = { ...drafts.value }
    if (data === null) delete next[key]
    else next[key] = data
    drafts.value = next
  }

  onEditorMessage((m) => {
    if (m.type === 'ruqi:draft' && sectionKeys.includes(m.key)) {
      setDraft(m.key, (m.data ?? null) as SiteSections[typeof m.key] | null)
    }
  })

  return { sections, ready, load }
})
