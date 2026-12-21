<script setup lang="ts">
import { computed } from 'vue'
import PageHero from '../components/PageHero.vue'
import SectionHeading from '../components/SectionHeading.vue'
import FaqList from '../components/FaqList.vue'
import SiteImage from '../components/SiteImage.vue'
import { num } from '../content/sections'
import { ed } from '../editing/bridge'
import { useSiteSections } from '../stores/sections'

/** Volunteering: where to help, a photo, and the questions. Edited in the dashboard (section «volunteer»). */
const store = useSiteSections()
const v = computed(() => store.sections.volunteer)
/** «أسئلة شائعة» stays on one line (user request): a non-breaking space after its first word. */
const faqTitle = computed(() => v.value.faq_title.replace(' ', '\u00a0'))
</script>

<template>
  <PageHero :title="v.page_title" :lead="v.page_lead ?? undefined" v-bind="ed('volunteer', 'page_title')" />

  <!-- Areas: image beside a numbered list -->
  <section class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:items-start md:py-24">
    <div class="md:col-span-6">
      <div v-bind="ed('volunteer', 'areas_title')">
        <!-- Title centered on mobile, more room between its two lines so they don't touch (user request) -->
        <SectionHeading :title="v.areas_title" nowrap center="mobile" roomy-mobile />
      </div>
      <ol class="mt-10 border-t border-line">
        <li v-for="(a, i) in v.areas" :key="i" class="flex gap-6 border-b border-line py-6" v-bind="ed('volunteer', `areas.${i}.title`)">
          <span class="text-outline-ink font-heading text-5xl leading-none font-extrabold" aria-hidden="true">{{ num(i) }}</span>
          <div>
            <h3 class="text-xl font-bold">{{ a.title }}</h3>
            <p class="mt-1 text-ink-muted">{{ a.text }}</p>
          </div>
        </li>
      </ol>
    </div>
    <SiteImage
      :src="v.image"
      label="متطوع يرشد متدربين"
      ratio="aspect-3/4"
      class="md:col-span-5 md:col-start-8 md:mt-16"
      v-bind="ed('volunteer', 'image')"
    />
  </section>

  <!-- Dark FAQ section (user request) -->
  <section class="theme-dark">
    <div class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:py-24">
      <!-- Title and button centered on mobile, start-aligned from md up (user request) -->
      <div class="text-center md:col-span-4 md:text-start">
        <div v-bind="ed('volunteer', 'faq_title')">
          <SectionHeading :title="faqTitle" center="mobile" />
        </div>
        <!-- White button on navy; hover: coral fills from the center outward (the site's button) -->
        <RouterLink
          :to="{ name: 'contact', query: { type: 'volunteer' } }"
          class="group relative mt-8 inline-flex h-12 items-center gap-3 overflow-hidden bg-white px-8 text-sm font-bold text-navy transition-colors duration-300 ease-brand hover:text-white focus-visible:text-white active:translate-y-px"
        >
          <span class="fill-center absolute inset-0 bg-accent" aria-hidden="true" />
          <span class="relative">تواصل معنا</span>
        </RouterLink>
      </div>
      <div class="md:col-span-7 md:col-start-6" v-bind="ed('volunteer', 'faq')">
        <FaqList :items="v.faq" white-answers />
      </div>
    </div>
  </section>
</template>
