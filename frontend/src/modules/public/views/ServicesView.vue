<script setup lang="ts">
import PageHero from '../components/PageHero.vue'
import FaqList from '../components/FaqList.vue'
import ServicesListCards from '../components/services/ServicesListCards.vue'
import { computed } from 'vue'
import { ed } from '../editing/bridge'
import { useSiteSections } from '../stores/sections'

const store = useSiteSections()
const page = computed(() => store.sections.services)

/* Request band: edited in the dashboard (services.request_* and faq). The title's last word is coral. */
const requestTitle = computed(() => {
  const t = page.value.request_title.trim()
  const i = t.lastIndexOf(' ')
  return i < 0 ? { before: '', mark: t } : { before: t.slice(0, i + 1), mark: t.slice(i + 1) }
})
</script>

<template>
  <PageHero :title="page.page_title" :lead="page.page_lead ?? undefined" v-bind="ed('services', 'page_title')" />

  <!-- Services as wide cards with an icon (chosen by the user from five options) -->
  <ServicesListCards />

  <!-- Request + FAQ (reference 18-faq-80), on a navy band (user request) -->
  <section class="theme-dark">
    <div class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:py-24">
      <!-- Title, text and button centered on mobile, start-aligned from md up; the FAQ stays as is (user request) -->
      <div class="text-center md:col-span-5 md:text-start">
        <!-- Smaller title on one line (user request). Sized to the column: ~230-330px wide at 20-24px. -->
        <h2
          class="font-heading text-xl leading-tight font-extrabold whitespace-nowrap sm:text-2xl md:text-xl lg:text-2xl"
          v-bind="ed('services', 'request_title')"
        >
          {{ requestTitle.before }}<span class="text-spark">{{ requestTitle.mark }}</span>
        </h2>
        <p class="mx-auto mt-4 max-w-narrow text-lg text-ink-muted md:mx-0" v-bind="ed('services', 'request_text')">{{ page.request_text }}</p>
        <!-- Our square button, white on navy (as in the support band): coral fills from the center on hover -->
        <RouterLink
          :to="{ name: 'contact', query: { type: 'consultation' } }"
          class="group relative mt-8 inline-flex h-12 items-center overflow-hidden bg-white px-8 text-sm font-bold text-navy transition-colors duration-300 ease-brand hover:text-white focus-visible:text-white active:translate-y-px"
        >
          <span class="fill-center absolute inset-0 bg-accent" aria-hidden="true" />
          <span class="relative" v-bind="ed('services', 'request_button')">{{ page.request_button }}</span>
        </RouterLink>
      </div>
      <!-- Hidden when every question is deleted in the dashboard -->
      <div v-if="page.faq.length" class="md:col-span-6 md:col-start-7" v-bind="ed('services', 'faq')">
        <FaqList :items="page.faq" />
      </div>
    </div>
  </section>
</template>
