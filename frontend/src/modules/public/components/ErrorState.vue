<script setup lang="ts">
import ErrorIllustration from './ErrorIllustration.vue'

/**
 * Centered error page (user request: same layout as their reference).
 * Faded code, "عذرًا!", the illustration, a title, a short message and one wide button home.
 */
defineProps<{ title: string; message: string }>()
</script>

<template>
  <section class="mx-auto flex max-w-narrow flex-col items-center px-6 pt-6 pb-16 text-center md:pt-8 md:pb-24">
    <p class="font-heading text-4xl leading-none font-extrabold text-line" aria-hidden="true" dir="ltr">404</p>
    <p class="mt-1 font-heading text-lg font-bold text-line-strong">عذرًا!</p>

    <div class="mt-2 w-full max-w-xs">
      <ErrorIllustration />
    </div>

    <h1 class="mt-6 font-heading text-xl leading-tight font-bold">{{ title }}</h1>
    <p class="mt-3 max-w-lg text-md leading-body text-ink-muted">{{ message }}</p>

    <!-- Navy button; hover: coral fills from the center outward (same as UnderConstructionView) -->
    <RouterLink
      :to="{ name: 'home' }"
      class="group relative mt-6 inline-flex h-12 w-full max-w-md items-center justify-center overflow-hidden rounded-sm bg-navy px-8 text-md font-medium text-white active:translate-y-px"
    >
      <span class="fill-center absolute inset-0 bg-accent" aria-hidden="true" />
      <span class="relative">العودة إلى الصفحة الرئيسية</span>
    </RouterLink>
  </section>
</template>
