<script setup lang="ts">
import { computed } from 'vue'
import { tempPhotoUrl } from './tempPhoto'

/**
 * Temporary stock photo (Unsplash) standing in for the association's own photos, so the layout can be
 * judged with real imagery. Replace with real photos before launch.
 * `ratio` is a Tailwind aspect class (aspect-video, aspect-square, aspect-3/4 ...).
 * No photo shows people (user rule: no women; offices and laptops instead). `kind="place"` picks a room,
 * otherwise an office or desk scene; `kind="person"` is kept for old callers and uses the scenes.
 * The photo is picked from `index` when given (lists), otherwise from the label, so it stays stable.
 */
const props = withDefaults(
  defineProps<{
    label: string
    ratio?: string
    tone?: 'sand' | 'white'
    kind?: 'scene' | 'person' | 'place'
    index?: number
    /** Full-bleed background: no radius, no ratio, fills the parent. */
    bare?: boolean
    /** Above-the-fold image (the page's LCP): loaded first, never lazily. */
    priority?: boolean
  }>(),
  { ratio: 'aspect-4/3', tone: 'sand', kind: 'scene' },
)

const src = computed(() => tempPhotoUrl(props.label, props.kind, props.index))
</script>

<template>
  <div v-if="bare" class="overflow-hidden">
    <img :src="src" alt="" :fetchpriority="priority ? 'high' : undefined" class="size-full object-cover" />
  </div>
  <!-- Square corners: the brand is built on squares (logo, pattern) -->
  <div v-else :class="['overflow-hidden', ratio, tone === 'sand' ? 'bg-surface-2' : 'bg-surface']">
    <img
      :src="src"
      :alt="label"
      :loading="priority ? 'eager' : 'lazy'"
      :fetchpriority="priority ? 'high' : undefined"
      class="size-full object-cover"
    />
  </div>
</template>
