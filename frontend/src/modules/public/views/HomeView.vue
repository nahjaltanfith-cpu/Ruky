<script setup lang="ts">
import { computed } from 'vue'
import { ArrowLeft, CircleCheckBig } from 'lucide-vue-next'
import type { RouteLocationRaw } from 'vue-router'
import goalPhoto from '@/assets/goal/goal.webp'
import SectionHeading from '../components/SectionHeading.vue'
import DonateBand from '../components/DonateBand.vue'
import HomeHero from '../components/HomeHero.vue'
import SiteImage from '../components/SiteImage.vue'
import SiteIcon from '../components/SiteIcon.vue'
import { num } from '../content/sections'
import { ed } from '../editing/bridge'
import { useSiteSections } from '../stores/sections'
import { valueColumns, programCell, isExternal } from '../content/layout'

const store = useSiteSections()
const s = computed(() => store.sections)

/** About section: vision first, then mission, both in full. */
const aboutPillars = computed(() => [
  { title: 'رؤيتنا', text: s.value.identity.vision, field: 'vision' },
  { title: 'رسالتنا', text: s.value.identity.mission, field: 'mission' },
])

/**
 * Strategic goals as tiles over a photo. The first tile is coral, the last navy, the rest white.
 * Hover: the site's center-out fill (navy, or coral on the navy tile); text turns white.
 */
const tileTones = {
  light: {
    tile: 'bg-surface text-ink',
    fill: 'bg-navy',
    icon: 'bg-spark text-white',
    text: 'text-ink-muted',
  },
  accent: {
    tile: 'bg-accent text-on-accent',
    fill: 'bg-navy',
    icon: 'bg-white text-accent',
    text: 'text-on-accent',
  },
  navy: {
    tile: 'theme-dark',
    fill: 'bg-accent',
    icon: 'bg-white text-navy',
    text: 'text-ink-muted',
  },
}
/** Where each of the five goal tiles leads (by position; the CMS edits title, icon and text). */
const goalLinks: RouteLocationRaw[] = [
  { name: 'programs' },
  { name: 'programs' },
  { name: 'services' },
  { name: 'about' },
  { name: 'about' },
]
const goalTiles = computed(() =>
  s.value.goals.items.map((g, i, all) => ({
    ...g,
    to: goalLinks[i] ?? { name: 'about' },
    tone: tileTones[i === 0 ? 'accent' : i === all.length - 1 ? 'navy' : 'light'],
  })),
)
const valueCols = computed(() => valueColumns(s.value.values.items.length))
const programCount = computed(() => s.value.programs.items.length)

/** Home section 7 (services + partnership) is hidden on request; set to true to show it again. */
const showOrgServices = false

const onHover = 'transition-colors duration-300 ease-brand group-hover:text-white group-focus-visible:text-white'
</script>

