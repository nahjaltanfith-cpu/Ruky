import { ref } from 'vue'
import { messagesApi } from '../api'

const unread = ref(0)

/** The number of unread contact messages, for the sidebar badge. Shared, refreshed on demand. */
export function useInbox() {
  async function refresh(): Promise<void> {
    try {
      unread.value = (await messagesApi.list({ unread: 1, per_page: 1 })).meta.total
    } catch {
      // The badge is a hint only: keep the last number on a failed request.
    }
  }
  return { unread, refresh }
}
