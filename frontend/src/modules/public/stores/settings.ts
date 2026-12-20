import { defineStore } from 'pinia'
import { ref } from 'vue'
import { publicApi } from '../api/content'
import type { PublicSettings } from '../types'

/** Public site settings, loaded once per visit. */
export const useSiteSettingsStore = defineStore('site-settings', () => {
  const settings = ref<PublicSettings>({})
  const loaded = ref(false)

  async function load(): Promise<void> {
    if (loaded.value) return
    settings.value = await publicApi.settings()
    loaded.value = true
  }

  function get<T = unknown>(group: string, key: string): T | undefined {
    return settings.value[group]?.[key] as T | undefined
  }

  return { settings, loaded, load, get }
})
