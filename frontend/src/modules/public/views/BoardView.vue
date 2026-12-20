<script setup lang="ts">
import TempImage from '@/shared/components/ui/TempImage.vue'
import PageHero from '../components/PageHero.vue'
import SectionHeading from '../components/SectionHeading.vue'
import { board, team } from '../content/site'
</script>

<template>
  <PageHero
    title="مجلس الإدارة والفريق"
    lead="مجلس منتخب من الجمعية العمومية يضع التوجه ويراقب الأداء، وفريق تنفيذي يدير البرامج والشراكات."
    :seed="41"
  />

  <!-- Board: equal tall portraits (reference 14-team-63) -->
  <section class="mx-auto max-w-content px-6 py-16 md:py-24">
    <SectionHeading eyebrow="الدورة الحالية" title="مجلس الإدارة" />
    <ul class="mt-12 grid grid-cols-2 gap-x-6 gap-y-10 md:grid-cols-3 lg:grid-cols-5">
      <li v-for="(m, i) in board" :key="i">
        <TempImage :label="m.role" ratio="aspect-3/4" kind="person" :index="i" />
        <p class="mt-4 font-bold">{{ m.name }}</p>
        <p class="text-sm text-ink-muted">{{ m.role }}</p>
      </li>
    </ul>
  </section>

  <!-- Team: compact cards (reference 15-team-72) -->
  <section class="bg-surface-2">
    <div class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:py-24">
      <div class="md:col-span-4">
        <SectionHeading eyebrow="الإدارة التنفيذية" title="فريق العمل" />
      </div>
      <ul class="grid gap-4 sm:grid-cols-2 md:col-span-8 lg:grid-cols-3">
        <li v-for="(m, i) in team" :key="i" class="flex items-center gap-4 rounded-md bg-surface p-4">
          <span class="flex size-14 shrink-0 items-center justify-center rounded-full bg-surface-2 font-heading font-bold text-ink-muted" aria-hidden="true">
            {{ m.role.charAt(0) }}
          </span>
          <div>
            <p class="font-bold">{{ m.name }}</p>
            <p class="text-sm text-ink-muted">{{ m.role }}</p>
          </div>
        </li>
      </ul>
    </div>
  </section>
</template>
