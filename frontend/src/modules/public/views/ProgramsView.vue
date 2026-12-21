<script setup lang="ts">
import PageHero from '../components/PageHero.vue'
import ProgramsCollage from '../components/ProgramsCollage.vue'
import SectionHeading from '../components/SectionHeading.vue'
import DonateBand from '../components/DonateBand.vue'
import { computed } from 'vue'
import { num } from '../content/sections'
import { ed } from '../editing/bridge'
import { useSiteSections } from '../stores/sections'

const store = useSiteSections()
const programs = computed(() => store.sections.programs)
</script>

<template>
  <PageHero :title="programs.page_title" :lead="programs.page_lead ?? undefined" v-bind="ed('programs', 'page_title')" />

  <!-- Programs: rows of photo collage, text and button (chosen by the user over the dark-card option) -->
  <ProgramsCollage :programs="programs.items" />

  <!-- How partnership works (reference 12-steps-58) -->
  <section class="border-t border-line bg-surface">
    <div class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:py-24">
      <!-- Centered on mobile, start-aligned from md up (user request) -->
      <div class="text-center md:col-span-5 md:text-start">
        <div v-bind="ed('programs', 'partner_title')">
          <SectionHeading :title="programs.partner_title" :lead="programs.partner_lead ?? undefined" center="mobile" />
        </div>
        <!-- Our square button: navy, coral fills from the center on hover -->
        <RouterLink
          :to="{ name: 'contact', query: { type: 'partnership' } }"
          class="group relative mt-8 inline-flex h-12 items-center overflow-hidden bg-navy px-8 text-sm font-medium text-white active:translate-y-px"
        >
          <span class="fill-center absolute inset-0 bg-accent" aria-hidden="true" />
          <span class="relative">ابدأ الشراكة</span>
        </RouterLink>
      </div>
      <ol class="space-y-8 md:col-span-6 md:col-start-7" v-bind="ed('programs', 'partner_steps')">
        <li v-for="(s, i) in programs.partner_steps" :key="i" class="flex flex-col items-center gap-4 text-center md:flex-row md:items-start md:gap-6 md:text-start">
          <span class="flex size-12 shrink-0 items-center justify-center rounded-sm bg-navy font-heading text-lg font-bold text-ivory">{{ num(i) }}</span>
          <div>
            <h3 class="text-xl font-bold">{{ s.title }}</h3>
            <p class="mt-1 text-ink-muted">{{ s.text }}</p>
          </div>
        </li>
      </ol>
    </div>
  </section>

  <!-- Closing band (user request): build a program with Ruqi instead of the support call.
       flush: no ivory strip between the white section and the band. -->
  <DonateBand
    :text="programs.band_text ?? undefined"
    :title="programs.band_title"
    v-bind="ed('programs', 'band_title')"
    :action="{ to: { name: 'contact', query: { type: 'partnership' } }, label: 'اصنع برنامجك' }"
    flush
  />
</template>
