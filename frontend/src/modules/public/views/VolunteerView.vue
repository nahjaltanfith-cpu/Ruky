<script setup lang="ts">
import TempImage from '@/shared/components/ui/TempImage.vue'
import UiButton from '@/shared/components/ui/UiButton.vue'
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
    :seed="81"
  >
    <UiButton :to="{ name: 'contact', query: { type: 'volunteer' } }" size="lg" class="mt-8">
      سجّل متطوعًا
    </UiButton>
  </PageHero>

  <!-- Areas: image beside a numbered list -->
  <section class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:items-start md:py-24">
    <div class="md:col-span-6">
      <SectionHeading eyebrow="مجالات التطوع" title="أين يمكنك أن تساعد" />
      <ol class="mt-10 border-t border-line">
        <li v-for="(a, i) in volunteerAreas" :key="a.title" class="flex gap-6 border-b border-line py-6">
          <span class="font-heading text-2xl font-extrabold text-line-strong">{{ num(i) }}</span>
          <div>
            <h3 class="text-xl font-bold">{{ a.title }}</h3>
            <p class="mt-1 text-ink-muted">{{ a.text }}</p>
          </div>
        </li>
      </ol>
    </div>
    <TempImage label="متطوع يرشد متدربين" ratio="aspect-3/4" class="md:col-span-5 md:col-start-8 md:mt-16" />
  </section>

  <section class="bg-surface-2">
    <div class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:py-24">
      <div class="md:col-span-4">
        <SectionHeading title="أسئلة شائعة عن التطوع" />
        <UiButton :to="{ name: 'contact', query: { type: 'volunteer' } }" variant="secondary" class="mt-8">
          تواصل معنا
        </UiButton>
      </div>
      <div class="md:col-span-7 md:col-start-6">
        <FaqList :items="volunteerFaq" />
      </div>
    </div>
  </section>
</template>
