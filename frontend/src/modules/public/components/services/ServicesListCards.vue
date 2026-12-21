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
        class="theme-dark grid gap-6 p-6 md:grid-cols-12 md:items-center md:p-8"
      >
        <!-- White icon block on the navy card (user request). md+: it runs the card's full height and
             sits flush on its start edge (negative margins cancel the card padding). Phone: a square tile. -->
        <span
          class="flex size-14 items-center justify-center bg-white md:col-span-1 md:-my-8 md:-ms-8 md:size-auto md:self-stretch"
          aria-hidden="true"
          v-bind="ed('services', `items.${i}.icon`)"
        >
          <SiteIcon :name="s.icon" :image="s.icon_image" class="text-navy" />
        </span>
        <div class="md:col-span-8">
          <p class="text-sm">
            <span v-if="s.tags[0]" class="font-semibold text-accent-text">{{ s.tags[0] }}</span>
            <span class="text-ink-muted">{{ s.tags[0] ? ' · ' : '' }}خدمة {{ num(i) }}</span>
          </p>
          <h3 class="mt-1 text-xl font-bold md:text-2xl" v-bind="ed('services', `items.${i}.title`)">{{ s.title }}</h3>
          <p class="mt-1 text-ink-muted" v-bind="ed('services', `items.${i}.text`)">{{ s.text }}</p>
        </div>
        <ul class="flex flex-wrap gap-2 md:col-span-3 md:justify-end" v-bind="ed('services', `items.${i}.tags`)">
          <li v-for="t in s.tags.slice(1)" :key="t" class="bg-white px-3 py-1 text-sm font-medium text-navy">{{ t }}</li>
        </ul>
      </li>
    </ul>
  </section>
</template>
