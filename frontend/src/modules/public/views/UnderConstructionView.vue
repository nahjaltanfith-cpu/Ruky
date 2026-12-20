<script setup lang="ts">
/**
 * Shown for every public page that is not open yet (see `openPages` in ../routes.ts).
 * Header and footer come from PublicLayout; this fills the middle only.
 */
</script>

<template>
  <section class="mx-auto flex max-w-content flex-col items-center px-6 py-24 text-center md:py-32">
    <h1 class="font-heading text-3xl leading-tight font-extrabold md:text-4xl">
      هذه الصفحة <span class="text-spark">قيد التطوير</span>
    </h1>
    <p class="mt-4 max-w-narrow text-lg text-ink-muted">نعمل على تجهيزها، وستكون متاحة قريبًا.</p>

    <!-- Navy button; hover: coral fills from the center outward -->
    <RouterLink
      :to="{ name: 'home' }"
      class="group relative mt-10 inline-flex h-12 items-center overflow-hidden bg-navy px-8 text-sm font-medium text-white active:translate-y-px"
    >
      <span class="fill-center absolute inset-0 bg-accent" aria-hidden="true" />
      <span class="relative">العودة إلى الرئيسية</span>
    </RouterLink>
  </section>
</template>
