<script setup lang="ts">
import { ChevronLeft } from 'lucide-vue-next'
import BrandPattern from '@/shared/components/brand/BrandPattern.vue'

/**
 * Inner-page title band (pattern allowed here). Text sits on a solid navy block that
 * interrupts the pattern; the pattern bleeds to the viewport's forward (left) edge.
 */
withDefaults(defineProps<{ title: string; lead?: string; crumb?: string; seed?: number }>(), {
  seed: 11,
})
</script>

<template>
  <section class="pattern theme-dark relative overflow-hidden">
    <div class="absolute inset-y-0 end-0 hidden w-1/2 md:block" aria-hidden="true">
      <BrandPattern :cols="22" :rows="8" :seed="seed" />
    </div>
    <div class="relative mx-auto max-w-content px-6">
      <div class="bg-navy py-12 md:w-7/12 md:py-24 md:pe-16">
        <nav aria-label="مسار التنقل" class="mb-6 flex items-center gap-1 text-sm text-ink-muted">
          <RouterLink :to="{ name: 'home' }" class="hover:text-ink">الرئيسية</RouterLink>
          <ChevronLeft :size="16" :stroke-width="1.5" aria-hidden="true" />
          <span aria-current="page">{{ crumb ?? title }}</span>
        </nav>
        <h1 class="text-3xl font-extrabold md:text-5xl">{{ title }}</h1>
        <p v-if="lead" class="mt-6 max-w-narrow text-lg text-ink-muted">{{ lead }}</p>
        <slot />
      </div>
    </div>
    <div class="h-16 md:hidden" aria-hidden="true">
      <BrandPattern :cols="18" :rows="3" :seed="seed" />
    </div>
  </section>
</template>
