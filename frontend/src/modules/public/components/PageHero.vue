<script setup lang="ts">
import { computed } from 'vue'

/**
 * Inner-page title band (sub-banner), shared by every inner page.
 * Reference: brand/references/banner/banner2 (middle banner, already mirrored for RTL):
 * an ivory panel at the start (right) holds the text; its slanted edge opens onto a navy field
 * with two lighter diagonal bands, and one coral stripe runs along the edge as the spark.
 * Desktop (lg+): the shapes fill the band behind the text. Below lg: the text sits on ivory and
 * the same composition shrinks to a strip under it.
 */
const props = defineProps<{
  title: string
  lead?: string
  /** Part of the title to color; defaults to its last word, as in SectionHeading. */
  highlight?: string
}>()

/* Two-tone title (same rule as SectionHeading): the highlight in coral, the rest in navy. */
const titleParts = computed(() => {
  const h = props.highlight ?? props.title.trim().split(/\s+/).pop() ?? ''
  const i = h ? props.title.lastIndexOf(h) : -1
  if (i < 0) return { before: props.title, mark: '', after: '' }
  return { before: props.title.slice(0, i), mark: h, after: props.title.slice(i + h.length) }
})
</script>

<template>
  <section class="relative overflow-hidden bg-bg">
    <div class="relative z-10 mx-auto max-w-content px-6">
      <div class="py-8 lg:w-7/12 lg:py-12">
        <h1 class="text-3xl font-extrabold md:text-4xl">
          {{ titleParts.before }}<span v-if="titleParts.mark" class="text-spark">{{ titleParts.mark }}</span>{{ titleParts.after }}
        </h1>
        <p v-if="lead" class="mt-4 max-w-narrow text-lg text-ink-muted">{{ lead }}</p>
        <slot />
      </div>
    </div>

    <div class="banner-shapes relative h-16 lg:absolute lg:inset-0 lg:h-auto" aria-hidden="true">
      <div class="shape-navy absolute inset-0 bg-navy">
        <div class="shape-band-a absolute inset-0 bg-navy-2" />
        <div class="shape-band-b absolute inset-0 bg-navy-2" />
      </div>
      <div class="shape-stripe absolute inset-0 bg-spark" />
    </div>
  </section>
</template>

<style scoped>
/*
 * Physical coordinates on purpose: the site is RTL only, so the ivory panel is on the right.
 * The slanted edge runs from 46% (top) to 34% (bottom); every shape keeps that slope.
 */
.shape-navy {
  clip-path: polygon(0 0, 46% 0, 34% 100%, 0 100%);
}
.shape-band-a {
  clip-path: polygon(16% 0, 30% 0, 18% 100%, 4% 100%);
  opacity: 0.7;
}
.shape-band-b {
  clip-path: polygon(33% 0, 37% 0, 25% 100%, 21% 100%);
  opacity: 0.45;
}
/* Coral stripe along the edge, starting a quarter of the way down (as in the reference). */
.shape-stripe {
  clip-path: polygon(39.5% 23%, 43.24% 23%, 34% 100%, 30.26% 100%);
}
</style>
