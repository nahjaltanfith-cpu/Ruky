<script setup lang="ts">
/**
 * Closing call to support: the page's primary action.
 * Light section; a full-width navy band with a soft shadow that sits right on the footer, its content held to the content width: a small line on top,
 * the headline under it, both at the start, and the button at the end.
 */
import { computed } from 'vue'
import type { RouteLocationRaw } from 'vue-router'
import { ed } from '../editing/bridge'
import { useSiteSections } from '../stores/sections'

const props = withDefaults(
  defineProps<{
    title?: string
    text?: string
    showButton?: boolean
    /** No ivory gap on top: for pages whose last section already has its own background. */
    flush?: boolean
    /** The button's target and label; defaults to the donate page. */
    action?: { to: RouteLocationRaw; label: string }
  }>(),
  {
    title: undefined,
    text: undefined,
    showButton: true,
    flush: false,
    action: () => ({ to: { name: 'donate' }, label: 'ادعم رُقي' }),
  },
)

/** Without text from the page, the band shows the support call edited with the donate page. */
const store = useSiteSections()
const own = computed(() => props.title !== undefined)
const shownTitle = computed(() => props.title ?? store.sections.donate.band_title)
const shownText = computed(() => (own.value ? props.text : store.sections.donate.band_text))
</script>

<template>
  <section :class="flush ? '' : 'pt-16 md:pt-24'">
    <div class="theme-dark shadow-float">
      <div
        class="mx-auto flex max-w-content flex-col gap-8 px-6 py-12 text-center md:flex-row md:text-start md:items-center md:justify-between md:py-16"
      >
        <div v-bind="own ? {} : ed('donate', 'band_title')">
          <p v-if="shownText" class="text-ink-muted">{{ shownText }}</p>
          <h2 class="mt-2 text-2xl leading-tight font-extrabold md:text-3xl">{{ shownTitle }}</h2>
        </div>

        <!-- White button; hover: coral fills from the center outward -->
        <RouterLink
          v-if="showButton"
          :to="action.to"
          class="group relative inline-flex h-14 shrink-0 items-center justify-center self-center overflow-hidden bg-white px-10 font-bold text-navy transition-colors duration-300 ease-brand hover:text-white focus-visible:text-white active:translate-y-px md:self-auto"
        >
          <span class="fill-center absolute inset-0 bg-accent" aria-hidden="true" />
          <span class="relative">{{ action.label }}</span>
        </RouterLink>
      </div>
    </div>
  </section>
</template>
