<script setup lang="ts">
import { UserRound } from 'lucide-vue-next'
import PageHero from '../components/PageHero.vue'
import SectionHeading from '../components/SectionHeading.vue'
import { board } from '../content/site'

/** Board as a pyramid (user request: no portraits): chairman, then the officers, then the members. */
const chairman = board[0]!
const members = board.slice(1)
const tiers = [members.slice(0, 2), members.slice(2)]
</script>

<template>
  <PageHero
    title="مجلس الإدارة والفريق"
    lead="مجلس منتخب من الجمعية العمومية يضع التوجه ويراقب الأداء، وفريق تنفيذي يدير البرامج والشراكات."
  />

  <!-- Board as an org-chart pyramid, no photos (user request): the chairman on a navy card at the top,
       thin connectors down to the officers, then the members. Two columns with no gap, so each
       column's center sits at 25% / 75% and the horizontal connector (inset-x-1/4) meets both cards. -->
  <section class="mx-auto max-w-content px-6 py-16 md:py-24">
    <SectionHeading eyebrow="الدورة الأولى" title="مجلس الإدارة" center />

    <div class="mx-auto mt-12 max-w-narrow md:mt-16 lg:max-w-content">
      <div class="mx-auto w-1/2 px-2 sm:px-3 lg:w-1/4">
        <div class="theme-dark flex flex-col items-center p-5 text-center sm:p-6">
          <span class="flex size-12 items-center justify-center border border-line" aria-hidden="true">
            <UserRound :size="24" :stroke-width="1.5" class="text-spark" />
          </span>
          <p class="mt-4 text-sm font-semibold text-ink-muted">{{ chairman.role }}</p>
          <p class="mt-1 font-bold">{{ chairman.name }}</p>
        </div>
      </div>

      <span class="mx-auto block h-8 w-px bg-line-strong" aria-hidden="true" />

      <!-- lg+: the other four in one row under the chairman (user request). Four columns, no gap:
           centers at 1/8 ... 7/8, so the connector runs inset-x-1/8. -->
      <ul class="relative hidden grid-cols-4 lg:grid">
        <span class="absolute inset-x-1/8 top-0 h-px bg-line-strong" aria-hidden="true" />
        <li v-for="(m, i) in members" :key="i" class="flex flex-col items-center px-3">
          <span class="block h-6 w-px bg-line-strong" aria-hidden="true" />
          <div class="flex w-full flex-1 flex-col items-center border border-line bg-surface p-5 text-center">
            <span class="flex size-10 items-center justify-center border border-line" aria-hidden="true">
              <UserRound :size="20" :stroke-width="1.5" class="text-ink-muted" />
            </span>
            <p class="mt-3 text-sm font-semibold text-ink-muted">{{ m.role }}</p>
            <p class="mt-1 font-bold">{{ m.name }}</p>
          </div>
        </li>
      </ul>

      <!-- Below lg: four cards don't fit one row, so two rows of two -->
      <template v-for="(tier, t) in tiers" :key="t">
        <span v-if="t > 0" class="mx-auto block h-8 w-px bg-line-strong lg:hidden" aria-hidden="true" />
        <ul class="relative grid grid-cols-2 lg:hidden">
          <span class="absolute inset-x-1/4 top-0 h-px bg-line-strong" aria-hidden="true" />
          <li v-for="(m, i) in tier" :key="i" class="flex flex-col items-center px-2 sm:px-3">
            <span class="block h-6 w-px bg-line-strong" aria-hidden="true" />
            <div class="flex w-full flex-1 flex-col items-center border border-line bg-surface p-4 text-center sm:p-5">
              <span class="flex size-10 items-center justify-center border border-line" aria-hidden="true">
                <UserRound :size="20" :stroke-width="1.5" class="text-ink-muted" />
              </span>
              <p class="mt-3 text-sm font-semibold text-ink-muted">{{ m.role }}</p>
              <p class="mt-1 font-bold">{{ m.name }}</p>
            </div>
          </li>
        </ul>
      </template>
    </div>
  </section>
</template>
