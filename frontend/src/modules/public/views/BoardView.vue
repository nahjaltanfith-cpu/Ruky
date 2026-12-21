<script setup lang="ts">
import { computed } from 'vue'
import { UserRound } from 'lucide-vue-next'
import PageHero from '../components/PageHero.vue'
import SectionHeading from '../components/SectionHeading.vue'
import { ed } from '../editing/bridge'
import { useSiteSections } from '../stores/sections'

/**
 * Board as a pyramid (user request: no portraits): the chairman (first member), then the others in rows
 * of four (lg+) or two (below lg). Edited in the dashboard: names and roles only, never ID numbers.
 */
const store = useSiteSections()
const board = computed(() => store.sections.board)
const chairman = computed(() => board.value.members[0])
const members = computed(() => board.value.members.slice(1))

const rows = (size: number) => {
  const out: { name: string; role: string; i: number }[][] = []
  members.value.forEach((m, i) => {
    if (i % size === 0) out.push([])
    out[out.length - 1]!.push({ ...m, i: i + 1 })
  })
  return out
}
const wide = computed(() => rows(4))
const narrow = computed(() => rows(2))

/* Static class names (Tailwind reads them from here). Columns have no gap, so column centers sit at
   1/(2n) … and the horizontal connector runs between the first and last center. The row is as wide as
   its cards: a row of two takes half the width, so its cards keep the size of a full row's. */
const cols: Record<number, string> = { 1: 'grid-cols-1', 2: 'grid-cols-2', 3: 'grid-cols-3', 4: 'grid-cols-4' }
const connector: Record<number, string> = { 1: 'hidden', 2: 'inset-x-1/4', 3: 'inset-x-1/6', 4: 'inset-x-1/8' }
const wideWidth: Record<number, string> = { 1: 'w-1/4', 2: 'w-1/2', 3: 'w-3/4', 4: 'w-full' }
const narrowWidth: Record<number, string> = { 1: 'w-1/2', 2: 'w-full' }
</script>

<template>
  <PageHero :title="board.page_title" :lead="board.page_lead ?? undefined" v-bind="ed('board', 'page_title')" />

  <!-- Board as an org-chart pyramid, no photos (user request): the chairman on a navy card at the top,
       thin connectors down to the rows of members. -->
  <!-- Term label («الدورة الأولى») hidden and top padding halved (user request); term_label stays in the data. -->
  <section class="mx-auto max-w-content px-6 pt-8 pb-16 md:pt-12 md:pb-24">
    <SectionHeading title="مجلس الإدارة" center />

    <div class="mx-auto mt-12 max-w-narrow md:mt-16 lg:max-w-content" v-bind="ed('board', 'members')">
      <div v-if="chairman" class="mx-auto w-full sm:w-1/2 sm:px-3 lg:w-1/4">
        <div class="theme-dark flex flex-col items-center p-5 text-center sm:p-6">
          <!-- White icon tile on the navy chairman card, no border (user request); bg-white is not remapped by theme-dark.
               Icon one step above the members' so the chairman stays first in the hierarchy. -->
          <span class="flex size-16 items-center justify-center bg-white" aria-hidden="true">
            <UserRound :size="40" :stroke-width="1.5" class="text-spark" />
          </span>
          <p class="mt-4 text-sm font-semibold text-ink-muted">{{ chairman.role }}</p>
          <p class="mt-1 font-bold">{{ chairman.name }}</p>
        </div>
      </div>

      <!-- lg+: rows of four -->
      <template v-for="(row, r) in wide" :key="`w${r}`">
        <span class="mx-auto hidden h-8 w-0.5 bg-black lg:block" aria-hidden="true" />
        <ul :class="['relative mx-auto hidden lg:grid', cols[row.length], wideWidth[row.length]]">
          <span :class="['absolute top-0 h-0.5 bg-black', connector[row.length]]" aria-hidden="true" />
          <li v-for="m in row" :key="m.i" class="flex flex-col items-center px-3">
            <span class="block h-6 w-0.5 bg-black" aria-hidden="true" />
            <div class="flex w-full flex-1 flex-col items-center border-3 border-navy bg-surface p-5 text-center">
              <span class="flex size-12 items-center justify-center" aria-hidden="true">
                <UserRound :size="32" :stroke-width="1.5" class="text-ink-muted" />
              </span>
              <p class="mt-3 text-sm font-semibold text-ink-muted">{{ m.role }}</p>
              <p class="mt-1 font-bold">{{ m.name }}</p>
            </div>
          </li>
        </ul>
      </template>

      <!-- sm to lg: rows of two -->
      <template v-for="(row, r) in narrow" :key="`n${r}`">
        <span class="mx-auto hidden h-8 w-0.5 bg-black sm:block lg:hidden" aria-hidden="true" />
        <ul :class="['relative mx-auto hidden sm:grid lg:hidden', cols[row.length], narrowWidth[row.length]]">
          <span :class="['absolute top-0 h-0.5 bg-black', connector[row.length]]" aria-hidden="true" />
          <li v-for="m in row" :key="m.i" class="flex flex-col items-center px-2 sm:px-3">
            <span class="block h-6 w-0.5 bg-black" aria-hidden="true" />
            <div class="flex w-full flex-1 flex-col items-center border-3 border-navy bg-surface p-4 text-center sm:p-5">
              <span class="flex size-12 items-center justify-center" aria-hidden="true">
                <UserRound :size="32" :stroke-width="1.5" class="text-ink-muted" />
              </span>
              <p class="mt-3 text-sm font-semibold text-ink-muted">{{ m.role }}</p>
              <p class="mt-1 font-bold">{{ m.name }}</p>
            </div>
          </li>
        </ul>
      </template>

      <!-- Phone: one full-width card per row, joined by a vertical connector (user request: no cramped pairs) -->
      <ul class="sm:hidden">
        <li v-for="(m, i) in members" :key="i" class="flex flex-col items-center">
          <span class="block h-6 w-0.5 bg-black" aria-hidden="true" />
          <div class="flex w-full flex-col items-center border-3 border-navy bg-surface p-6 text-center">
            <span class="flex size-12 items-center justify-center" aria-hidden="true">
              <UserRound :size="32" :stroke-width="1.5" class="text-ink-muted" />
            </span>
            <p class="mt-3 text-sm font-semibold text-ink-muted">{{ m.role }}</p>
            <p class="mt-1 font-bold">{{ m.name }}</p>
          </div>
        </li>
      </ul>
    </div>
  </section>
</template>
