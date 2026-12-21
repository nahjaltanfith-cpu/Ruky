<script setup lang="ts">
import { computed } from 'vue'
import type { RouteLocationRaw } from 'vue-router'
import { ArrowLeft } from 'lucide-vue-next'

/**
 * Standard section header (reference: "LATEST CLIPS"): a large two-tone title, the last word (or
 * `highlight`) in coral, with an optional "see all" link on the far side. Start-aligned; `as` sets the
 * heading level. The highlight is the logo coral (`spark`): fine as large text on ivory, white and navy
 * (≥ 3:1), weak on sand (~2.7:1).
 */
const props = withDefaults(
  defineProps<{
    eyebrow?: string
    title: string
    /** Part of the title to color; defaults to its last word. Pass '' for a one-tone title. */
    highlight?: string
    lead?: string
    as?: 'h1' | 'h2' | 'h3'
    link?: { to: RouteLocationRaw; label: string }
    /** Center the header (no link): for bands whose content below is a symmetric grid.
     *  'mobile': centered below md, start-aligned from md up (two-column bands; user request). */
    center?: boolean | 'mobile'
    /** Keep the title on one line from 640px up (short titles only); a phone may wrap it. */
    nowrap?: boolean
    /** Below md, roomier line spacing (60px lines on the 40px title): a wrapped title whose lines would
     *  otherwise touch (Arabic descenders meet the next line's hamza). */
    roomyMobile?: boolean
  }>(),
  { as: 'h2', highlight: undefined, eyebrow: undefined, lead: undefined, link: undefined, center: false, nowrap: false, roomyMobile: false },
)

const parts = computed(() => {
  const h = props.highlight ?? props.title.trim().split(/\s+/).pop() ?? ''
  const i = h ? props.title.lastIndexOf(h) : -1
  if (i < 0) return { before: props.title, mark: '', after: '' }
  return { before: props.title.slice(0, i), mark: h, after: props.title.slice(i + h.length) }
})
</script>

<template>
  <div
    :class="[
      'flex flex-wrap items-end gap-6',
      center === 'mobile' ? 'justify-center text-center md:justify-between md:text-start'
      : center ? 'justify-center text-center' : 'justify-between',
    ]"
  >
    <div>
      <p v-if="eyebrow" class="mb-3 text-sm font-semibold text-accent-text">{{ eyebrow }}</p>
      <component
        :is="as"
        :class="[
          'font-heading text-3xl font-extrabold md:text-4xl md:leading-tight',
          roomyMobile ? 'leading-15' : 'leading-tight',
          nowrap && 'sm:whitespace-nowrap',
        ]"
      >
        {{ parts.before }}<span v-if="parts.mark" class="text-spark">{{ parts.mark }}</span>{{ parts.after }}
      </component>
      <p v-if="lead" :class="['mt-4 max-w-narrow text-lg text-ink-muted', center === 'mobile' ? 'mx-auto md:mx-0' : center && 'mx-auto']">{{ lead }}</p>
      <slot />
    </div>

    <!-- "See all": label + square arrow; hover fills the square coral from the center outward -->
    <RouterLink
      v-if="link"
      :to="link.to"
      class="group inline-flex shrink-0 items-center gap-3 text-sm font-bold text-ink active:translate-y-px"
    >
      <span class="transition-colors duration-300 ease-brand group-hover:text-accent-text">{{ link.label }}</span>
      <span class="relative inline-flex size-10 items-center justify-center overflow-hidden border border-ink">
        <span class="fill-center absolute inset-0 bg-accent" aria-hidden="true" />
        <ArrowLeft
          :size="20"
          :stroke-width="1.5"
          class="relative transition-colors duration-300 ease-brand group-hover:text-white group-focus-visible:text-white"
          aria-hidden="true"
        />
      </span>
    </RouterLink>
  </div>
</template>