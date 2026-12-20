import { reactive, ref } from 'vue'
import { useAsync } from '@/core/utils/useAsync'
import { publicApi } from '../api/content'
import type { ContactPayload } from '../types'

export function useContactForm() {
  const form = reactive<Required<ContactPayload>>({
    name: '',
    email: '',
    subject: '',
    message: '',
    website: '', // honeypot, bound to a hidden input
  })
  const sent = ref(false)
  const { loading, error, run } = useAsync(publicApi.contact)

  async function submit(): Promise<void> {
    sent.value = false
    await run({ ...form })
    if (!error.value) {
      sent.value = true
      Object.assign(form, { name: '', email: '', subject: '', message: '', website: '' })
    }
  }

  return { form, submit, sent, loading, error }
}
