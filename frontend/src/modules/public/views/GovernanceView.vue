<script setup lang="ts">
import { computed } from 'vue'
import { Download } from 'lucide-vue-next'
import PageHero from '../components/PageHero.vue'
import SectionHeading from '../components/SectionHeading.vue'
import FaqList from '../components/FaqList.vue'
import BylawsViewer from '../components/BylawsViewer.vue'
import { assetUrl, num } from '../content/sections'
import { ed } from '../editing/bridge'
import { useSiteSections } from '../stores/sections'

/**
 * Governance › the bylaws (nav: الحوكمة › اللائحة الأساسية). The section layout was approved by the
 * user: keep it. The bylaws themselves scroll in the frame (BylawsViewer); the licence and the other
 * files live on their own page (GovernanceFilesView, «ملفات الحوكمة»).
 * Everything here is edited in the dashboard (section «bylaws»): the document and its pages, the facts,
 * the parts and the questions.
 */
const store = useSiteSections()
const b = computed(() => store.sections.bylaws)
</script>

<template>
  <PageHero :title="b.page_title" :lead="b.page_lead ?? undefined" v-bind="ed('bylaws', 'page_title')" />

  <!-- 1. The bylaws, on their own: real cover on one side, what they contain and the actions on the other -->
  <section class="mx-auto grid max-w-content gap-16 px-6 py-16 md:py-24 lg:grid-cols-12 lg:items-center lg:gap-12">
    <!-- The bylaws themselves, scrollable, with an "open" corner button (dialog) -->
    <div class="relative mx-auto w-full max-w-sm lg:col-span-5 lg:col-start-8 lg:row-start-1 lg:max-w-none">
      <div class="absolute inset-0 -rotate-3 bg-sand" aria-hidden="true" />
      <BylawsViewer class="relative" :doc="b.document" :title="b.title" v-bind="ed('bylaws', 'document')" />
    </div>

    <div class="lg:col-span-6 lg:col-start-1 lg:row-start-1">
      <div class="flex items-center justify-between gap-4">
        <h2 class="font-heading text-2xl leading-tight font-extrabold md:text-3xl" v-bind="ed('bylaws', 'title')">{{ b.title }}</h2>
        <a
          :href="assetUrl(b.document.href)"
          download
          :aria-label="`تحميل ${b.title}`"
          :title="`تحميل ${b.title}`"
          class="inline-flex size-12 shrink-0 items-center justify-center text-accent-text transition-colors duration-300 ease-brand hover:text-ink focus-visible:text-ink active:translate-y-px"
        >
          <Download :size="28" :stroke-width="2.5" aria-hidden="true" />
        </a>
      </div>
      <p v-if="b.text" class="mt-4 text-lg text-ink-muted" v-bind="ed('bylaws', 'text')">{{ b.text }}</p>

      <dl v-if="b.facts.length" class="mt-8 grid gap-x-8 sm:grid-cols-2" v-bind="ed('bylaws', 'facts')">
        <div v-for="(f, i) in b.facts" :key="i" class="border-t border-line py-3">
          <dt class="text-sm text-ink-muted">{{ f.label }}</dt>
          <dd class="mt-1 font-semibold">{{ f.value }}</dd>
        </div>
      </dl>

      <template v-if="b.parts.length">
      <h3 class="mt-8 font-bold">أبواب اللائحة</h3>
      <ol class="mt-3 space-y-2" v-bind="ed('bylaws', 'parts')">
        <li v-for="(p, i) in b.parts" :key="i" class="flex items-baseline gap-3">
          <span class="font-heading text-sm font-bold text-accent-text">{{ num(i) }}</span>
          <span class="text-ink-muted">{{ p }}</span>
        </li>
      </ol>
      </template>
    </div>
  </section>

  <section v-if="b.faq.length" class="theme-dark">
    <div class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:py-24">
      <div class="md:col-span-4" v-bind="ed('bylaws', 'faq_title')">
        <SectionHeading :title="b.faq_title" />
      </div>
      <div class="md:col-span-7 md:col-start-6" v-bind="ed('bylaws', 'faq')">
        <FaqList :items="b.faq" white-answers />
      </div>
    </div>
  </section>
</template>
