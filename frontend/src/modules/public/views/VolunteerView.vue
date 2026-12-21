<script setup lang="ts">
import TempImage from '@/shared/components/ui/TempImage.vue'
import PageHero from '../components/PageHero.vue'
import SectionHeading from '../components/SectionHeading.vue'
import FaqList from '../components/FaqList.vue'
import { volunteerAreas, volunteerFaq } from '../content/site'

const num = (i: number) => String(i + 1).padStart(2, '0')
</script>

<template>
  <PageHero
    title="التطوع"
    lead="خبرتك قد تكون المربع الذي ينقص متدربًا في طريقه إلى العمل. انضم إلى متطوعي رُقي."
  />

  <!-- Areas: image beside a numbered list -->
  <section class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:items-start md:py-24">
    <div class="md:col-span-6">
      <SectionHeading title="أين يمكنك أن تساعد" nowrap />
      <ol class="mt-10 border-t border-line">
        <li v-for="(a, i) in volunteerAreas" :key="a.title" class="flex gap-6 border-b border-line py-6">
          <span class="text-outline-ink font-heading text-5xl leading-none font-extrabold" aria-hidden="true">{{ num(i) }}</span>
          <div>
            <h3 class="text-xl font-bold">{{ a.title }}</h3>
            <p class="mt-1 text-ink-muted">{{ a.text }}</p>
          </div>
        </li>
      </ol>
    </div>
    <TempImage label="متطوع يرشد متدربين" ratio="aspect-3/4" class="md:col-span-5 md:col-start-8 md:mt-16" />
  </section>

  <!-- Dark FAQ section (user request) -->
  <section class="theme-dark">
    <div class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:py-24">
      <div class="md:col-span-4">
        <!-- Non-breaking space: «أسئلة شائعة» stays on one line (user request) -->
        <SectionHeading title="أسئلة&nbsp;شائعة عن التطوع" />
        <!-- White button on navy; hover: coral fills from the center outward (the site's button) -->
        <RouterLink
          :to="{ name: 'contact', query: { type: 'volunteer' } }"
          class="group relative mt-8 inline-flex h-12 items-center gap-3 overflow-hidden bg-white px-8 text-sm font-bold text-navy transition-colors duration-300 ease-brand hover:text-white focus-visible:text-white active:translate-y-px"
        >
          <span class="fill-center absolute inset-0 bg-accent" aria-hidden="true" />
          <span class="relative">تواصل معنا</span>
        </RouterLink>
      </div>
      <div class="md:col-span-7 md:col-start-6">
        <FaqList :items="volunteerFaq" white-answers />
      </div>
    </div>
  </section>
</template>
