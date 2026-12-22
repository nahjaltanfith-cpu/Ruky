<script setup lang="ts" generic="T extends string | number">
import { computed, nextTick, onBeforeUnmount, onMounted, ref, useId } from 'vue'
import { Check, ChevronDown } from 'lucide-vue-next'

/**
 * Custom single-select (user request: the shape of the Nahg manager's SelectMenu, in Ruqi tokens).
 * A trigger with the chosen label and a chevron that turns; a floating panel below with one row per
 * option, the chosen one bold with a check. Keyboard: arrows open and move, Enter/Space choose,
 * Escape and Tab close. Colors follow the surrounding theme (works inside `theme-dark`).
 * Give `id` and point a <label for> at it: a <button> is labelable.
 * Used for every dropdown on the site and in the dashboard (user request: all like the Nahg manager).
 */
const props = defineProps<{
  options: readonly { value: T; label: string }[]
  id?: string
  /** Extra classes for the trigger (height, padding, background). */
  triggerClass?: string
  /** The trigger's border comes from `triggerClass` (e.g. the dashboard's `.input`), not from here. */
  bordered?: boolean
  /** Rounded trigger and panel (the dashboard keeps its 8px corners; the site is square). */
  rounded?: boolean
  /** Shown when the value matches no option. */
  placeholder?: string
  ariaLabel?: string
  ariaInvalid?: boolean
  ariaDescribedby?: string
  disabled?: boolean
}>()
const model = defineModel<T>({ required: true })
/** Fires only when the user picks a different value (like a native <select>). */
const emit = defineEmits<{ change: [value: T] }>()

const listId = useId()
const root = ref<HTMLElement | null>(null)
const trigger = ref<HTMLButtonElement | null>(null)
const list = ref<HTMLUListElement | null>(null)
const open = ref(false)
const activeIndex = ref(0)

const matchIndex = computed(() => props.options.findIndex((o) => o.value === model.value))
const selectedIndex = computed(() => Math.max(matchIndex.value, 0))
const selectedLabel = computed(() =>
  matchIndex.value < 0 && props.placeholder !== undefined ? props.placeholder : (props.options[selectedIndex.value]?.label ?? ''),
)

function close() {
  open.value = false
}
async function show() {
  open.value = true
  activeIndex.value = selectedIndex.value
  await nextTick()
  list.value?.children[activeIndex.value]?.scrollIntoView({ block: 'nearest' })
}
function choose(index: number) {
  const option = props.options[index]
  if (!option) return
  const changed = option.value !== model.value
  model.value = option.value
  if (changed) emit('change', option.value)
  close()
  trigger.value?.focus()
}
function move(step: number) {
  const count = props.options.length
  activeIndex.value = (activeIndex.value + step + count) % count
  list.value?.children[activeIndex.value]?.scrollIntoView({ block: 'nearest' })
}
function onKeydown(e: KeyboardEvent) {
  if (props.disabled) return
  if (!open.value) {
    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
      e.preventDefault()
      show()
    }
    return
  }
  if (e.key === 'ArrowDown') {
    e.preventDefault()
    move(1)
  } else if (e.key === 'ArrowUp') {
    e.preventDefault()
    move(-1)
  } else if (e.key === 'Enter' || e.key === ' ') {
    e.preventDefault()
    choose(activeIndex.value)
  } else if (e.key === 'Escape') {
    e.stopPropagation()
    close()
  } else if (e.key === 'Tab') close()
}

function onDocumentDown(e: MouseEvent) {
  if (open.value && !root.value?.contains(e.target as Node)) close()
}
onMounted(() => document.addEventListener('mousedown', onDocumentDown))
onBeforeUnmount(() => document.removeEventListener('mousedown', onDocumentDown))
</script>

<template>
  <div ref="root" class="relative" @keydown="onKeydown">
    <button
      :id="id"
      ref="trigger"
      type="button"
      aria-haspopup="listbox"
      :aria-expanded="open"
      :aria-controls="listId"
      :aria-label="ariaLabel"
      :aria-invalid="ariaInvalid || undefined"
      :aria-describedby="ariaDescribedby"
      :disabled="disabled"
      :class="[
        'flex w-full cursor-pointer items-center justify-between gap-3 border text-start font-medium text-ink',
        'transition-colors duration-(--duration) ease-brand disabled:cursor-not-allowed disabled:opacity-45',
        !bordered && ['hover:border-line-strong', open ? 'border-line-strong' : 'border-transparent'],
        rounded && 'rounded-sm',
        triggerClass,
      ]"
      @click="open ? close() : show()"
    >
      <span :class="['truncate', matchIndex < 0 && placeholder !== undefined && 'text-ink-muted']">{{ selectedLabel }}</span>
      <ChevronDown
        :size="20"
        :stroke-width="1.5"
        :class="['shrink-0 text-ink-muted transition-transform duration-(--duration) ease-brand', open && 'rotate-180']"
        aria-hidden="true"
      />
    </button>

    <ul
      v-if="open"
      :id="listId"
      ref="list"
      role="listbox"
      :aria-activedescendant="`${listId}-${activeIndex}`"
      :class="[
        'absolute start-0 top-full z-30 mt-2 max-h-72 w-max max-w-sm min-w-full overflow-y-auto border border-line bg-surface py-2 shadow-1',
        rounded && 'rounded-sm',
      ]"
    >
      <li
        v-for="(option, index) in options"
        :id="`${listId}-${index}`"
        :key="String(option.value)"
        role="option"
        :aria-selected="option.value === model"
        :class="[
          'flex cursor-pointer items-center justify-between gap-6 px-5 py-3 text-sm',
          index === activeIndex ? 'bg-bg text-ink' : 'text-ink-muted',
          option.value === model && 'font-bold text-ink',
        ]"
        @mousemove="activeIndex = index"
        @click="choose(index)"
      >
        <span class="truncate">{{ option.label }}</span>
        <Check v-if="option.value === model" :size="16" :stroke-width="2" class="shrink-0 text-spark" aria-hidden="true" />
      </li>
    </ul>
  </div>
</template>
