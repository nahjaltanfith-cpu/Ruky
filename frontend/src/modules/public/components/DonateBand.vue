<script setup lang="ts">
/**
 * Closing call to support: the page's primary action.
 * Light section; a full-width navy band with a soft shadow that sits right on the footer, its content held to the content width: a small line on top,
 * the headline under it, both at the start, and the button at the end.
 */
import type { RouteLocationRaw } from 'vue-router'

withDefaults(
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
    title: 'كل دعم يقرّب شابًا من عمله الأول.',
    text: 'ادعم برامج التدريب والتأهيل في رُقي.',
    showButton: true,
    flush: false,
    action: () => ({ to: { name: 'donate' }, label: 'ادعم رُقي' }),
  },
)
</script>

<template>
  <section :class="flush ? '' : 'pt-16 md:pt-24'">
    <div class="theme-dark shadow-float">
      <div
        class="mx-auto flex max-w-content flex-col gap-8 px-6 py-12 text-center md:flex-row md:text-start md:items-center md:justify-between md:py-16"
      >
        <div>
          <p class="text-ink-muted">{{ text }}</p>
          <h2 class="mt-2 text-2xl leading-tight font-extrabold md:text-3xl">{{ title }}</h2>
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