<template>
  <!-- 1. Hero: split navy / slanted coral (HomeHero) -->
  <HomeHero />

  <!-- 2. About (reference: "Personalized, Exceptional Care"): photo at the start (right), copy at the end (left).
       Two-tone title + lead, then vision and mission stacked (title, full text), then one button. -->
  <section class="mx-auto grid max-w-content gap-10 px-6 py-16 md:grid-cols-12 md:items-center md:gap-12 md:py-24">
    <!-- Mobile: the photo first (landscape), then centered copy; md+: start-aligned copy beside a portrait photo -->
    <div class="text-center md:col-span-6 md:col-start-7 md:row-start-1 md:text-start">
      <SectionHeading
        class="max-md:justify-center"
        title="من نحن"
        :lead="s.about.home_lead"
        v-bind="ed('about', 'home_lead')"
      />

      <div class="mt-10 grid gap-8">
        <div v-for="item in aboutPillars" :key="item.title">
          <h3 class="text-xl font-bold">{{ item.title }}</h3>
          <p class="mt-2 text-lg font-medium text-ink" v-bind="ed('identity', item.field)">{{ item.text }}</p>
        </div>
      </div>

      <!-- Navy button; hover: coral fills from the center outward -->
      <RouterLink
        :to="{ name: 'about' }"
        class="group relative mt-10 inline-flex h-12 items-center gap-3 overflow-hidden bg-navy px-8 text-sm font-medium text-white active:translate-y-px"
      >
        <span class="fill-center absolute inset-0 bg-accent" aria-hidden="true" />
        <span class="relative">اعرف المزيد عنّا</span>
      </RouterLink>
    </div>

    <SiteImage
      :src="s.about.home_image"
      label="قاعة اجتماعات"
      kind="place"
      :index="0"
      ratio="aspect-4/3 md:aspect-3/4"
      class="order-first md:order-0 md:col-span-5 md:col-start-1 md:row-start-1"
      v-bind="ed('about', 'home_image')"
    />
  </section>

  <!-- 3. Values (reference: "How booking works"): dark band, centered two-tone title,
       then columns split by thin lines: outlined coral number, title, short text.
       The CMS may add values: up to five share one row; more wrap into balanced rows (6 = 3 + 3,
       7 = 4 + 3, 8 = 4 + 4), and a shorter last row is centered. -->
  <section class="theme-dark">
    <div class="mx-auto max-w-content px-6 py-16 md:py-24">
      <SectionHeading title="قيمنا المؤسسية" center />

      <ol class="mt-12 flex flex-wrap justify-center gap-y-10 md:mt-16">
        <!-- Phone: centered, a top rule between items; sm+: start-aligned columns split by side rules -->
        <li
          v-for="(value, i) in s.values.items"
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
            {{ value.title }}
          </h3>
          <p class="mt-3 text-sm text-ink-muted" v-bind="ed('values', `items.${i}.text`)">{{ value.text }}</p>
        </li>
      </ol>
    </div>
  </section>

  <!-- 4. Strategic goals (reference: water tiles over a factory photo), light: a photo behind the start
       column, five tiles in a 3 x 2 grid; the empty cell (start, second row) lets the photo show through. -->
  <section class="mx-auto max-w-content px-6 py-16 md:py-24">
    <SectionHeading title="أهدافنا الاستراتيجية" center />

    <div class="relative mt-12">
      <!-- Goals photo (supplied by the user): behind the start column on lg+, a banner above the tiles below -->
      <SiteImage
        :src="s.goals.image"
        :fallback="goalPhoto"
        label="فريق عمل حول طاولة"
        bare
        class="absolute inset-y-0 start-0 hidden h-full w-1/2 lg:block"
        v-bind="ed('goals', 'image')"
      />
      <SiteImage
        :src="s.goals.image"
        :fallback="goalPhoto"
        label="فريق عمل حول طاولة"
        alt="فريق عمل حول طاولة"
        ratio="aspect-video"
        class="mb-2 w-full lg:hidden"
        v-bind="ed('goals', 'image')"
      />

      <ul class="relative grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
        <template v-for="(goal, i) in goalTiles" :key="i">
          <!-- Window onto the photo, with a quiet nod to Vision 2030 -->
          <li v-if="i === 3" class="hidden items-end p-8 lg:flex" aria-hidden="true">
            <span class="font-heading text-5xl leading-none font-extrabold text-white">2030</span>
          </li>
          <li class="flex">
            <RouterLink
              :to="goal.to"
              :class="[
                'group relative flex w-full flex-col items-center overflow-hidden p-8 text-center active:translate-y-px md:items-start md:text-start',
                goal.tone.tile,
              ]"
            >
              <span :class="['fill-center absolute inset-0', goal.tone.fill]" aria-hidden="true" />
              <span
                :class="['relative inline-flex size-12 items-center justify-center rounded-full', goal.tone.icon]"
                v-bind="ed('goals', `items.${i}.icon`)"
              >
                <SiteIcon :name="goal.icon" :image="goal.icon_image" />
              </span>
              <h3 :class="['relative mt-6 text-xl font-bold', onHover]" v-bind="ed('goals', `items.${i}.title`)">
                {{ goal.title }}
              </h3>
              <p :class="['relative mt-3 grow text-sm', goal.tone.text, onHover]" v-bind="ed('goals', `items.${i}.text`)">
                {{ goal.text }}
              </p>
              <span :class="['relative mt-6 inline-flex items-center gap-2 text-sm font-bold', onHover]">
                المزيد
                <ArrowLeft :size="16" :stroke-width="1.5" aria-hidden="true" />
              </span>
            </RouterLink>
          </li>
        </template>
      </ul>
    </div>
  </section>

  <!-- 5. Your path with us (reference: pricing cards, without prices): dark band, two bordered cards.
       Each card: audience label, a rule, a short text,
       "what it includes" as a check list, then one full-width button at the bottom. -->
  <section class="theme-dark">
    <div class="mx-auto max-w-content px-6 py-16 md:py-24">
      <SectionHeading title="مسارك معنا" center />

      <!-- Subgrid: both cards share the same 6 rows, so each part (title, text, "what it includes",
           buttons) starts on the same line in both, whatever the text length above it. -->
      <div class="mt-12 grid gap-6 md:mt-16 md:grid-cols-2 md:gap-y-0">
        <article
          v-for="(path, pi) in s.paths.items"
          :key="path.key"
          class="flex flex-col border border-white p-8 md:row-span-6 md:grid md:grid-rows-subgrid md:gap-y-0 md:p-10"
        >
          <h3 class="text-2xl font-bold" v-bind="ed('paths', `items.${pi}.label`)">{{ path.label }}</h3>

          <hr class="my-8 border-line" />

          <p class="text-ink-muted" v-bind="ed('paths', `items.${pi}.text`)">{{ path.text }}</p>

          <p class="mt-10 font-heading text-lg font-bold text-ink-muted">ما يشمله المسار:</p>
          <ul class="mt-6 space-y-4">
            <li
              v-for="(item, ii) in path.includes"
              :key="ii"
              class="flex items-center gap-3"
              v-bind="ed('paths', `items.${pi}.includes.${ii}`)"
            >
              <CircleCheckBig :size="24" :stroke-width="1.5" class="shrink-0 text-spark" aria-hidden="true" />
              {{ item }}
            </li>
          </ul>

          <div class="mt-10 flex flex-col justify-end">
            <!-- White button, full width; hover: coral fills from the center outward -->
            <component
              :is="isExternal(path.cta_link) ? 'a' : 'RouterLink'"
              v-bind="isExternal(path.cta_link) ? { href: path.cta_link, rel: 'noopener' } : { to: path.cta_link }"
              class="group relative flex h-14 items-center justify-center gap-3 overflow-hidden bg-white px-8 font-bold text-navy transition-colors duration-300 ease-brand hover:text-white focus-visible:text-white active:translate-y-px"
            >
              <span class="fill-center absolute inset-0 bg-accent" aria-hidden="true" />
              <span class="relative" v-bind="ed('paths', `items.${pi}.cta_label`)">{{ path.cta_label }}</span>
            </component>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- 6. Programs (reference: photo-top feature cards), light: our section header, then the programs:
       three white cards per row. A row that ends with one program shows it as one wide card (user request)
       whose photo takes the width of one column; a row that ends with two shares the width between them.
       Each card: photo, centered title, a short rule, the summary, one small button. -->
  <!-- No bottom padding: the support band right after it brings its own top spacing. -->
  <section class="mx-auto max-w-content px-6 pt-16 md:pt-24">
    <SectionHeading title="برامجنا التدريبية" center />

    <ul class="mt-12 grid gap-6 lg:grid-cols-6">
      <li
        v-for="(p, i) in s.programs.items"
        :key="p.slug"
        :class="[
          'flex flex-col border border-line bg-surface',
          programCell(i, programCount).cell,
        ]"
      >
        <div class="aspect-4/3">
          <SiteImage
            :src="p.image"
            :label="p.image_alt || p.title"
            :alt="p.image_alt || ''"
            kind="place"
            :index="i + 1"
            bare
            class="size-full"
            v-bind="ed('programs', `items.${i}.image`)"
          />
        </div>
        <div
          :class="[
            'flex grow flex-col items-center px-6 pt-6 pb-8 text-center',
            programCell(i, programCount).wide && 'lg:col-span-2 lg:justify-center lg:py-8',
          ]"
        >
          <h3 class="text-lg font-bold whitespace-nowrap" v-bind="ed('programs', `items.${i}.title`)">{{ p.title }}</h3>
          <hr class="my-5 w-12 border-line-strong" />
          <p
            :class="['text-sm text-ink-muted', programCell(i, programCount).wide ? 'max-w-narrow lg:grow-0' : 'grow']"
            v-bind="ed('programs', `items.${i}.summary`)"
          >
            {{ p.summary }}
          </p>
          <!-- Small navy button; hover: coral fills from the center outward -->
          <RouterLink
            :to="{ name: 'programs', hash: `#${p.slug}` }"
            class="group relative mt-6 inline-flex h-10 items-center overflow-hidden bg-navy px-5 text-sm font-medium text-white active:translate-y-px"
          >
            <span class="fill-center absolute inset-0 bg-accent" aria-hidden="true" />
            <span class="relative">تفاصيل البرنامج</span>
          </RouterLink>
        </div>
      </li>
    </ul>
  </section>

  <!-- 7. For organizations (hidden for now: flip showOrgServices to bring it back): the services as a plain list (no numbers: the values band already counts 01-05),
       then the partnership path as one white panel: pitch + button beside three short steps. -->
  <section v-if="showOrgServices" class="mx-auto max-w-content px-6 py-16 md:py-24">
    <SectionHeading
      title="خدماتنا للجهات"
      lead="نعمل مع الجهات الحكومية وغير الربحية على بناء ممارسات موارد بشرية مستدامة."
      :link="{ to: { name: 'services' }, label: 'كل الخدمات' }"
    />

    <ul class="mt-12 border-t border-line">
      <li
        v-for="sv in s.services.items"
        :key="sv.title"
        class="grid gap-4 border-b border-line py-8 md:grid-cols-12 md:items-baseline md:gap-6"
      >
        <h3 class="text-xl font-bold md:col-span-4">{{ sv.title }}</h3>
        <p class="text-ink-muted md:col-span-5">{{ sv.text }}</p>
        <ul class="flex flex-wrap gap-2 md:col-span-3 md:justify-end">
          <li v-for="t in sv.tags" :key="t" class="border border-line px-3 text-sm text-ink-muted">{{ t }}</li>
        </ul>
      </li>
    </ul>

    <div class="mt-16 grid gap-10 bg-surface p-8 md:grid-cols-12 md:p-12">
      <div class="md:col-span-4">
        <h3 class="text-2xl font-bold">كن شريك توظيف أو احتضان</h3>
        <p class="mt-3 text-ink-muted">استضف متدربين جاهزين للعمل، وشارك في تصميم برامج تلبي احتياجك الفعلي.</p>
        <!-- Navy button; hover: coral fills from the center outward -->
        <RouterLink
          :to="{ name: 'contact', query: { type: 'partnership' } }"
          class="group relative mt-8 inline-flex h-12 items-center gap-3 overflow-hidden bg-navy px-8 text-sm font-medium text-white active:translate-y-px"
        >
          <span class="fill-center absolute inset-0 bg-accent" aria-hidden="true" />
          <span class="relative">ابدأ الشراكة</span>
          <ArrowLeft :size="20" :stroke-width="1.5" class="relative" aria-hidden="true" />
        </RouterLink>
      </div>
      <ol class="grid gap-8 sm:grid-cols-3 md:col-span-8">
        <li v-for="(step, i) in s.programs.partner_steps" :key="i" class="border-s border-line ps-6">
          <span class="inline-flex size-10 items-center justify-center bg-navy font-heading font-bold text-ivory">
            {{ i + 1 }}
          </span>
          <h4 class="mt-4 text-lg font-bold">{{ step.title }}</h4>
          <p class="mt-2 text-sm text-ink-muted">{{ step.text }}</p>
        </li>
      </ol>
    </div>
  </section>

  <!-- 8. Primary action band: support (DonateBand) -->
  <DonateBand />
</template>
