<script setup lang="ts">
import { computed, onMounted, ref, type Component } from 'vue'
import type { RouteLocationRaw } from 'vue-router'
import { ArrowLeft, FileText, History, Image, Mail, RotateCw, Users } from 'lucide-vue-next'
import PageHead from '../components/PageHead.vue'
import { sitePages } from '../content/schemas'
import { fullDate, timeAgo } from '../lib/format'
import { auditActions, auditSubject } from '../lib/audit'
import { pageIcons } from '../lib/pageIcons'
import { auditLogsApi, mediaApi, usersApi } from '../api'
import { useAuthStore } from '../stores/auth'
import { useCmsSections } from '../stores/sections'
import { useInbox } from '../composables/useInbox'
import type { AuditLog } from '../types'

/**
 * Start screen: a row of real counts (each opens its screen), the site's pages with their last edit,
 * and the latest activity beside them. Every block shows only to users who may open what it links to.
 */
const auth = useAuthStore()
const store = useCmsSections()
const { unread } = useInbox()

const firstName = computed(() => (auth.user?.name ?? '').trim().split(/\s+/)[0] ?? '')
const edited = (keys: string[]) => store.lastEdit([...new Set(keys)] as never)
const siteEdit = computed(() => edited(sitePages.flatMap((p) => p.blocks.map((b) => b.section))))

// Counts: one small request each (per_page=1, the total only). A failed one shows «—».
const mediaTotal = ref<number | null>(null)
const usersTotal = ref<number | null>(null)
const activity = ref<AuditLog[] | null>(null)
const activityError = ref(false)

onMounted(() => {
  if (auth.can('content.manage')) void store.load()
  if (auth.can('media.view')) mediaApi.list({ per_page: 1 }).then((r) => (mediaTotal.value = r.meta.total), () => undefined)
  if (auth.can('users.manage')) usersApi.list({ per_page: 1 }).then((r) => (usersTotal.value = r.meta.total), () => undefined)
  if (auth.can('audit.view'))
    auditLogsApi.list({ per_page: 6 }).then(
      (r) => (activity.value = r.data),
      () => (activityError.value = true),
    )
})

interface Tile {
  key: string
  label: string
  value: number | null
  hint: string
  icon: Component
  to: RouteLocationRaw
  alert?: boolean
}
const tiles = computed<Tile[]>(() =>
  (<(Tile | false)[]>[
    auth.can('messages.view') && {
      key: 'messages',
      label: 'رسائل غير مقروءة',
      value: unread.value,
      hint: unread.value ? 'من نموذج «تواصل معنا»' : 'لا جديد في الرسائل',
      icon: Mail,
      to: { name: 'admin.messages' },
      alert: unread.value > 0,
    },
    auth.can('content.manage') && {
      key: 'pages',
      label: 'صفحات الموقع',
      value: sitePages.length,
      hint: siteEdit.value?.updated_at ? `آخر تعديل ${timeAgo(siteEdit.value.updated_at)}` : 'لم يُعدَّل شيء بعد',
      icon: FileText,
      to: { name: 'admin.site', params: { page: sitePages[0]?.key ?? 'home' } },
    },
    auth.can('media.view') && { key: 'media', label: 'ملفات الوسائط', value: mediaTotal.value, hint: 'صور وملفات PDF', icon: Image, to: { name: 'admin.media' } },
    auth.can('users.manage') && { key: 'users', label: 'المستخدمون', value: usersTotal.value, hint: 'حسابات لوحة التحكم', icon: Users, to: { name: 'admin.users' } },
  ]).filter((t): t is Tile => !!t),
)
</script>

