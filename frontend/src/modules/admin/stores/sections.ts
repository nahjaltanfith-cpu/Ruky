import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import { shippedSections, type SectionKey, type SiteSections } from '@/modules/public/content/sections'
import { sectionsApi } from '../api'
import type { Ref as UserRef } from '../types'
import { clone } from '../lib/clone'

interface Row {
  data: unknown
  updated_at: string | null
  updated_by: UserRef | null
}

/**
 * The site's editable sections as the dashboard sees them. A section the database does not hold yet
 * (before the first seed) starts from the shipped text, exactly what the site shows.
 */
export const useCmsSections = defineStore('cms-sections', () => {
  const rows = ref<Partial<Record<SectionKey, Row>>>({})
  const loaded = ref(false)
  const loading = ref(false)
  const error = ref('')

  async function load(force = false): Promise<void> {
    if ((loaded.value && !force) || loading.value) return
    loading.value = true
    error.value = ''
    try {
      const list = await sectionsApi.all()
      const next: Partial<Record<SectionKey, Row>> = {}
      for (const s of list) next[s.key] = { data: s.data, updated_at: s.updated_at, updated_by: s.updated_by }
      rows.value = next
      loaded.value = true
    } catch (e) {
      error.value = e instanceof Error ? e.message : 'تعذّر تحميل المحتوى.'
    } finally {
      loading.value = false
    }
  }

  /** A fresh, editable copy of a section (shipped fields filled in where the stored copy lacks them). */
  function copy<K extends SectionKey>(key: K): SiteSections[K] {
    const base = shippedSections()[key]
    const stored = rows.value[key]?.data
    return clone({ ...base, ...(stored && typeof stored === 'object' ? stored : {}) }) as SiteSections[K]
  }

  async function save<K extends SectionKey>(key: K, data: SiteSections[K]): Promise<void> {
    const saved = await sectionsApi.save(key, data)
    rows.value = { ...rows.value, [key]: { data: saved.data, updated_at: saved.updated_at, updated_by: saved.updated_by } }
  }

  const lastEdit = computed(() => (keys: SectionKey[]) => {
    const list = keys.map((k) => rows.value[k]).filter((r): r is Row => !!r?.updated_at)
    list.sort((a, b) => (b.updated_at ?? '').localeCompare(a.updated_at ?? ''))
    return list[0] ?? null
  })

  return { rows, loaded, loading, error, load, copy, save, lastEdit }
})
