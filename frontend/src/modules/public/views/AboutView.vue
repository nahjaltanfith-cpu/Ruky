<script setup lang="ts">
import { Quote } from 'lucide-vue-next'
import TempImage from '@/shared/components/ui/TempImage.vue'
import UiButton from '@/shared/components/ui/UiButton.vue'
import PageHero from '../components/PageHero.vue'
import SectionHeading from '../components/SectionHeading.vue'
import DonateBand from '../components/DonateBand.vue'
import { board, chairmanMessage, goals, mission, values, vision } from '../content/site'

const num = (i: number) => String(i + 1).padStart(2, '0')
const chairman = board[0]!
</script>

<template>
  <PageHero
    title="من نحن"
    lead="جمعية أهلية مهنية تعمل على تمكين رأس المال البشري وتطوير ممارسات الموارد البشرية في القطاعات التنموية بالمملكة."
    :seed="31"
  />

  <!-- Vision + mission beside a framed image (reference 03-hero-8) -->
  <section class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:items-center md:py-24">
    <div class="md:col-span-6">
      <p class="text-sm font-semibold text-accent-text">رؤيتنا</p>
      <p class="mt-3 font-heading text-xl leading-normal font-bold md:text-3xl">{{ vision }}</p>
      <p class="mt-10 text-sm font-semibold text-accent-text">رسالتنا</p>
      <p class="mt-3 text-lg text-ink-muted">{{ mission }}</p>
    </div>
    <TempImage label="فريق الجمعية في ورشة عمل" ratio="aspect-3/4" class="md:col-span-5 md:col-start-8" />
  </section>

  <!-- Values: the page's one centered moment, then five tiles (reference 05-values-22) -->
  <section class="bg-surface-2">
    <div class="mx-auto max-w-wide px-6 py-16 md:py-24">
      <div class="mx-auto max-w-narrow text-center">
        <h2 class="text-2xl font-bold md:text-3xl">قيمنا المؤسسية</h2>
        <p class="mt-4 text-lg text-ink-muted">خمس قيم نرجع إليها في كل برنامج وكل شراكة.</p>
      </div>
      <ul class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <li v-for="(v, i) in values" :key="v.title" class="rounded-md bg-surface p-6">
          <span class="flex gap-1" aria-hidden="true">
            <span v-for="n in 5" :key="n" :class="['size-2', n <= i + 1 ? 'bg-ink' : 'border border-ink-muted']" />
          </span>
          <h3 class="mt-6 text-lg font-bold">{{ v.title }}</h3>
          <p class="mt-2 text-ink-muted">{{ v.text }}</p>
        </li>
      </ul>
    </div>
  </section>

  <!-- Goals: numbered list -->
  <section class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:py-24">
    <div class="md:col-span-4">
      <div class="md:sticky md:top-36">
        <SectionHeading eyebrow="ما نعمل عليه" title="أهدافنا الاستراتيجية" />
      </div>
    </div>
    <ol class="border-t border-line md:col-span-8">
      <li v-for="(g, i) in goals" :key="g.title" class="grid gap-3 border-b border-line py-8 md:grid-cols-8">
        <span class="font-heading text-3xl font-extrabold text-line-strong">{{ num(i) }}</span>
        <div class="md:col-span-7">
          <h3 class="text-xl font-bold">{{ g.title }}</h3>
          <p class="mt-2 text-ink-muted">{{ g.text }}</p>
        </div>
      </li>
    </ol>
  </section>

  <!-- Chairman's message (reference 13-chairman-39) -->
  <section class="border-t border-line bg-surface">
    <div class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:items-center md:py-24">
      <TempImage :label="chairman.role" ratio="aspect-3/4" kind="person" class="md:col-span-4" />
      <div class="md:col-span-7 md:col-start-6">
        <Quote :size="32" :stroke-width="1.5" class="text-spark" aria-hidden="true" />
        <h2 class="mt-4 text-2xl font-bold">كلمة رئيس مجلس الإدارة</h2>
        <p class="mt-6 font-heading text-xl leading-normal">{{ chairmanMessage }}</p>
        <p class="mt-8 font-bold">{{ chairman.name }}</p>
        <p class="text-ink-muted">{{ chairman.role }}</p>
        <UiButton :to="{ name: 'board' }" variant="secondary" class="mt-8">مجلس الإدارة والفريق</UiButton>
      </div>
    </div>
  </section>

  <DonateBand />
</template>
