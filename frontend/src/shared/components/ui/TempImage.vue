<script setup lang="ts">
import { computed } from 'vue'

/**
 * Temporary stock photo (Unsplash) standing in for the association's own photos, so the layout can be
 * judged with real imagery. Replace with real photos before launch.
 * `ratio` is a Tailwind aspect class (aspect-video, aspect-square, aspect-3/4 ...).
 * No photo shows people (user rule: no women; offices and laptops instead). `kind="place"` picks a room,
 * otherwise an office or desk scene; `kind="person"` is kept for old callers and uses the scenes.
 * The photo is picked from `index` when given (lists), otherwise from the label, so it stays stable.
 */
const props = withDefaults(
  defineProps<{
    label: string
    ratio?: string
    tone?: 'sand' | 'white'
    kind?: 'scene' | 'person' | 'place'
    index?: number
    /** Full-bleed background: no radius, no ratio, fills the parent. */
    bare?: boolean
  }>(),
  { ratio: 'aspect-4/3', tone: 'sand', kind: 'scene' },
)

/*
 * User rule (2026-12-21): no photos of women. Until real photos of the association arrive, every
 * placeholder is an office, a meeting room or a laptop on a desk, with no people at all; each one
 * below was checked by eye. Order: room, laptop, laptop, ... so a program collage (3 in a row)
 * gets one tall room and two desk shots.
 */
const scenes = [
  '1431540015161-0bf868a2d407', // conference room, long table
  '1460925895917-afdab827c52f', // laptop with charts
  '1496181133206-80ce9b88a853', // laptop on a wooden desk
  '1462826303086-329426d1aef5', // long meeting room
  '1497032628192-86f99bcd76bc', // desk from above: laptop, coffee, notebook
  '1497215842964-222b430dc094', // desk with computer by the window
  '1497215728101-856f4ea42174', // workspace with plants
  '1498050108023-c5249f4df085', // laptop with code, white desk
  '1499750310107-5fef28a66643', // laptop, coffee, phone on a wooden desk
  '1497366216548-37526070297c', // office corridor
  '1517694712202-14dd9538aa97', // laptop with code, plant
  '1525547719571-a2d4ac8945e2', // laptop close-up
  '1497366754035-f200968a6e72', // glass-walled office
  '1593642632559-0c6d3fc62b89', // laptop and screen by the window
  '1497366811353-6870744d04b2', // open meeting space
  '1505409859467-3a796fd5798e', // lounge with sofas
  '1517502884422-41eaead166d4', // meeting room with a view
  '1524758631624-e2822e304c36', // lounge chairs
  '1519710164239-da123dc03ef4', // quiet white room
]

/** Generic spaces with no people (meeting room, office, workspace). */
const places = [
  '1497366811353-6870744d04b2',
  '1497215728101-856f4ea42174',
  '1497366216548-37526070297c',
  '1517502884422-41eaead166d4',
  '1431540015161-0bf868a2d407',
  '1505409859467-3a796fd5798e',
  '1497366754035-f200968a6e72',
]

/** No portraits: `kind="person"` falls back to the same people-free scenes. */
const people = scenes

const src = computed(() => {
  const pool = props.kind === 'person' ? people : props.kind === 'place' ? places : scenes
  let h = 2166136261
  for (const c of props.label) h = Math.imul(h ^ c.charCodeAt(0), 16777619) >>> 0
  const i = props.index ?? h
  return `https://images.unsplash.com/photo-${pool[i % pool.length]}?w=1200&q=70&auto=format&fit=crop`
})
</script>

<template>
  <div v-if="bare" class="overflow-hidden">
    <img :src="src" alt="" class="size-full object-cover" />
  </div>
  <!-- Square corners: the brand is built on squares (logo, pattern) -->
  <div v-else :class="['overflow-hidden', ratio, tone === 'sand' ? 'bg-surface-2' : 'bg-surface']">
    <img :src="src" :alt="label" loading="lazy" class="size-full object-cover" />
  </div>
</template>
