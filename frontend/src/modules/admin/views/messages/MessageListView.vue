<script setup lang="ts">
import { computed, ref } from 'vue'
import { Inbox, Reply, Trash2 } from 'lucide-vue-next'
import { messagesApi } from '../../api'
import { useResourceList } from '../../composables/useResourceList'
import { useInbox } from '../../composables/useInbox'
import { useConfirm } from '../../composables/useConfirm'
import { useToast } from '../../composables/useToast'
import { useAuthStore } from '../../stores/auth'
import { fullDate, timeAgo } from '../../lib/format'
import type { ContactMessage } from '../../types'
import PageHead from '../../components/PageHead.vue'
import DrawerPanel from '../../components/DrawerPanel.vue'
import AdminPager from '../../components/AdminPager.vue'

/**
 * Inbox for the site's «تواصل معنا» form: newest first, unread marked, one message opens in the drawer
 * (which marks it read). Reply opens the mail app; delete asks first. Message text is shown as text only.
 */
const auth = useAuthStore()
const inbox = useInbox()
const toast = useToast()
const { confirm } = useConfirm()
const { filters, data, loading, error, reload, setPage } = useResourceList(messagesApi.list, { unread: 0 })

const onlyUnread = computed({
  get: () => filters.unread === 1,
  set: (v: boolean) => {
    filters.unread = v ? 1 : 0
    filters.page = 1
  },
})

const open = ref<ContactMessage | null>(null)
const opening = ref(false)

async function show(m: ContactMessage) {
  open.value = m
  if (m.read_at) return
  opening.value = true
  try {
    const read = await messagesApi.get(m.id)
    m.read_at = read.read_at
    open.value = read
    void inbox.refresh()
  } finally {
    opening.value = false
  }
}

const replyHref = computed(() => {
  const m = open.value
  if (!m) return ''
  const subject = encodeURIComponent(`رد: ${m.subject || 'رسالتك إلى جمعية رُقي'}`)
  return `mailto:${m.email}?subject=${subject}`
})

async function remove(m: ContactMessage) {
  const ok = await confirm({
    title: 'حذف الرسالة',
    message: `تُحذف رسالة «${m.name}» نهائيًا من اللوحة.`,
    confirmLabel: 'احذف',
    danger: true,
  })
  if (!ok) return
  try {
    await messagesApi.remove(m.id)
    open.value = null
    toast.success('حُذفت الرسالة.')
    await reload()
    void inbox.refresh()
  } catch {
    toast.error('تعذّر حذف الرسالة. حاول مرة أخرى.')
  }
}

/** The request type is sent as the subject prefix by the site's form («طلب شراكة: ...»). */
const firstLine = (text: string) => text.split('\n').find((l) => l.trim()) ?? ''
</script>

<template>
  <section>
    <PageHead title="رسائل التواصل" description="ما يرسله الزوار من نموذج «تواصل معنا» في الموقع، الأحدث أولًا.">
      <div class="seg" role="group" aria-label="عرض الرسائل">
        <button type="button" :aria-pressed="!onlyUnread" @click="onlyUnread = false">الكل</button>
        <button type="button" :aria-pressed="onlyUnread" @click="onlyUnread = true">
          غير المقروءة <span v-if="inbox.unread.value" class="num-badge">{{ inbox.unread.value }}</span>
        </button>
      </div>
    </PageHead>

    <p v-if="error" role="alert" class="card p-6 text-danger">تعذّر تحميل الرسائل. {{ error.message }}</p>

    <div v-else-if="!data && loading" class="card divide-y divide-line" aria-busy="true">
      <div v-for="n in 4" :key="n" class="flex gap-4 p-5"><span class="skeleton h-10 flex-1" /></div>
    </div>

    <div v-else-if="data && !data.data.length" class="card grid place-items-center gap-3 px-6 py-16 text-center">
      <Inbox :size="32" :stroke-width="1.5" class="text-ink-muted" aria-hidden="true" />
      <p class="font-semibold">{{ onlyUnread ? 'لا توجد رسائل غير مقروءة.' : 'لا توجد رسائل بعد.' }}</p>
      <p class="max-w-sm text-sm text-ink-muted">تصل هنا رسائل نموذج «تواصل معنا» في الموقع فور إرسالها.</p>
    </div>

    <ul v-else-if="data" class="card divide-y divide-line overflow-hidden">
      <li v-for="m in data.data" :key="m.id">
        <button
          type="button"
          class="flex w-full items-start gap-4 px-5 py-4 text-start transition-colors duration-(--duration) hover:bg-bg"
          @click="show(m)"
        >
          <span :class="['mt-2 size-2 shrink-0 rounded-full', m.read_at ? 'bg-transparent' : 'bg-accent']" aria-hidden="true" />
          <span class="min-w-0 flex-1">
            <span class="flex items-baseline justify-between gap-3">
              <span :class="['truncate', m.read_at ? 'font-medium' : 'font-bold']">
                {{ m.name }}<span v-if="!m.read_at" class="sr-only"> (غير مقروءة)</span>
              </span>
              <time :datetime="m.created_at" :title="fullDate(m.created_at)" class="shrink-0 text-xs text-ink-muted">
                {{ timeAgo(m.created_at) }}
              </time>
            </span>
            <span class="block truncate text-sm font-semibold">{{ m.subject || 'بدون موضوع' }}</span>
            <span class="block truncate text-sm text-ink-muted">{{ firstLine(m.message) }}</span>
          </span>
        </button>
      </li>
    </ul>
    <AdminPager v-if="data" :meta="data.meta" @change="setPage" />

    <DrawerPanel :open="!!open" :title="open?.subject || 'رسالة بدون موضوع'" :note="open ? fullDate(open.created_at) : ''" @close="open = null">
      <div v-if="open" class="space-y-6">
        <dl class="card divide-y divide-line">
          <div class="flex items-center justify-between gap-4 px-4 py-3">
            <dt class="text-sm text-ink-muted">من</dt>
            <dd class="font-semibold">{{ open.name }}</dd>
          </div>
          <div class="flex items-center justify-between gap-4 px-4 py-3">
            <dt class="text-sm text-ink-muted">البريد الإلكتروني</dt>
            <dd><a :href="`mailto:${open.email}`" dir="ltr" class="font-semibold hover:underline">{{ open.email }}</a></dd>
          </div>
        </dl>
        <div>
          <h3 class="label">الرسالة</h3>
          <p class="card whitespace-pre-line p-4 leading-body" dir="auto">{{ open.message }}</p>
        </div>
        <p v-if="opening" class="text-sm text-ink-muted">يعلّمها مقروءة…</p>
      </div>
      <template #footer>
        <button
          v-if="open && auth.can('messages.delete')"
          type="button"
          class="btn btn-danger-text me-auto"
          @click="remove(open)"
        >
          <Trash2 /> احذف
        </button>
        <button type="button" class="btn btn-outline" @click="open = null">إغلاق</button>
        <a :href="replyHref" class="btn btn-primary"><Reply /> رد بالبريد</a>
      </template>
    </DrawerPanel>
  </section>
</template>
