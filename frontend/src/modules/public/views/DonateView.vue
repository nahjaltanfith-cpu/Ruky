<script setup lang="ts">
import { computed, ref } from 'vue'
import PageHero from '../components/PageHero.vue'
import SectionHeading from '../components/SectionHeading.vue'
import ContactCard from '../components/ContactCard.vue'
import { num } from '../content/sections'
import { ed } from '../editing/bridge'
import { useSiteSections } from '../stores/sections'

/**
 * Support page (user request): no bank transfer details. Visitors pick a way to support, then write
 * through the contact card itself (user request: the same form as the contact page, about support):
 * the request type is «الدعم والتبرع» and a tile fills the subject with its way.
 */
const store = useSiteSections()
const d = computed(() => store.sections.donate)

const way = ref('')
/** A support tile puts its way in the form's subject and moves to the form. */
function pick(title: string) {
  way.value = title
  document.getElementById('support-form')?.scrollIntoView({ behavior: 'smooth', block: 'start' })
}
</script>

<template>
  <PageHero :title="d.page_title" :lead="d.page_lead ?? undefined" v-bind="ed('donate', 'page_title')" />

  <!-- Ways to support: each tile preselects its way in the form below -->
  <section class="mx-auto max-w-content px-6 py-16 md:py-24">
    <div v-bind="ed('donate', 'ways_title')">
      <SectionHeading eyebrow="طرق الدعم" :title="d.ways_title" />
    </div>
    <ol class="mt-12 grid gap-6 md:grid-cols-3" v-bind="ed('donate', 'ways')">
      <li v-for="(w, i) in d.ways" :key="i">
        <button
          type="button"
          :class="[
            'group block h-full w-full border-t-2 pt-6 text-start transition-colors duration-(--duration) ease-brand active:translate-y-px',
            way === w.title ? 'border-accent' : 'border-ink hover:border-ink-muted',
          ]"
          :aria-pressed="way === w.title"
          @click="pick(w.title)"
        >
          <span class="font-heading text-2xl font-extrabold text-accent-text">{{ num(i) }}</span>
          <span class="mt-2 block text-xl font-bold">{{ w.title }}</span>
          <span class="mt-2 block text-ink-muted">{{ w.text }}</span>
        </button>
      </li>
    </ol>
  </section>

  <!-- The contact card, about support (user request); the team calls back to arrange it -->
  <div id="support-form" class="scroll-mt-32">
    <ContactCard
      v-model:topic="way"
      :title="d.form_title"
      :lead="d.form_lead"
      type="support"
      :title-attrs="ed('donate', 'form_title')"
      :lead-attrs="ed('donate', 'form_lead')"
    />
  </div>
</template>
