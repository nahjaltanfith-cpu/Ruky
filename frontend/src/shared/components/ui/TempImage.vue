<script setup lang="ts">
import { computed } from 'vue'

/**
 * Temporary stock photo (Unsplash) standing in for the association's own photos, so the layout can be
 * judged with real imagery. Replace with real photos before launch.
 * `ratio` is a Tailwind aspect class (aspect-video, aspect-square, aspect-3/4 ...).
 * `kind="person"` picks a portrait (board members), `kind="place"` a generic space with no people,
 * otherwise a training / workplace scene.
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

const scenes = [
  '1522202176988-66273c2fd55f',
  '1552664730-d307ca884978',
  '1521737604893-d14cc237f11d',
  '1556761175-5973dc0f32e7',
  '1517245386807-bb43f82c33c4',
  '1531482615713-2afd69097998',
  '1542744173-8e7e53415bb0',
  '1524178232363-1fb2b075b655',
  '1600880292203-757bb62b4baf',
  '1551836022-d5d88e9218df',
  '1519389950473-47ba0277781c',
  '1556761175-b413da4baf72',
  '1515187029135-18ee286d815b',
  '1543269865-cbf427effbad',
]
const people = [
  '1560250097-0b93528c311a',
  '1519085360753-af0119f7cbe7',
  '1556157382-97eda2d62296',
  '1500648767791-00dcc994a43e',
  '1472099645785-5658abf4ff4e',
  '1590086782957-93c06ef21604',
  '1557862921-37829c790f19',
]

/** Generic spaces with no people (meeting room, office, workspace). */
const places = [
  '1497366811353-6870744d04b2',
  '1497215728101-856f4ea42174',
  '1497366216548-37526070297c',
  '1499750310107-5fef28a66643',
]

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
