<script setup lang="ts">
import type { Component } from 'vue'
import { iconFor } from '@/shared/icons/registry'
import { assetUrl, type Asset } from '../content/sections'

/** An icon chosen in the CMS: an uploaded picture when there is one, otherwise a Lucide icon by name. */
withDefaults(
  defineProps<{ name: string | null | undefined; image?: Asset; size?: number; fallback?: Component }>(),
  { image: null, size: 24, fallback: undefined },
)
</script>

<template>
  <img v-if="image" :src="assetUrl(image)" alt="" :width="size" :height="size" class="object-contain" aria-hidden="true" />
  <component :is="iconFor(name, fallback)" v-else :size="size" :stroke-width="1.5" aria-hidden="true" />
</template>
