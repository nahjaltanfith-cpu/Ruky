<script setup lang="ts">
import BrandPattern from '@/shared/components/brand/BrandPattern.vue'
import UiButton from '@/shared/components/ui/UiButton.vue'
</script>

<template>
  <section class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:items-center md:py-24">
    <div class="md:col-span-6">
      <p class="font-heading text-5xl font-extrabold text-line-strong">404</p>
      <h1 class="mt-4 text-3xl font-extrabold">هذه الصفحة غير موجودة</h1>
      <p class="mt-4 text-lg text-ink-muted">ربما نُقلت أو تغيّر رابطها. ابدأ من الرئيسية أو تواصل معنا.</p>
      <div class="mt-8 flex flex-wrap gap-4">
        <UiButton :to="{ name: 'home' }" variant="secondary">الصفحة الرئيسية</UiButton>
        <UiButton :to="{ name: 'contact' }" variant="quiet">تواصل معنا</UiButton>
      </div>
    </div>
    <div class="pattern aspect-square overflow-hidden rounded-md md:col-span-5 md:col-start-8" aria-hidden="true">
      <BrandPattern :cols="9" :rows="9" :seed="404" :density="0.5" />
    </div>
  </section>
</template>
