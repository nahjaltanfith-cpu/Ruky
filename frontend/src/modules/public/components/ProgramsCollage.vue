<script setup lang="ts">
import SiteImage from './SiteImage.vue'
import type { ProgramItem } from '../content/sections'
import { ed } from '../editing/bridge'

/**
 * Programs, option A (user's reference: aircraft rows). One row per program across three columns:
 * a three-photo collage (one tall, two stacked), the text in the middle, the button on the far side.
 * The row order mirrors on every other program. Phone: collage, text, button stacked.
 */
defineProps<{ programs: ProgramItem[] }>()
</script>

<template>
  <section class="mx-auto max-w-content px-6 py-16 md:py-24">
    <template v-for="(p, i) in programs" :key="p.slug">
    <!-- Divider between programs (user request): one coral square in the middle, and two lines that
         fade out as they near it. No gradients (design system): each line breaks into shorter,
         fainter solid segments toward the square. -->
    <div v-if="i > 0" class="flex items-center gap-2" aria-hidden="true">
      <span class="h-px flex-1 bg-line-strong" />
      <span class="h-px w-12 bg-line-strong opacity-60" />
      <span class="h-px w-6 bg-line-strong opacity-40" />
      <span class="h-px w-3 bg-line-strong opacity-25" />
      <span class="mx-2 size-2.5 bg-spark" />
      <span class="h-px w-3 bg-line-strong opacity-25" />
      <span class="h-px w-6 bg-line-strong opacity-40" />
      <span class="h-px w-12 bg-line-strong opacity-60" />
      <span class="h-px flex-1 bg-line-strong" />
    </div>
    <article
      :id="p.slug"
      :class="[
        'grid scroll-mt-36 gap-8 md:grid-cols-12 md:items-center md:gap-6 lg:gap-8',
        i > 0 && 'pt-12 md:pt-16',
        i < programs.length - 1 && 'pb-12 md:pb-16',
      ]"
    >
      <!-- Collage: tall photo + two stacked; mirrored on odd rows. From md up, collage, text and
           button share one row (user request). -->
      <div
        :class="[
          'grid h-80 grid-cols-5 grid-rows-2 gap-2 md:col-span-5 md:row-start-1 lg:col-span-4 lg:h-96',
          i % 2 === 0 ? 'md:col-start-1' : 'md:col-start-8 lg:col-start-9',
        ]"
      >
        <!-- Explicit cells: the tall photo always sits on the row's outer edge. The program's own photos
             (up to three, from the CMS) fill the cells in order; placeholders fill the rest. -->
        <SiteImage
          :src="p.images[0]"
          :label="p.image_alt || p.title"
          :alt="p.image_alt || ''"
          :index="i * 3"
          bare
          v-bind="ed('programs', `items.${i}.images`)"
          :class="['col-span-3 row-span-2 row-start-1', i % 2 === 0 ? 'col-start-1' : 'col-start-3']"
        />
        <SiteImage
          :src="p.images[1]"
          :label="p.image_alt || p.title"
          :alt="p.image_alt || ''"
          :index="i * 3 + 1"
          bare
          v-bind="ed('programs', `items.${i}.images`)"
          :class="['col-span-2 row-start-1', i % 2 === 0 ? 'col-start-4' : 'col-start-1']"
        />
        <SiteImage
          :src="p.images[2]"
          :label="p.image_alt || p.title"
          :alt="p.image_alt || ''"
          :index="i * 3 + 2"
          bare
          v-bind="ed('programs', `items.${i}.images`)"
          :class="['col-span-2 row-start-2', i % 2 === 0 ? 'col-start-4' : 'col-start-1']"
        />
      </div>

      <!-- Every cell placed explicitly on row 1 (12 columns), mirrored on odd rows.
           md: collage 5 | text 5 | button 2.  lg+: collage 4 | text 6 | button 2, wide enough to keep
           each program title on one line (user request; measured ~450px at 32px for the longest). -->
      <div
        :class="[
          'md:col-span-5 md:row-start-1 lg:col-span-6',
          i % 2 === 0 ? 'md:col-start-6 lg:col-start-5' : 'md:col-start-3',
        ]"
      >
        <!-- One line from lg (user request). Text column: ~470px at lg, ~560px at xl+. Longest title
             «تأهيل ممارسي الموارد البشرية», shaped with HarfBuzz: 369px at 24px (text-xl), 492px at 32px (text-2xl). -->
        <h2
          class="font-heading text-xl leading-tight font-extrabold md:text-2xl lg:text-xl lg:whitespace-nowrap xl:text-2xl"
          v-bind="ed('programs', `items.${i}.title`)"
        >
          {{ p.title }}
        </h2>
        <p class="mt-4 text-ink-muted" v-bind="ed('programs', `items.${i}.summary`)">{{ p.summary }}</p>
        <ul class="mt-6 space-y-2 text-ink-muted">
          <li v-for="(pt, pi) in p.points" :key="pi" class="flex items-start gap-3" v-bind="ed('programs', `items.${i}.points.${pi}`)">
            <span class="mt-3 size-1.5 shrink-0 bg-spark" aria-hidden="true" />
            {{ pt }}
          </li>
        </ul>
      </div>

      <div
        :class="[
          'flex md:col-span-2 md:row-start-1',
          i % 2 === 0 ? 'md:col-start-11 md:justify-end' : 'md:col-start-1',
        ]"
      >
        <RouterLink
          :to="{ name: 'contact', query: { type: 'program' } }"
          class="group relative inline-flex h-12 shrink-0 items-center overflow-hidden bg-navy px-6 text-sm font-medium whitespace-nowrap text-white active:translate-y-px lg:px-8"
        >
          <span class="fill-center absolute inset-0 bg-accent" aria-hidden="true" />
          <span class="relative" v-bind="ed('programs', `items.${i}.cta_label`)">{{ p.cta_label }}</span>
        </RouterLink>
      </div>
    </article>
    </template>
  </section>
</template>
