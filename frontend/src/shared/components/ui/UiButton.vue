<script setup lang="ts">
import { computed } from 'vue'
import type { RouteLocationRaw } from 'vue-router'

/**
 * Buttons. `primary` is the single accent action per view (Donate on the public site).
 * Renders a RouterLink with `to`, an <a> with `href`, otherwise a <button>.
 */
const props = withDefaults(
  defineProps<{
    variant?: 'primary' | 'secondary' | 'quiet'
    size?: 'md' | 'lg'
    to?: RouteLocationRaw
    href?: string
    type?: 'button' | 'submit'
    disabled?: boolean
  }>(),
  { variant: 'primary', size: 'md', type: 'button', disabled: false },
)

const tag = computed(() => (props.to ? 'RouterLink' : props.href ? 'a' : 'button'))

const classes = computed(() => [
  'inline-flex items-center justify-center gap-2 rounded-sm font-body font-semibold whitespace-nowrap',
  'transition-colors duration-(--duration) ease-brand',
  'active:translate-y-px',
  'aria-disabled:cursor-not-allowed aria-disabled:opacity-45 aria-disabled:active:translate-y-0',
  props.size === 'lg' ? 'h-14 px-8 text-lg' : 'h-12 px-6 text-md',
  {
    primary: 'bg-accent text-on-accent hover:bg-accent-hover aria-disabled:hover:bg-accent',
    secondary:
      'border border-ink text-ink hover:bg-ink hover:text-bg aria-disabled:hover:bg-transparent aria-disabled:hover:text-ink',
    quiet: 'px-0 text-ink underline-offset-8 hover:underline aria-disabled:hover:no-underline',
  }[props.variant],
])
</script>

<template>
  <component
    :is="tag"
    :to="disabled ? undefined : to"
    :href="disabled ? undefined : href"
    :type="tag === 'button' ? type : undefined"
    :disabled="tag === 'button' ? disabled : undefined"
    :aria-disabled="disabled || undefined"
    :class="classes"
  >
    <slot />
  </component>
</template>
