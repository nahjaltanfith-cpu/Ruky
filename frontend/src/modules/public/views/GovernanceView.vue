<script setup lang="ts">
import { Download } from 'lucide-vue-next'
import PageHero from '../components/PageHero.vue'
import SectionHeading from '../components/SectionHeading.vue'
import FaqList from '../components/FaqList.vue'
import BylawsViewer from '../components/BylawsViewer.vue'
import { docs, governanceFaq, org } from '../content/site'

/**
 * Governance › the bylaws (nav: الحوكمة › اللائحة الأساسية). The section layout was approved by the
 * user: keep it. The bylaws themselves scroll in the frame (BylawsViewer); the licence and the other
 * files live on their own page (GovernanceFilesView, «ملفات الحوكمة»).
 * Bylaws facts come from the document itself (29 pages, dated 20/06/1448 AH, five parts).
 */
const bylawsParts = [
  'التعريفات والتأسيس والأهداف والأغراض',
  'التنظيم الإداري وأحكام العضوية والجمعية العمومية ومجلس الإدارة',
  'التنظيم المالي',
  'التعديل على اللائحة وحل الجمعية',
  'أحكام عامة',
]
const bylawsFacts = [
  { k: 'تاريخ الإصدار', v: '20/06/1448 هـ' },
  { k: 'عدد الصفحات', v: '29 صفحة' },
  { k: 'الجهة المصدرة', v: 'المركز الوطني لتنمية القطاع غير الربحي' },
  { k: 'رقم الترخيص', v: org.licence },
]

const num = (i: number) => String(i + 1).padStart(2, '0')
</script>

<template>
  <PageHero
    title="الحوكمة والشفافية"
    lead="نلتزم بأعلى المعايير المهنية والحوكمة المعتمدة، وننشر لوائحنا وسياساتنا وتقاريرنا هنا."
  />

  <!-- 1. The bylaws, on their own: real cover on one side, what they contain and the actions on the other -->
  <section class="mx-auto grid max-w-content gap-16 px-6 py-16 md:py-24 lg:grid-cols-12 lg:items-center lg:gap-12">
    <!-- The bylaws themselves, scrollable, with an "open" corner button (dialog) -->
    <div class="relative mx-auto w-full max-w-sm lg:col-span-5 lg:col-start-8 lg:row-start-1 lg:max-w-none">
      <div class="absolute inset-0 -rotate-3 bg-sand" aria-hidden="true" />
      <BylawsViewer class="relative" />
    </div>

    <div class="lg:col-span-6 lg:col-start-1 lg:row-start-1">
      <div class="flex items-center justify-between gap-4">
        <h2 class="font-heading text-2xl leading-tight font-extrabold md:text-3xl">اللائحة الأساسية</h2>
        <a
          :href="docs.bylaws"
          download="ruqi-bylaws.pdf"
          aria-label="تحميل اللائحة الأساسية"
          title="تحميل اللائحة"
          class="inline-flex size-12 shrink-0 items-center justify-center text-accent-text transition-colors duration-300 ease-brand hover:text-ink focus-visible:text-ink active:translate-y-px"
        >
          <Download :size="28" :stroke-width="2.5" aria-hidden="true" />
        </a>
      </div>
      <p class="mt-4 text-lg text-ink-muted">
        المرجع الذي يحدد أهداف الجمعية وتنظيمها الإداري والمالي، وصلاحيات الجمعية العمومية ومجلس الإدارة.
      </p>

      <dl class="mt-8 grid gap-x-8 sm:grid-cols-2">
        <div v-for="f in bylawsFacts" :key="f.k" class="border-t border-line py-3">
          <dt class="text-sm text-ink-muted">{{ f.k }}</dt>
          <dd class="mt-1 font-semibold">{{ f.v }}</dd>
        </div>
      </dl>

      <h3 class="mt-8 font-bold">أبواب اللائحة</h3>
      <ol class="mt-3 space-y-2">
        <li v-for="(p, i) in bylawsParts" :key="p" class="flex items-baseline gap-3">
          <span class="font-heading text-sm font-bold text-accent-text">{{ num(i) }}</span>
          <span class="text-ink-muted">{{ p }}</span>
        </li>
      </ol>

    </div>
  </section>

  <section class="theme-dark">
    <div class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:py-24">
      <div class="md:col-span-4">
        <SectionHeading title="أسئلة عن الحوكمة" />
      </div>
      <div class="md:col-span-7 md:col-start-6">
        <FaqList :items="governanceFaq" white-answers />
      </div>
    </div>
  </section>
</template>
