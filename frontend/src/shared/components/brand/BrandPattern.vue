<script setup lang="ts">
import { computed } from 'vue'

/**
 * Ruqi signature pattern (brand guide p.07).
 * A grid of squares with a gap of 1/4 square. Filled squares (acquired skills) grow denser
 * toward the left, which is "forward" in Arabic reading. Outlined squares are future skills.
 * Coral diamonds (sparks) stay under 5% of cells. Colors come from the `.pattern` class.
 * Deterministic: the same seed always draws the same grid.
 */
const props = withDefaults(
  defineProps<{
    cols?: number
    rows?: number
    seed?: number
    /** 0..1, how full the forward (left) edge gets. */
    density?: number
  }>(),
  { cols: 28, rows: 6, seed: 7, density: 0.85 },
)

const UNIT = 20
const GAP = UNIT / 4
const STEP = UNIT + GAP

function random(seed: number) {
  let t = seed >>> 0
  return () => {
    t += 0x6d2b79f5
    let r = Math.imul(t ^ (t >>> 15), 1 | t)
    r ^= r + Math.imul(r ^ (r >>> 7), 61 | r)
    return ((r ^ (r >>> 14)) >>> 0) / 4294967296
  }
}

type Cell = { x: number; y: number; kind: 'fill' | 'line' | 'spark' }

const cells = computed<Cell[]>(() => {
  const rand = random(props.seed)
  const out: Cell[] = []
  const maxSparks = Math.max(1, Math.floor(props.cols * props.rows * 0.04))
  let sparks = 0
  for (let c = 0; c < props.cols; c++) {
    // c = 0 is the left (forward) edge: densest.
    const forward = 1 - c / Math.max(1, props.cols - 1)
    const p = 0.12 + props.density * forward * forward
    for (let r = 0; r < props.rows; r++) {
      const roll = rand()
      const x = c * STEP
      const y = r * STEP
      if (roll < p) out.push({ x, y, kind: 'fill' })
      else if (sparks < maxSparks && rand() < 0.05) {
        out.push({ x, y, kind: 'spark' })
        sparks++
      } else out.push({ x, y, kind: 'line' })
    }
  }
  return out
})

const width = computed(() => props.cols * STEP - GAP)
const height = computed(() => props.rows * STEP - GAP)
const half = UNIT / 2
const sparkSize = UNIT * 0.72
</script>

<template>
  <svg
    :viewBox="`0 0 ${width} ${height}`"
    preserveAspectRatio="xMidYMid slice"
    aria-hidden="true"
    focusable="false"
    class="block h-full w-full"
  >
    <template v-for="(cell, i) in cells" :key="i">
      <rect
        v-if="cell.kind === 'fill'"
        :x="cell.x"
        :y="cell.y"
        :width="UNIT"
        :height="UNIT"
        fill="var(--pattern-fill)"
      />
      <rect
        v-else-if="cell.kind === 'line'"
        :x="cell.x + 0.75"
        :y="cell.y + 0.75"
        :width="UNIT - 1.5"
        :height="UNIT - 1.5"
        fill="none"
        stroke="var(--pattern-line)"
        stroke-width="1.5"
      />
      <rect
        v-else
        :x="cell.x + half - sparkSize / 2"
        :y="cell.y + half - sparkSize / 2"
        :width="sparkSize"
        :height="sparkSize"
        fill="var(--pattern-spark)"
        :transform="`rotate(45 ${cell.x + half} ${cell.y + half})`"
      />
    </template>
  </svg>
</template>
