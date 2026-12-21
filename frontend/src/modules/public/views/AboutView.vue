<script setup lang="ts">
import { computed } from 'vue'
import { Flag, Quote, Telescope } from 'lucide-vue-next'
import PageHero from '../components/PageHero.vue'
import SectionHeading from '../components/SectionHeading.vue'
import DonateBand from '../components/DonateBand.vue'
import SiteImage from '../components/SiteImage.vue'
import { num } from '../content/sections'
import { valueColumns } from '../content/layout'
import { ed } from '../editing/bridge'
import { useSiteSections } from '../stores/sections'

const store = useSiteSections()
const s = computed(() => store.sections)
const valueCols = computed(() => valueColumns(s.value.values.items.length))

/**
 * Right to left: vision, mission (the dark middle card, no icon), aim.
 * Side cards (user request): blue / violet icons, orange titles.
 */
const pillars = computed(() => [
  { title: 'رؤيتنا', text: s.value.identity.vision, field: 'vision', icon: Telescope, iconColor: 'text-blue' },
  { title: 'رسالتنا', text: s.value.identity.mission_short, field: 'mission_short', icon: null, iconColor: '' },
  { title: 'هدفنا', text: s.value.identity.aim, field: 'aim', icon: Flag, iconColor: 'text-violet' },
])
const chairman = computed(() => s.value.board.members[0])
</script>

<template>
  <PageHero :title="s.about.page_title" :lead="s.about.page_lead ?? undefined" v-bind="ed('about', 'page_title')" />

  <!-- Vision / mission / aim (user's reference: three product cards). The middle card is the dark one:
       a photo under a dark overlay and white text. The side cards are white
       with a blue / violet outline icon and an orange title. Stacked in reading order on mobile.
       lg+: a subgrid (icon / title / text rows), so the three titles and the three texts start on
       the same line across the cards; the middle card keeps an empty icon row. -->
  <section class="mx-auto max-w-content px-6 py-16 md:py-24">
    <ul class="grid gap-6 lg:grid-cols-3 lg:gap-y-0">
      <li
        v-for="(p, i) in pillars"
        :key="p.title"
        :class="[
          'relative flex flex-col items-center overflow-hidden p-8 text-center md:p-10',
          'lg:row-span-3 lg:grid lg:grid-rows-subgrid lg:items-start lg:justify-items-center',
          i === 1 ? 'theme-dark' : 'border border-line bg-surface',
        ]"
      >
        <template v-if="i === 1">
          <SiteImage :src="s.about.mission_image" label="فريق الجمعية في ورشة عمل" bare class="absolute inset-0" />
          <div class="absolute inset-0 bg-overlay/85" aria-hidden="true" />
          <span class="hidden size-8 lg:block" aria-hidden="true" />
        </template>
        <component
          :is="p.icon"
          v-else
          :size="32"
          :stroke-width="1.5"
          :class="['relative', p.iconColor]"
          aria-hidden="true"
        />
        <h2 :class="['relative text-2xl font-bold', i === 1 ? 'lg:mt-6' : 'mt-6 text-orange']">{{ p.title }}</h2>
        <!-- The mission is the longest text: a step smaller than the side cards -->
        <p
          :class="['relative mt-4 text-ink', i === 1 ? 'text-md' : 'text-lg font-medium']"
          v-bind="ed('identity', p.field)"
        >
          {{ p.text }}
        </p>
      </li>
    </ul>

    <!-- Highlights (figures the association supplies in the CMS; hidden while there are none):
         a plain row of large figures split by thin rules, no cards. -->
    <dl v-if="s.about.highlights.length" class="mt-16 flex flex-wrap justify-center border-y border-line" v-bind="ed('about', 'highlights')">
      <div
        v-for="(h, i) in s.about.highlights"
        :key="i"
        class="w-1/2 border-line px-6 py-8 text-center sm:w-1/3 lg:flex-1 lg:border-s lg:first:border-s-0"
      >
        <dd class="font-heading text-3xl leading-none font-extrabold">{{ h.value }}</dd>
        <dt class="mt-3 text-sm text-ink-muted">{{ h.label }}</dt>
      </div>
    </dl>
  </section>

  <!-- Values: same design as the home page's values band (user request): dark band, centered two-tone
       title, then five columns split by thin lines: outlined coral number, title, short text. -->
  <section class="theme-dark">
    <div class="mx-auto max-w-content px-6 py-16 md:py-24">
      <SectionHeading title="قيمنا المؤسسية" :lead="s.about.values_lead ?? undefined" center v-bind="ed('about', 'values_lead')" />

      <!-- Same balanced rows as the home page: up to five on one row, more wrap (centered last row) -->
      <ol class="mt-12 flex flex-wrap justify-center gap-y-10 md:mt-16">
        <!-- Phone: centered, a top rule between items; sm+: start-aligned columns split by side rules -->
        <li
          v-for="(v, i) in s.values.items"
          :key="i"
          :class="[
            'w-full border-t border-line pt-8 text-center sm:w-1/2 sm:border-t-0 sm:border-s sm:ps-6 sm:pe-4 sm:pt-0 sm:text-start',
            valueCols.width,
          ]"
        >
          <span class="text-outline block font-heading text-5xl leading-none font-extrabold" aria-hidden="true">
            {{ num(i) }}
          </span>
          <h3
            :class="['mt-8 text-xl font-bold', valueCols.cols >= 5 && 'whitespace-nowrap lg:text-lg xl:text-xl']"
            v-bind="ed('values', `items.${i}.title`)"
          >
            {{ v.title }}
          </h3>
          <p class="mt-3 text-sm text-ink-muted" v-bind="ed('values', `items.${i}.text`)">{{ v.text }}</p>
        </li>
      </ol>
    </div>
  </section>

  <!-- Chairman's message (reference 13-chairman-39) -->
  <section class="border-t border-line bg-surface">
    <div class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:items-center md:py-24">
      <!-- Generic space, no person (user request) -->
      <SiteImage
        :src="s.board.chairman_image"
        label="مكتب الجمعية"
        ratio="aspect-3/4"
        kind="place"
        :index="1"
        class="md:col-span-4"
        v-bind="ed('board', 'chairman_image')"
      />
      <!-- Centered on mobile, start-aligned beside the photo from md up (user request) -->
      <div class="text-center md:col-span-7 md:col-start-6 md:text-start">
        <Quote :size="32" :stroke-width="1.5" class="mx-auto text-spark md:mx-0" aria-hidden="true" />
        <h2 class="mt-4 text-2xl font-bold">كلمة رئيس مجلس الإدارة</h2>
        <p class="mt-6 font-heading text-xl leading-normal whitespace-pre-line" v-bind="ed('board', 'chairman_message')">{{ s.board.chairman_message }}</p>
        <template v-if="chairman">
          <p class="mt-8 font-bold">{{ chairman.name }}</p>
          <p class="text-ink-muted">{{ chairman.role }}</p>
        </template>
        <!-- Same square button as the home page: navy, coral fills from the center on hover -->
        <RouterLink
          :to="{ name: 'board' }"
          class="group relative mt-8 inline-flex h-12 items-center gap-3 overflow-hidden bg-navy px-8 text-sm font-medium text-white active:translate-y-px"
        >
          <span class="fill-center absolute inset-0 bg-accent" aria-hidden="true" />
          <span class="relative">مجلس الإدارة والفريق</span>
        </RouterLink>
      </div>
    </div>
  </section>

  <DonateBand flush />
</template>
