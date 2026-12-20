<script setup lang="ts">
import { Check } from 'lucide-vue-next'
import TempImage from '@/shared/components/ui/TempImage.vue'
import UiButton from '@/shared/components/ui/UiButton.vue'
import PageHero from '../components/PageHero.vue'
import SectionHeading from '../components/SectionHeading.vue'
import DonateBand from '../components/DonateBand.vue'
import { partnershipSteps, programs } from '../content/site'

const num = (i: number) => String(i + 1).padStart(2, '0')
</script>

<template>
  <PageHero
    title="البرامج التدريبية"
    lead="برامج تطبيقية تصمَّم مع جهات التوظيف والاحتضان، تبدأ من احتياج فعلي في سوق العمل وتنتهي بقياس الجاهزية."
    :seed="51"
  />

  <!-- Programs: alternating media and text (reference 08-programs-93), image sizes vary -->
  <section class="mx-auto max-w-content px-6 py-16 md:py-24">
    <article
      v-for="(p, i) in programs"
      :id="p.slug"
      :key="p.slug"
      class="grid scroll-mt-36 gap-8 border-b border-line py-12 first:pt-0 last:border-0 md:grid-cols-12 md:items-center md:gap-12"
    >
      <TempImage
        :label="p.image"
        :ratio="i % 2 === 0 ? 'aspect-4/3' : 'aspect-square'"
        :class="i % 2 === 0 ? 'md:col-span-6' : 'md:order-2 md:col-span-5 md:col-start-8'"
      />
      <div :class="i % 2 === 0 ? 'md:col-span-5 md:col-start-8' : 'md:order-1 md:col-span-6'">
        <p class="font-heading text-sm font-bold text-accent-text">{{ num(i) }} · {{ p.audience }}</p>
        <h2 class="mt-2 text-2xl font-bold md:text-3xl">{{ p.title }}</h2>
        <p class="mt-4 text-lg text-ink-muted">{{ p.summary }}</p>
        <ul class="mt-6 space-y-2">
          <li v-for="pt in p.points" :key="pt" class="flex items-start gap-3">
            <Check :size="20" :stroke-width="1.5" class="mt-1 shrink-0 text-success" aria-hidden="true" />
            {{ pt }}
          </li>
        </ul>
        <UiButton
          :to="{ name: 'contact', query: { type: 'program' } }"
          variant="secondary"
          class="mt-8"
        >
          سجّل اهتمامك
        </UiButton>
      </div>
    </article>
  </section>

  <!-- How partnership works (reference 12-steps-58) -->
  <section class="border-y border-line bg-surface">
    <div class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:py-24">
      <div class="md:col-span-5">
        <SectionHeading
          eyebrow="للجهات"
          title="صمّم برنامجًا مع رُقي"
          lead="إذا كانت جهتك تحتاج كفاءات بمهارات محددة، نبني معك البرنامج من البداية."
        />
        <UiButton :to="{ name: 'contact', query: { type: 'partnership' } }" variant="secondary" class="mt-8">
          ابدأ الشراكة
        </UiButton>
      </div>
      <ol class="space-y-8 md:col-span-6 md:col-start-7">
        <li v-for="(s, i) in partnershipSteps" :key="s.title" class="flex gap-6">
          <span class="flex size-12 shrink-0 items-center justify-center rounded-sm bg-navy font-heading text-lg font-bold text-ivory">{{ num(i) }}</span>
          <div>
            <h3 class="text-xl font-bold">{{ s.title }}</h3>
            <p class="mt-1 text-ink-muted">{{ s.text }}</p>
          </div>
        </li>
      </ol>
    </div>
  </section>

  <DonateBand title="موّل مقعدًا تدريبيًا لشاب يبحث عن عمله الأول." />
</template>
