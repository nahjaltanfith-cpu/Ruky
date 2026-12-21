import { ref } from 'vue'

export interface ConfirmOptions {
  title: string
  message: string
  confirmLabel: string
  danger?: boolean
}

const current = ref<(ConfirmOptions & { resolve: (ok: boolean) => void }) | null>(null)

/** One question at a time, answered in <ConfirmDialog> (mounted once by the admin shells). */
export function useConfirm() {
  function confirm(options: ConfirmOptions): Promise<boolean> {
    current.value?.resolve(false)
    return new Promise((resolve) => {
      current.value = { ...options, resolve }
    })
  }
  function answer(ok: boolean): void {
    current.value?.resolve(ok)
    current.value = null
  }
  return { current, confirm, answer }
}
