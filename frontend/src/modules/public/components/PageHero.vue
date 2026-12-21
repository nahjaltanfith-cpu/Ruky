<script setup lang="ts">
import { computed } from 'vue'

/**
 * Inner-page title band (sub-banner), shared by every inner page.
 * Reference: brand/references/banner/banner2 (middle banner, already mirrored for RTL):
 * an ivory panel at the start (right) holds the text; its slanted edge opens onto a navy field
 * with two lighter diagonal bands, and one coral stripe runs along the edge as the spark.
 * Desktop (lg+): the shapes fill the band behind the text on the ivory panel's left.
 * Below lg (user request): the whole band turns navy, the diagonal bands sit behind the text toward
 * the end (left), a short coral diagonal sits under the text at the bottom left, and the text turns
 * ivory, so the graphic and the copy read as one block instead of a cut-off strip under the text.
 */
const props = defineProps<{
  title: string
  lead?: string
  /** Part of the title to color; defaults to its last word, as in SectionHeading. */
  highlight?: string
}>()

/* Two-tone title (same rule as SectionHeading): the highlight in coral, the rest in navy (ivory on navy). */
const titleParts = computed(() => {
  const h = props.highlight ?? props.title.trim().split(/\s+/).pop() ?? ''
  const i = h ? props.title.lastIndexOf(h) : -1
  if (i < 0) return { before: props.title, mark: '', after: '' }
  return { before: props.title.slice(0, i), mark: h, after: props.title.slice(i + h.length) }
})
</script>

<template>
  <section class="relative overflow-hidden bg-navy lg:bg-bg">
    <div class="relative z-10 mx-auto max-w-content px-6">
      <!-- Centered below lg (user request), start-aligned on the ivory panel from lg up -->
      <div class="pt-12 pb-16 text-center lg:w-7/12 lg:py-12 lg:text-start">
        <h1 class="text-3xl font-extrabold text-ivory md:text-4xl lg:text-ink">
          {{ titleParts.before }}<span v-if="titleParts.mark" class="text-spark">{{ titleParts.mark }}</span>{{ titleParts.after }}
        </h1>
        <p v-if="lead" class="mx-auto mt-4 max-w-narrow text-lg text-sand lg:mx-0 lg:text-ink-muted">{{ lead }}</p>
        <slot />
      </div>
    </div>

    <div class="banner-shapes absolute inset-0" aria-hidden="true">
      <div class="shape-navy absolute inset-0 bg-navy">
        <div class="shape-band-a absolute inset-0 bg-navy-2" />
        <div class="shape-band-b absolute inset-0 bg-navy-2" />
      </div>
      <div class="shape-stripe absolute inset-0 hidden bg-spark lg:block" />
      <!-- Below lg: a short coral diagonal in the free space under the text, at the bottom left -->
      <div class="shape-stripe-sm absolute bottom-0 left-6 h-12 w-16 bg-spark lg:hidden" />
    </div>
  </section>
</template>

<style scoped>
/*
 * Physical coordinates on purpose: the site is RTL only, so the ivory panel is on the right.
 * Below lg: the navy field fills the band; the diagonals lean the same way, toward the left (end).
 */
.shape-navy {
  clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
}
.shape-band-a {
  clip-path: polygon(0 0, 30% 0, 14% 100%, 0 100%);
  opacity: 0.7;
}
.shape-band-b {
  clip-path: polygon(36% 0, 42% 0, 26% 100%, 20% 100%);
  opacity: 0.45;
}
/* Below lg the stripe is its own small element under the text (pb-16 keeps it clear of the lead). */
.shape-stripe-sm {
  clip-path: polygon(75% 0, 100% 0, 25% 100%, 0 100%);
}

/* lg+: the reference layout. The slanted edge runs from 46% (top) to 34% (bottom); every shape keeps that slope. */
@media (min-width: 64rem) {
  .shape-navy {
    clip-path: polygon(0 0, 46% 0, 34% 100%, 0 100%);
  }
  .shape-band-a {
    clip-path: polygon(16% 0, 30% 0, 18% 100%, 4% 100%);
  }
  .shape-band-b {
    clip-path: polygon(33% 0, 37% 0, 25% 100%, 21% 100%);
  }
  /* Coral stripe along the edge, starting a quarter of the way down (as in the reference). */
  .shape-stripe {
    clip-path: polygon(39.5% 23%, 43.24% 23%, 34% 100%, 30.26% 100%);
  }
}
</style>
