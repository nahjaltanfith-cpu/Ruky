<script setup lang="ts">
/**
 * Error illustration (user request: same composition as their reference, in Ruqi colors).
 * Original drawing: big "404" digits, a sitting robot with a crossed-out eye, gears, a plant
 * and an "ERROR" bubble. Colors come from tokens only; coral is mixed with the page color (peach tone), solid so the digits do not show through.
 */
const gears = [
  { x: 92, y: 66, r: 9 },
  { x: 318, y: 46, r: 7 },
  { x: 312, y: 196, r: 10 },
  { x: 372, y: 238, r: 7 },
]
</script>

<template>
  <svg viewBox="0 34 420 296" aria-hidden="true" focusable="false" class="block h-auto w-full" direction="ltr">
    <!-- Big digits behind the robot -->
    <text
      x="210"
      y="178"
      text-anchor="middle"
      class="font-heading"
      font-weight="800"
      font-size="172"
      fill="var(--color-line-strong)"
      fill-opacity=".55"
    >
      404
    </text>

    <!-- Dashed curls from the gears -->
    <g fill="none" stroke="var(--color-ink-muted)" stroke-opacity=".45" stroke-width="1.5" stroke-dasharray="3 4" stroke-linecap="round">
      <path d="M101 70 C125 80 118 100 140 104" />
      <path d="M310 52 C290 60 300 82 278 92" />
      <path d="M302 200 C285 214 300 232 280 244" />
      <path d="M366 232 C352 222 362 208 346 200" />
    </g>

    <!-- Gears -->
    <g v-for="(g, i) in gears" :key="i">
      <circle
        :cx="g.x"
        :cy="g.y"
        :r="g.r"
        fill="none"
        stroke="var(--color-ink-muted)"
        stroke-opacity=".75"
        :stroke-width="g.r * 0.7"
        :stroke-dasharray="`${g.r * 0.55} ${g.r * 0.42}`"
      />
      <circle :cx="g.x" :cy="g.y" :r="g.r * 0.72" fill="var(--color-ink-muted)" fill-opacity=".75" />
      <circle :cx="g.x" :cy="g.y" :r="g.r * 0.3" fill="var(--color-bg)" />
    </g>

    <!-- Spark diamond -->
    <rect x="356" y="104" width="9" height="9" fill="var(--color-spark)" transform="rotate(45 360.5 108.5)" />

    <!-- "ERROR" bubble -->
    <g>
      <path d="M318 176 l-14 12 l22 -4 z" style="fill: color-mix(in srgb, var(--color-spark) 30%, var(--color-bg))" />
      <ellipse cx="350" cy="160" rx="44" ry="25" style="fill: color-mix(in srgb, var(--color-spark) 30%, var(--color-bg))" />
      <text
        x="350"
        y="165"
        text-anchor="middle"
        class="font-heading"
        font-weight="700"
        font-size="14"
        fill="var(--color-accent-text)"
      >
        ERROR
      </text>
    </g>

    <!-- Plant in a vase -->
    <g>
      <g fill="none" stroke="var(--color-ink-muted)" stroke-width="1.5" stroke-linecap="round">
        <path d="M72 262 C70 240 60 226 52 214" />
        <path d="M76 262 C78 236 84 222 80 198" />
        <path d="M80 262 C86 246 96 238 104 232" />
      </g>
      <path d="M52 214 c-8 -6 -10 -16 -4 -22 c6 6 8 14 4 22 z" style="fill: color-mix(in srgb, var(--color-spark) 45%, var(--color-bg))" />
      <path d="M104 232 c4 -9 13 -12 20 -8 c-5 7 -12 10 -20 8 z" style="fill: color-mix(in srgb, var(--color-spark) 45%, var(--color-bg))" />
      <g fill="none" stroke="var(--color-spark)" stroke-width="1.5">
        <circle cx="80" cy="190" r="6" />
        <circle cx="72" cy="184" r="6" />
        <circle cx="88" cy="184" r="6" />
        <circle cx="76" cy="176" r="6" />
        <circle cx="85" cy="176" r="6" />
      </g>
      <circle cx="80" cy="182" r="3.5" fill="var(--color-spark)" />
      <path d="M60 262 h36 l-5 44 h-26 z" style="fill: color-mix(in srgb, var(--color-spark) 35%, var(--color-bg))" />
    </g>

    <!-- Floor -->
    <line x1="40" y1="306" x2="380" y2="306" stroke="var(--color-line-strong)" stroke-opacity=".45" stroke-width="1.5" />

    <!-- Robot -->
    <g>
      <!-- Raised arm with claw -->
      <path d="M170 232 C142 226 132 200 134 168" fill="none" style="stroke: color-mix(in srgb, var(--color-spark) 50%, var(--color-bg))" stroke-width="10" stroke-linecap="round" />
      <path d="M120 140 Q120 166 134 166 Q148 166 148 140" fill="none" style="stroke: color-mix(in srgb, var(--color-spark) 60%, var(--color-bg))" stroke-width="9" stroke-linecap="round" />

      <!-- Arm resting on the floor -->
      <path d="M258 236 C290 238 304 256 306 280" fill="none" style="stroke: color-mix(in srgb, var(--color-spark) 50%, var(--color-bg))" stroke-width="10" stroke-linecap="round" />
      <path d="M292 302 Q292 282 306 282 Q320 282 320 302" fill="none" style="stroke: color-mix(in srgb, var(--color-spark) 60%, var(--color-bg))" stroke-width="9" stroke-linecap="round" />

      <!-- Legs -->
      <rect x="138" y="268" width="50" height="38" rx="4" style="fill: color-mix(in srgb, var(--color-spark) 38%, var(--color-bg))" />
      <rect x="128" y="290" width="22" height="16" rx="3" style="fill: color-mix(in srgb, var(--color-spark) 50%, var(--color-bg))" />
      <rect x="232" y="276" width="44" height="30" rx="4" style="fill: color-mix(in srgb, var(--color-spark) 38%, var(--color-bg))" />

      <!-- Body -->
      <rect x="166" y="214" width="94" height="72" rx="8" style="fill: color-mix(in srgb, var(--color-spark) 42%, var(--color-bg))" />
      <rect x="184" y="230" width="58" height="34" rx="5" style="fill: color-mix(in srgb, var(--color-spark) 28%, var(--color-bg))" />
      <circle cx="200" cy="247" r="7" fill="none" style="stroke: color-mix(in srgb, var(--color-spark) 70%, var(--color-bg))" stroke-width="2" stroke-dasharray="2.5 2" />
      <circle cx="224" cy="247" r="5" fill="none" style="stroke: color-mix(in srgb, var(--color-spark) 70%, var(--color-bg))" stroke-width="2" stroke-dasharray="2.5 2" />

      <!-- Neck -->
      <rect x="196" y="200" width="34" height="14" fill="var(--color-ink-muted)" fill-opacity=".45" />
      <line x1="196" y1="205" x2="230" y2="205" stroke="var(--color-bg)" stroke-width="1.5" />
      <line x1="196" y1="209" x2="230" y2="209" stroke="var(--color-bg)" stroke-width="1.5" />

      <!-- Head -->
      <rect x="272" y="142" width="14" height="34" rx="4" style="fill: color-mix(in srgb, var(--color-spark) 60%, var(--color-bg))" />
      <rect x="148" y="118" width="128" height="84" rx="12" style="fill: color-mix(in srgb, var(--color-spark) 45%, var(--color-bg))" />

      <!-- Left eye: crossed out -->
      <circle cx="186" cy="160" r="22" fill="var(--color-bg)" style="stroke: color-mix(in srgb, var(--color-spark) 60%, var(--color-bg))" stroke-width="4" />
      <g stroke="var(--color-ink-muted)" stroke-width="5" stroke-linecap="round">
        <line x1="177" y1="151" x2="195" y2="169" />
        <line x1="195" y1="151" x2="177" y2="169" />
      </g>

      <!-- Right eye: half-closed -->
      <circle cx="242" cy="160" r="19" fill="var(--color-bg)" style="stroke: color-mix(in srgb, var(--color-spark) 60%, var(--color-bg))" stroke-width="4" />
      <path d="M223 158 A19 19 0 0 1 261 158 Z" style="fill: color-mix(in srgb, var(--color-spark) 55%, var(--color-bg))" />
      <line x1="230" y1="166" x2="250" y2="166" stroke="var(--color-ink-muted)" stroke-width="4" stroke-linecap="round" />
    </g>
  </svg>
</template>
