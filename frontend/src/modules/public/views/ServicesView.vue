<script setup lang="ts">
import UiButton from '@/shared/components/ui/UiButton.vue'
import PageHero from '../components/PageHero.vue'
import SectionHeading from '../components/SectionHeading.vue'
import FaqList from '../components/FaqList.vue'
import { services } from '../content/site'

const num = (i: number) => String(i + 1).padStart(2, '0')
const faq = [
  { q: 'لمن تقدَّم الاستشارات؟', a: 'للجهات الحكومية وغير الربحية والجهات الخاصة التي تعمل في القطاعات التنموية.' },
  { q: 'كيف تبدأ الاستشارة؟', a: 'بجلسة تعريفية نفهم فيها احتياج الجهة، ثم نرسل نطاق العمل والمدة المقترحة.' },
  { q: 'هل الخدمات مجانية؟', a: 'تختلف حسب نوع الخدمة والجهة المستفيدة، ونوضح ذلك في عرض العمل قبل البدء.' },
]
</script>

<template>
  <PageHero
    title="الاستشارات والخدمات"
    lead="حلول استشارية ومعرفية تساعد الجهات على بناء ممارسات موارد بشرية مستدامة، مبنية على أطر جدارات معتمدة."
    :seed="61"
  />

  <!-- Numbered services with oversized numerals (reference 10-services-57) -->
  <section class="mx-auto max-w-content px-6 py-16 md:py-24">
    <ol class="border-t border-line">
      <li
        v-for="(s, i) in services"
        :key="s.title"
        class="grid gap-4 border-b border-line py-10 md:grid-cols-12 md:gap-6"
      >
        <span class="font-heading text-4xl font-extrabold text-line-strong md:col-span-2 md:text-5xl">{{ num(i) }}</span>
        <div class="md:col-span-6">
          <h2 class="text-2xl font-bold md:text-3xl">{{ s.title }}</h2>
          <p class="mt-3 text-lg text-ink-muted">{{ s.text }}</p>
        </div>
        <ul class="flex flex-wrap content-start gap-2 md:col-span-4 md:justify-end">
          <li v-for="t in s.tags" :key="t" class="rounded-sm border border-line bg-surface px-3 text-sm text-ink-muted">{{ t }}</li>
        </ul>
      </li>
    </ol>
  </section>

  <!-- Request + FAQ (reference 18-faq-80) -->
  <section class="bg-surface-2">
    <div class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:py-24">
      <div class="md:col-span-5">
        <SectionHeading title="اطلب استشارة لجهتك" lead="أخبرنا عن جهتك واحتياجها، ونعود إليك خلال أيام العمل." />
        <UiButton :to="{ name: 'contact', query: { type: 'consultation' } }" size="lg" class="mt-8">
          اطلب استشارة
        </UiButton>
      </div>
      <div class="md:col-span-6 md:col-start-7">
        <FaqList :items="faq" />
      </div>
    </div>
  </section>
</template>
