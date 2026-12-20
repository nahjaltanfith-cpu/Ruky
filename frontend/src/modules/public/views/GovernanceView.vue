<script setup lang="ts">
import { computed } from 'vue'
import { FileText } from 'lucide-vue-next'
import PageHero from '../components/PageHero.vue'
import SectionHeading from '../components/SectionHeading.vue'
import FaqList from '../components/FaqList.vue'
import DonateBand from '../components/DonateBand.vue'
import { governanceDocs, governanceFaq, org } from '../content/site'

const groups = computed(() => {
  const map = new Map<string, typeof governanceDocs>()
  for (const d of governanceDocs) map.set(d.group, [...(map.get(d.group) ?? []), d])
  return [...map.entries()]
})
</script>

<template>
  <PageHero
    title="الحوكمة والشفافية"
    lead="نلتزم بأعلى المعايير المهنية والحوكمة المعتمدة، وننشر لوائحنا وسياساتنا وتقاريرنا هنا."
    :seed="71"
  />

  <!-- Registration statement band -->
  <section class="border-b border-line bg-surface">
    <div class="mx-auto flex max-w-content flex-col gap-2 px-6 py-8 md:flex-row md:items-center md:justify-between">
      <p class="font-bold">{{ org.name }}</p>
      <p class="text-ink-muted">مسجلة لدى المركز الوطني لتنمية القطاع غير الربحي برقم {{ org.licence }}</p>
    </div>
  </section>

  <!-- Documents grouped: sticky aside -->
  <section class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:py-24">
    <div class="md:col-span-4">
      <div class="md:sticky md:top-36">
        <SectionHeading
          eyebrow="المستندات"
          title="اللوائح والسياسات والتقارير"
          lead="تُتاح المستندات للتحميل بعد اعتمادها."
        />
      </div>
    </div>
    <div class="space-y-12 md:col-span-7 md:col-start-6">
      <div v-for="[group, docs] in groups" :key="group">
        <h3 class="text-lg font-bold">{{ group }}</h3>
        <ul class="mt-4 divide-y divide-line border-y border-line">
          <li v-for="d in docs" :key="d.title" class="flex items-center justify-between gap-4 py-4">
            <span class="flex items-center gap-3">
              <FileText :size="20" :stroke-width="1.5" class="shrink-0 text-ink-muted" aria-hidden="true" />
              {{ d.title }}
            </span>
            <span class="shrink-0 rounded-sm bg-surface-2 px-3 text-sm text-ink-muted">قريبًا</span>
          </li>
        </ul>
      </div>
    </div>
  </section>

  <section class="bg-surface-2">
    <div class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:py-24">
      <div class="md:col-span-4">
        <SectionHeading title="أسئلة عن الحوكمة" />
      </div>
      <div class="md:col-span-7 md:col-start-6">
        <FaqList :items="governanceFaq" />
      </div>
    </div>
  </section>

  <DonateBand :show-button="true" />
</template>