<template>
  <section>
    <PageHead :title="firstName ? `أهلًا، ${firstName}` : 'لوحة التحكم'" description="عدّل نصوص الموقع وصوره وملفاته. يظهر التعديل للزوار فور الحفظ." />

    <!-- Headline counts -->
    <ul v-if="tiles.length" class="mb-8 grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
      <li v-for="t in tiles" :key="t.key">
        <RouterLink :to="t.to" class="card group flex h-full flex-col p-4 transition-colors duration-(--duration) ease-brand hover:border-ink-muted">
          <div class="flex items-center justify-between gap-3">
            <p class="min-w-0 truncate text-sm font-semibold text-ink-muted">{{ t.label }}</p>
            <component :is="t.icon" :size="20" :stroke-width="1.5" :class="['shrink-0', t.alert ? 'text-spark' : 'text-ink-muted']" aria-hidden="true" />
          </div>
          <p class="mt-3 font-heading text-2xl font-extrabold tabular-nums sm:text-3xl">
            <span v-if="t.value === null" class="skeleton inline-block h-8 w-12 align-middle" aria-label="يحمّل" />
            <template v-else>{{ t.value }}</template>
          </p>
          <p class="mt-1 flex items-center gap-1 text-xs text-ink-muted sm:text-sm">
            <span class="min-w-0 flex-1 truncate">{{ t.hint }}</span>
            <ArrowLeft :size="16" :stroke-width="1.5" class="shrink-0 transition-colors duration-(--duration) ease-brand group-hover:text-ink" aria-hidden="true" />
          </p>
        </RouterLink>
      </li>
    </ul>

    <div :class="['grid grid-cols-1 items-start gap-6', auth.can('audit.view') && auth.can('content.manage') && 'xl:grid-cols-3']">
      <!-- The site's pages -->
      <section v-if="auth.can('content.manage')" class="card xl:col-span-2" aria-labelledby="home-pages">
        <header class="flex items-center justify-between gap-3 border-b border-line px-6 py-4">
          <h2 id="home-pages" class="text-lg font-bold">صفحات الموقع</h2>
          <p class="text-sm text-ink-muted">بترتيب ظهورها في القائمة</p>
        </header>
        <div v-if="store.error" class="p-8 text-center" role="alert">
          <p class="font-semibold">تعذّر تحميل محتوى الموقع.</p>
          <p class="mt-1 text-sm text-ink-muted">{{ store.error }}</p>
          <button type="button" class="btn btn-outline btn-sm mt-4" @click="store.load(true)"><RotateCw /> حاول مرة أخرى</button>
        </div>
        <ul v-else class="divide-y divide-line">
          <li v-for="p in sitePages" :key="p.key">
            <RouterLink
              :to="{ name: 'admin.site', params: { page: p.key } }"
              class="group flex items-center gap-4 px-6 py-3 transition-colors duration-(--duration) ease-brand hover:bg-bg"
            >
              <span class="grid size-10 shrink-0 place-items-center rounded-sm bg-bg text-ink" aria-hidden="true">
                <component :is="pageIcons[p.key]" :size="20" :stroke-width="1.5" />
              </span>
              <div class="min-w-0 flex-1">
                <p class="font-semibold">{{ p.label }}</p>
                <p class="truncate text-sm text-ink-muted">{{ p.description }}</p>
              </div>
              <div class="hidden shrink-0 text-end text-xs text-ink-muted sm:block">
                <p>{{ p.blocks.length }} أجزاء</p>
                <p v-if="store.loading && !store.loaded" class="skeleton mt-1 h-4 w-24" aria-hidden="true" />
                <p v-else-if="edited(p.blocks.map((b) => b.section))">
                  {{ timeAgo(edited(p.blocks.map((b) => b.section))?.updated_at) }}
                  <template v-if="edited(p.blocks.map((b) => b.section))?.updated_by">· {{ edited(p.blocks.map((b) => b.section))?.updated_by?.name }}</template>
                </p>
                <p v-else>لم يُعدَّل بعد</p>
              </div>
              <ArrowLeft :size="18" :stroke-width="1.5" class="shrink-0 text-ink-muted transition-colors duration-(--duration) ease-brand group-hover:text-ink" aria-hidden="true" />
            </RouterLink>
          </li>
        </ul>
      </section>

      <!-- Latest activity -->
      <section v-if="auth.can('audit.view')" class="card" aria-labelledby="home-activity">
        <header class="flex items-center justify-between gap-3 border-b border-line px-6 py-4">
          <h2 id="home-activity" class="text-lg font-bold">آخر النشاط</h2>
          <RouterLink :to="{ name: 'admin.audit' }" class="text-sm font-semibold text-ink-muted hover:text-ink">السجل كاملًا</RouterLink>
        </header>
        <p v-if="activityError" class="p-6 text-sm text-ink-muted" role="alert">تعذّر تحميل النشاط.</p>
        <ul v-else-if="!activity" class="space-y-4 p-6" aria-busy="true">
          <li v-for="n in 5" :key="n" class="skeleton h-10" />
        </ul>
        <div v-else-if="!activity.length" class="flex flex-col items-center gap-2 p-10 text-center text-sm text-ink-muted">
          <History :size="20" :stroke-width="1.5" aria-hidden="true" />لا نشاط بعد.
        </div>
        <ol v-else class="space-y-5 p-6">
          <li v-for="log in activity" :key="log.id" class="flex gap-3">
            <span :class="['mt-2 size-2 shrink-0 rounded-full', log.action === 'login_failed' ? 'bg-danger' : 'bg-line-strong']" aria-hidden="true" />
            <div class="min-w-0 text-sm">
              <p>
                <span class="font-semibold">{{ log.user?.name ?? 'زائر' }}</span>
                {{ auditActions[log.action] ?? log.action }}
                <span v-if="auditSubject(log)" class="text-ink-muted">· {{ auditSubject(log) }}</span>
              </p>
              <time :datetime="log.created_at" :title="fullDate(log.created_at)" class="text-xs text-ink-muted">{{ timeAgo(log.created_at) }}</time>
            </div>
          </li>
        </ol>
      </section>

      <p v-if="!auth.can('content.manage') && !auth.can('audit.view') && !tiles.length" class="card p-6 text-ink-muted">اختر قسمًا من القائمة الجانبية.</p>
    </div>
  </section>
</template>
