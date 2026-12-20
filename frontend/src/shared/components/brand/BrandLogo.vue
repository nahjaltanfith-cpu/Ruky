<script setup lang="ts">
import { computed } from 'vue'
import logoColor from '@/assets/brand/logo-horizontal.svg'
import logoReversed from '@/assets/brand/logo-horizontal-reversed.svg'

/** Official Ruqi logo files only (guide p.03–04): never recolor, stretch or rotate. Min width 120px. */
const props = withDefaults(defineProps<{ variant?: 'color' | 'reversed' }>(), { variant: 'color' })
const src = computed(() => (props.variant === 'reversed' ? logoReversed : logoColor))
</script>

<template>
  <img :src="src" alt="جمعية رُقي لتمكين رأس المال البشري" class="block h-auto min-w-30" />
</template>
