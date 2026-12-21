<script setup lang="ts">
import { Flag, Quote, Telescope } from 'lucide-vue-next'
import TempImage from '@/shared/components/ui/TempImage.vue'
import PageHero from '../components/PageHero.vue'
import SectionHeading from '../components/SectionHeading.vue'
import DonateBand from '../components/DonateBand.vue'
import { aim, board, chairmanMessage, missionShort, values, vision } from '../content/site'

/**
 * Right to left: vision, mission (the dark middle card, no icon), aim.
 * Side cards (user request): blue / violet icons, orange titles.
 */
const pillars = [
  { title: 'رؤيتنا', text: vision, icon: Telescope, iconColor: 'text-blue' },
  { title: 'رسالتنا', text: missionShort, icon: null, iconColor: '' },
  { title: 'هدفنا', text: aim, icon: Flag, iconColor: 'text-violet' },
]

const num = (i: number) => String(i + 1).padStart(2, '0')
const chairman = board[0]!
</script>

<template>
  <PageHero
    title="من نحن"
    lead="جمعية رُقي لتمكين رأس المال البشري: نؤهّل الكفاءات الوطنية الشابة وممارسي الموارد البشرية بمهارات سوق العمل، مهارةً بعد مهارة."
  />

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
          <TempImage label="فريق الجمعية في ورشة عمل" bare class="absolute inset-0" />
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
        <p :class="['relative mt-4 text-ink', i === 1 ? 'text-md' : 'text-lg font-medium']">{{ p.text }}</p>
      </li>
    </ul>
  </section>

  <!-- Values: same design as the home page's values band (user request): dark band, centered two-tone
       title, then five columns split by thin lines: outlined coral number, title, short text. -->
  <section class="theme-dark">
    <div class="mx-auto max-w-content px-6 py-16 md:py-24">
      <SectionHeading title="قيمنا المؤسسية" lead="خمس قيم نرجع إليها في كل برنامج وكل شراكة." center />

      <ol class="mt-12 grid gap-y-10 sm:grid-cols-2 lg:grid-cols-5 md:mt-16">
        <!-- Phone: centered, a top rule between items; sm+: start-aligned columns split by side rules -->
        <li
          v-for="(v, i) in values"
          :key="v.title"
          class="border-t border-line pt-8 text-center sm:border-t-0 sm:border-s sm:ps-6 sm:pe-4 sm:pt-0 sm:text-start"
        >
          <span class="text-outline block font-heading text-5xl leading-none font-extrabold" aria-hidden="true">
            {{ num(i) }}
          </span>
          <h3 class="mt-8 text-xl font-bold whitespace-nowrap lg:text-lg xl:text-xl">{{ v.title }}</h3>
          <p class="mt-3 text-sm text-ink-muted">{{ v.text }}</p>
        </li>
      </ol>
    </div>
  </section>

  <!-- Chairman's message (reference 13-chairman-39) -->
  <section class="border-t border-line bg-surface">
    <div class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:items-center md:py-24">
      <!-- Generic space, no person (user request) -->
      <TempImage label="مكتب الجمعية" ratio="aspect-3/4" kind="place" :index="1" class="md:col-span-4" />
      <div class="md:col-span-7 md:col-start-6">
        <Quote :size="32" :stroke-width="1.5" class="text-spark" aria-hidden="true" />
        <h2 class="mt-4 text-2xl font-bold">كلمة رئيس مجلس الإدارة</h2>
        <p class="mt-6 font-heading text-xl leading-normal">{{ chairmanMessage }}</p>
        <p class="mt-8 font-bold">{{ chairman.name }}</p>
        <p class="text-ink-muted">{{ chairman.role }}</p>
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
