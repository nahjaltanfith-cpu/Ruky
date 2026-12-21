<script setup lang="ts">
import { computed } from 'vue'
import logoColor from '@/assets/brand/logo-horizontal.svg'
import logoReversed from '@/assets/brand/logo-horizontal-reversed.svg'

/** Official Ruqi logo files only (guide p.03–04): never recolor, stretch or rotate. Min width 120px. */
const props = withDefaults(defineProps<{ variant?: 'color' | 'reversed' }>(), { variant: 'color' })
const src = computed(() => (props.variant === 'reversed' ? logoReversed : logoColor))
</script>

<template>
  <!-- width/height = the SVG's own size: the browser reserves the box before the file loads (no layout shift) -->
  <img :src="src" alt="جمعية رُقي لتمكين رأس المال البشري" width="335" height="195" class="block h-auto min-w-30" />
</template>
