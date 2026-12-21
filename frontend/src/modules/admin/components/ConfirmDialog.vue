<script setup lang="ts">
import { nextTick, ref, watch } from 'vue'
import { useConfirm } from '../composables/useConfirm'

const { current, answer } = useConfirm()
const cancelBtn = ref<HTMLButtonElement | null>(null)

// Focus the safe choice first.
watch(current, async (v) => {
  if (v) {
    await nextTick()
    cancelBtn.value?.focus()
  }
})
</script>

<template>
  <Teleport to="body">
    <div
      v-if="current"
      class="adm fixed inset-0 z-60 grid place-items-center bg-navy/40 p-4"
      @click.self="answer(false)"
      @keydown.esc="answer(false)"
    >
      <div role="alertdialog" aria-modal="true" aria-labelledby="confirm-title" aria-describedby="confirm-text" class="card w-full max-w-md p-6 shadow-1">
        <h2 id="confirm-title" class="text-lg font-bold">{{ current.title }}</h2>
        <p id="confirm-text" class="mt-2 text-sm text-ink-muted">{{ current.message }}</p>
        <div class="mt-6 flex justify-end gap-2">
          <button ref="cancelBtn" type="button" class="btn btn-outline" @click="answer(false)">إلغاء</button>
          <button type="button" :class="['btn', current.danger ? 'btn-danger' : 'btn-primary']" @click="answer(true)">
            {{ current.confirmLabel }}
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>
