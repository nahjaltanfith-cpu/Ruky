<script setup lang="ts">
import { computed } from 'vue'
import { Briefcase, GraduationCap, Target, UsersRound } from 'lucide-vue-next'
import SiteImage from './SiteImage.vue'
import { useSiteSections } from '../stores/sections'
import { assetUrl } from '../content/sections'
import { ed } from '../editing/bridge'
// Licensed cut-out supplied by the user on 2026-12-21 (WebP with transparency; source PNG stays local).
import heroPerson from '@/assets/hero/hero-person.webp'

/**
 * Home hero (reference: split fitness hero, mirrored for RTL). Right: navy over a photo with the headline,
 * the actions and the program chips. Left: a slanted coral panel with a photo and
 * floating fact cards. Cards carry only true values (program count, Vision 2030), never invented stats.
 */
/** Reference buttons: compact, square corners, same height; filled coral + quiet dark outline. */
const btn =
  'inline-flex h-12 items-center justify-center px-8 text-sm font-medium whitespace-nowrap transition-colors duration-(--duration) ease-brand active:translate-y-px'

const programIcons = [Briefcase, GraduationCap, UsersRound]
/** Mobile order of the chips: shortest title first, longest last (md+ keeps the content order). */
const mobileOrder = ['order-1', 'order-2', 'order-3']
/** Programs come from the CMS; the hero shows the first three. */
const store = useSiteSections()
const programs = computed(() => store.sections.programs.items)
// The cut-out figure: the one chosen in the dashboard, or the bundled one until then.
const heroSrc = computed(() => (store.sections.about.hero_image ? assetUrl(store.sections.about.hero_image) : heroPerson))
const chips = computed(() => {
  const first = programs.value.slice(0, 3)
  // Rank by title length (index breaks ties, so two equal titles still get different places).
  const rank = first
    .map((p, i) => ({ i, len: p.title.length }))
    .sort((a, b) => a.len - b.len || a.i - b.i)
    .map((r) => r.i)
  return first.map((p, i) => ({
    ...p,
    icon: programIcons[i],
    // Phone: the two shorter chips share a row, the longest takes the full row under them.
    // Class names stay whole literals so Tailwind can find them.
    order: [mobileOrder[rank.indexOf(i)], 'md:order-none', rank.indexOf(i) === 2 ? 'col-span-2 md:col-span-1' : ''],
  }))
})

/** Concentric ring sizes behind the hero photo (mobile → desktop). */
const rings = ['size-48 md:size-64', 'size-64 md:size-88', 'size-80 md:size-112']

/**
 * Two floating cards around the photo: icon + one short line. Only true values: the program count
 * comes from the content file, 2030 is the Vision year.
 */
const floatCards = computed(() => [
  // Positions are relative to the figure: top card starts mid-figure and runs right (toward the copy),
  // bottom card starts mid-figure and runs left.
  { icon: GraduationCap, text: `${programs.value.length} برامج تأهيلية`, pos: 'top-1/5 end-2/3', color: 'text-violet', to: { name: 'programs' } },
  { icon: Target, text: 'رؤية 2030', pos: 'bottom-1/12 start-7/12', color: 'text-blue', to: { name: 'about' } },
])
</script>

