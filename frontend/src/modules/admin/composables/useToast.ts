import { ref } from 'vue'

export interface Toast {
  id: number
  tone: 'success' | 'error' | 'info'
  text: string
}

const toasts = ref<Toast[]>([])
let next = 1

function push(tone: Toast['tone'], text: string, ms = 4500): void {
  const id = next++
  toasts.value = [...toasts.value, { id, tone, text }]
  window.setTimeout(() => dismiss(id), ms)
}

function dismiss(id: number): void {
  toasts.value = toasts.value.filter((t) => t.id !== id)
}

/** Short messages that disappear on their own (after a save, an upload, an error). */
export function useToast() {
  return {
    toasts,
    dismiss,
    success: (text: string) => push('success', text),
    error: (text: string) => push('error', text, 7000),
    info: (text: string) => push('info', text),
  }
}
