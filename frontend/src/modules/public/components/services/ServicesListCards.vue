<script setup lang="ts">
import { computed } from 'vue'
import SiteIcon from '../SiteIcon.vue'
import { num } from '../../content/sections'
import { ed } from '../../editing/bridge'
import { useSiteSections } from '../../stores/sections'

const store = useSiteSections()
const services = computed(() => store.sections.services.items)

/**
 * Services (chosen by the user from five options; reference: job-board list cards). One wide
 * navy card per service (user request: dark background), tags on raised navy-2: icon tile, coral label + service number, title, one line, and the
 * keyword tags on the far side (user request: in place of the old "request" link).
 * The card is not a link, so it has no hover state; requests go through the section below.
 */
</script>

<template>
  <section class="mx-auto max-w-content px-6 py-16 md:py-24">
    <ul class="space-y-4">
      <li
        v-for="(s, i) in services"
        :key="i"
        class="theme-dark flex flex-wrap items-center gap-x-4 gap-y-5 p-6 md:grid md:grid-cols-12 md:items-center md:gap-6 md:p-8"
      >
        <!-- White icon block on the navy card (user request). md+: it runs the card's full height and
             sits flush on its start edge (negative margins cancel the card padding). Phone: a square tile with
             the label and title beside it (user request); the line and the tags run full width below. -->
        <span
          class="flex size-14 shrink-0 items-center justify-center bg-white md:col-span-1 md:-my-8 md:-ms-8 md:size-auto md:self-stretch"
          aria-hidden="true"
          v-bind="ed('services', `items.${i}.icon`)"
        >
          <SiteIcon :name="s.icon" :image="s.icon_image" class="text-navy" />
        </span>
        <!-- Phone: `contents`, so the heading sits beside the icon and the line wraps under both; md+: one column -->
        <div class="contents md:col-span-8 md:block">
          <div class="min-w-0 flex-1">
            <!-- Label + service number: md+ only (user request: hidden on phones) -->
            <p class="hidden text-sm md:block">
              <span v-if="s.tags[0]" class="font-semibold text-accent-text">{{ s.tags[0] }}</span>
              <span class="text-ink-muted">{{ s.tags[0] ? ' · ' : '' }}خدمة {{ num(i) }}</span>
            </p>
            <h3 class="text-xl font-bold md:mt-1 md:text-2xl" v-bind="ed('services', `items.${i}.title`)">{{ s.title }}</h3>
          </div>
          <p class="w-full text-center text-ink-muted md:mt-1 md:text-start" v-bind="ed('services', `items.${i}.text`)">{{ s.text }}</p>
        </div>
        <ul class="flex w-full flex-wrap justify-center gap-2 md:col-span-3 md:w-auto md:justify-end" v-bind="ed('services', `items.${i}.tags`)">
          <li v-for="t in s.tags.slice(1)" :key="t" class="bg-white px-3 py-1 text-sm font-medium text-navy">{{ t }}</li>
        </ul>
      </li>
    </ul>
  </section>
</template>