<template>
  <section class="theme-dark relative overflow-hidden">
    <!-- Backdrop photo under a solid navy veil -->
    <!-- The page's largest image (LCP): loaded first -->
    <SiteImage :src="store.sections.about.hero_bg_image" label="قاعة تدريب" bare priority class="absolute inset-0" v-bind="ed('about', 'hero_bg_image')" />
    <div class="absolute inset-0 bg-navy/85" aria-hidden="true" />

    <!-- Slanted coral panel (desktop) -->
    <div class="hero-slant absolute inset-y-0 end-0 hidden w-7/12 bg-spark md:block" aria-hidden="true" />

    <div class="relative mx-auto grid max-w-content gap-12 px-6 py-16 md:min-h-160 md:grid-cols-12 md:items-center md:pt-20 md:pb-32">
      <!-- Copy -->
      <!-- Mobile: centered copy; md+: start-aligned -->
      <div class="text-center md:col-span-6 md:text-start">
        <!-- Headline and paragraph edited in the dashboard (about.hero_title / hero_lead).
             The editor's line breaks apply from md up; on a phone the headline wraps on its own. -->
        <h1 class="text-2xl leading-normal font-extrabold md:text-3xl md:whitespace-pre-line" v-bind="ed('about', 'hero_title')">{{ store.sections.about.hero_title.trim() }}</h1>
        <p class="mx-auto mt-6 max-w-narrow text-lg text-ink-muted md:mx-0" v-bind="ed('about', 'hero_lead')">
          {{ store.sections.about.hero_lead }}
        </p>
        <div class="mt-10 flex flex-wrap items-center justify-center gap-3 md:justify-start">
          <!-- Hover: both buttons fill from the center outward. Phone: together they fill the row, each in
               proportion to its own width (grow); md+: natural width. -->
          <RouterLink :to="{ name: 'donate' }" :class="[btn, 'donate-btn group relative grow overflow-hidden bg-accent text-white md:grow-0']">
            <span
              class="fill-center absolute inset-0 bg-navy"
              aria-hidden="true"
            />
            <span class="relative">ادعم رُقي</span>
          </RouterLink>
          <RouterLink
            :to="{ name: 'programs' }"
            :class="[btn, 'group relative grow overflow-hidden border border-white bg-transparent md:grow-0 text-white hover:text-navy focus-visible:text-navy']"
          >
            <span
              class="fill-center absolute inset-0 bg-white"
              aria-hidden="true"
            />
            <span class="relative">تعرّف على برامجنا</span>
          </RouterLink>
        </div>

        <p class="mt-14 font-heading text-lg font-bold">برامجنا</p>
        <!-- md+: the three chips stay on one row and may run over into the visual column -->
        <ul class="relative z-10 mt-4 grid grid-cols-2 gap-3 md:flex md:w-max md:flex-nowrap">
          <li v-for="c in chips" :key="c.slug" :class="c.order">
            <RouterLink
              :to="{ name: 'programs', hash: `#${c.slug}` }"
              class="group relative flex h-full flex-col items-center justify-center gap-2 overflow-hidden bg-white px-2 py-3 text-sm font-medium whitespace-nowrap text-navy md:flex-row md:justify-start md:gap-3 md:px-4 transition-colors duration-300 ease-brand hover:text-white focus-visible:text-white active:translate-y-px"
            >
              <!-- White chip; hover is the inverse: a navy fill grows from the center outward, text and icon turn white -->
              <span class="fill-center absolute inset-0 bg-navy" aria-hidden="true" />
              <component
                :is="c.icon"
                :size="20"
                :stroke-width="1.5"
                class="relative text-spark transition-colors duration-300 ease-brand group-hover:text-white group-focus-visible:text-white"
                aria-hidden="true"
              />
              <span class="relative">{{ c.title }}</span>
            </RouterLink>
          </li>
        </ul>
      </div>

      <!-- Visual -->
      <!-- Hidden on mobile (user request): the copy carries the hero there. -->
      <div class="relative hidden min-w-0 rounded-md bg-spark p-8 md:block md:col-span-5 md:col-start-8 md:self-end md:bg-transparent md:p-0">
        <!-- Concentric ivory rings behind the photo (reference: GymUp hero): one shared center, growing diameter.
             Centered with left/translate, not inset+m-auto: auto margins stop centering once a ring is wider than this box. -->
        <span
          v-for="ring in rings"
          :key="ring"
          :class="['pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-ivory/40', ring]"
          aria-hidden="true"
        />
        <!-- Figure + cards share one box sized to the image, so the cards start on the figure itself -->
        <!-- "Zoomed" figure: the box keeps the hero's height, the image is taller and runs past the hero's
             bottom edge, which crops it (head to thighs, like the reference). md+: -mb-32 cancels the
             bottom padding so the crop line is the hero's edge. -->
        <div class="relative mx-auto flex h-104 w-full justify-center overflow-hidden md:-mb-32 md:w-fit md:h-144 md:translate-x-24 md:-translate-y-16 md:overflow-visible">
          <!-- Cut-out figure, no frame: floats over the rings. Editable in the dashboard (about.hero_image). -->
          <img :src="heroSrc" alt="" class="block h-160 w-auto max-w-none object-contain md:h-256" v-bind="ed('about', 'hero_image')" />

          <!-- Two floating cards, diagonally opposite: each begins mid-figure and runs outward -->
          <!-- Links with the hero's hover: a navy fill grows from the center outward, icon and text turn white -->
          <RouterLink
            v-for="card in floatCards"
            :key="card.text"
            :to="card.to"
            :class="[
              'group absolute hidden items-center gap-2 overflow-hidden bg-white py-2 ps-3 pe-4 text-navy shadow-float active:translate-y-px lg:flex',
              card.pos,
            ]"
          >
            <span class="fill-center absolute inset-0 bg-navy" aria-hidden="true" />
            <!-- Colored icon, no tile; violet / blue on purpose (outside the logo's navy/coral), decorative only -->
            <component
              :is="card.icon"
              :size="20"
              :stroke-width="1.5"
              :class="[
                'relative shrink-0 transition-colors duration-300 ease-brand group-hover:text-white group-focus-visible:text-white',
                card.color,
              ]"
              aria-hidden="true"
            />
            <span
              class="relative font-heading text-sm font-bold whitespace-nowrap transition-colors duration-300 ease-brand group-hover:text-white group-focus-visible:text-white"
              >{{ card.text }}</span
            >
          </RouterLink>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
/* `.fill-center` (the center-out hover) lives in styles/main.css. */
/* Once filled, the button itself turns navy so no coral hairline shows at the clipped edges. */
.donate-btn:hover,
.donate-btn:focus-visible {
  background-color: var(--color-navy);
  transition: background-color 0s linear 300ms;
}

/* Diagonal edge toward the copy: wider at the bottom, like the reference. Panel sits on the left. */
.hero-slant {
  clip-path: polygon(0 0, 70% 0, 100% 100%, 0 100%);
}
</style>
