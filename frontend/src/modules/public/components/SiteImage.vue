<script setup lang="ts">
import TempImage from '@/shared/components/ui/TempImage.vue'
import { assetUrl, type Asset } from '../content/sections'

/**
 * A picture chosen in the CMS. Until one is chosen, `fallback` (a bundled photo) or the labelled
 * placeholder (<TempImage>) shows in its place, with the same size and crop.
 */
const props = withDefaults(
  defineProps<{
    src: Asset | undefined
    alt?: string
    fallback?: string
    label: string
    ratio?: string
    kind?: 'scene' | 'person' | 'place'
    index?: number
    bare?: boolean
    /** Above-the-fold image (the page's LCP): loaded first, never lazily. */
    priority?: boolean
  }>(),
  { alt: '', ratio: 'aspect-4/3', kind: 'scene' },
)

const url = () => (props.src ? assetUrl(props.src) : props.fallback)
</script>

<template>
  <!-- One root element either way, so attributes (edit tags, classes) land on it -->
  <div v-if="url()" :class="bare ? 'overflow-hidden' : ['overflow-hidden bg-surface-2', ratio]">
    <img
      :src="url()"
      :alt="alt"
      :loading="priority ? 'eager' : 'lazy'"
      :fetchpriority="priority ? 'high' : undefined"
      class="size-full object-cover"
    />
  </div>
  <TempImage v-else :label="label" :ratio="ratio" :kind="kind" :index="index" :bare="bare" :priority="priority" />
</template>
