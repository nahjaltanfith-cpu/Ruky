<script setup lang="ts">
import { onBeforeUnmount, ref } from 'vue'
import { useRouter } from 'vue-router'
import SiteHeader from '../components/SiteHeader.vue'
import SiteFooter from '../components/SiteFooter.vue'
import { useSiteSections } from '../stores/sections'
import { installEditorBridge } from '../editing/bridge'

/**
 * Page content comes from the CMS (stores/sections.ts). The page waits for it briefly so visitors do not
 * see the shipped text swap to the edited text; after 1.5 s (slow or failed API) it shows the shipped text.
 */
const store = useSiteSections()
const show = ref(store.ready)
const timer = window.setTimeout(() => (show.value = true), 1500)
void store.load().then(() => {
  show.value = true
  window.clearTimeout(timer)
})
onBeforeUnmount(() => window.clearTimeout(timer))

installEditorBridge(useRouter())
</script>

<template>
  <div class="flex min-h-dvh flex-col">
    <SiteHeader />
    <main id="main" class="flex-1" :aria-busy="!show">
      <RouterView v-if="show" />
    </main>
    <SiteFooter />
  </div>
</template>
