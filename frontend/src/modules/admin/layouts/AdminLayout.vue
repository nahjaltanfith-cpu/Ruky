<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import {
  BookOpen,
  Briefcase,
  ChevronLeft,
  ExternalLink,
  FolderOpen,
  HandHelping,
  HeartHandshake,
  House,
  Info,
  LayoutDashboard,
  LogOut,
  Menu,
  MessageSquare,
  PencilLine,
  ScrollText,
  UsersRound,
  X,
} from 'lucide-vue-next'
import BrandLogo from '@/shared/components/brand/BrandLogo.vue'
import { useAuthStore } from '../stores/auth'
import { adminNavigation } from '../navigation'
import { useInbox } from '../composables/useInbox'
import { sitePage, sitePages } from '../content/schemas'
import ToastStack from '../components/ToastStack.vue'
import ConfirmDialog from '../components/ConfirmDialog.vue'
import '../admin.css'

/**
 * Dashboard shell (after sharah's DESIGN.md §2): a fixed sidebar on the right that follows the site's pages,
 * a slim top bar with the breadcrumb, the content at most 1080px wide. Below lg the sidebar is a drawer.
 */
const auth = useAuthStore()
const router = useRouter()
const route = useRoute()

onMounted(() => document.body.classList.add('adm'))
onBeforeUnmount(() => document.body.classList.remove('adm'))

/** Unread contact messages on «الرسائل», refreshed on every navigation (one small request). */
const inbox = useInbox()
watch(
  () => route.fullPath,
  () => {
    if (auth.can('messages.view')) void inbox.refresh()
  },
  { immediate: true },
)

const pageIcons: Record<string, typeof House> = {
  home: House,
  about: Info,
  board: UsersRound,
  programs: BookOpen,
  services: Briefcase,
  bylaws: ScrollText,
  governance: FolderOpen,
  volunteer: HandHelping,
  donate: HeartHandshake,
  contact: MessageSquare,
}
const canContent = computed(() => auth.can('content.manage'))
const manage = computed(() => adminNavigation.filter((item) => auth.canAny(item.permissions)))

const currentPage = computed(() =>
  route.name === 'admin.site' ? sitePage(String(route.params.page)) : route.name === 'admin.governance' ? sitePage('governance') : undefined,
)
const crumbs = computed(() => {
  if (route.name === 'admin.dashboard') return []
  if (currentPage.value) {
    const out = [{ label: 'صفحات الموقع' }, { label: currentPage.value.label, to: route.name === 'admin.governance' ? { name: 'admin.site', params: { page: 'governance' } } : undefined }]
    if (route.name === 'admin.governance') out.push({ label: 'مدير الملفات', to: undefined })
    return out
  }
  const item = adminNavigation.find((n) => n.route === route.name)
  return [{ label: item?.label ?? String(route.meta.title ?? '') }]
})
watch(
  crumbs,
  (c) => {
    document.title = `${c.at(-1)?.label || 'الرئيسية'} | لوحة تحكم رُقي`
  },
  { immediate: true },
)

// Sidebar as a drawer below lg
const open = ref(false)
watch(() => route.fullPath, () => (open.value = false))
const isMobile = ref(false)
let mq: MediaQueryList | null = null
const onMq = (e: MediaQueryListEvent | MediaQueryList) => {
  isMobile.value = e.matches
  if (!e.matches) open.value = false
}
const onKey = (e: KeyboardEvent) => {
  if (e.key === 'Escape') open.value = false
}
onMounted(() => {
  mq = window.matchMedia('(max-width: 1023.98px)')
  onMq(mq)
  mq.addEventListener('change', onMq)
  document.addEventListener('keydown', onKey)
})
onBeforeUnmount(() => {
  mq?.removeEventListener('change', onMq)
  document.removeEventListener('keydown', onKey)
})

async function logout(): Promise<void> {
  await auth.logout()
  await router.replace({ name: 'admin.login' })
}
const initial = computed(() => (auth.user?.name ?? '؟').trim().charAt(0))
</script>

<template>
  <div class="adm min-h-dvh lg:flex">
    <div v-if="open" class="fixed inset-0 z-40 bg-navy/30 lg:hidden" aria-hidden="true" @click="open = false" />
    <aside
      id="admin-sidebar"
      :class="[
        'z-50 flex h-dvh w-72 flex-col border-s border-line bg-surface max-lg:fixed max-lg:inset-y-0 max-lg:start-0 max-lg:shadow-1 max-lg:transition-transform max-lg:duration-200 lg:sticky lg:top-0 lg:w-64 lg:shrink-0',
        !open && 'max-lg:invisible max-lg:translate-x-full',
      ]"
      :inert="isMobile && !open ? true : undefined"
      aria-label="القائمة الرئيسية"
    >
      <div class="flex shrink-0 items-center gap-3 border-b border-line px-6 py-4">
        <RouterLink :to="{ name: 'admin.dashboard' }" class="flex min-w-0 flex-1 items-center rounded-sm" aria-label="لوحة التحكم، الرئيسية">
          <BrandLogo class="w-30" />
        </RouterLink>
        <button type="button" class="btn-icon lg:hidden" aria-label="إغلاق القائمة" title="إغلاق القائمة" @click="open = false"><X /></button>
      </div>

      <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-4" aria-label="أقسام لوحة التحكم">
        <ul>
          <li>
            <RouterLink :to="{ name: 'admin.dashboard' }" class="nav-item" :aria-current="route.name === 'admin.dashboard' ? 'page' : undefined">
              <LayoutDashboard aria-hidden="true" /> الرئيسية
            </RouterLink>
          </li>
        </ul>
        <div v-if="canContent">
          <p class="mb-1 px-3 text-xs font-semibold text-ink-muted">صفحات الموقع</p>
          <ul class="space-y-0.5">
            <li v-for="p in sitePages" :key="p.key">
              <RouterLink
                :to="{ name: 'admin.site', params: { page: p.key } }"
                class="nav-item"
                :aria-current="currentPage?.key === p.key ? 'page' : undefined"
              >
                <component :is="pageIcons[p.key]" aria-hidden="true" />
                <span class="min-w-0 flex-1 truncate">{{ p.label }}</span>
              </RouterLink>
            </li>
          </ul>
        </div>
        <div v-if="manage.length">
          <p class="mb-1 px-3 text-xs font-semibold text-ink-muted">الإدارة</p>
          <ul class="space-y-0.5">
            <li v-for="item in manage" :key="item.route">
              <RouterLink :to="{ name: item.route }" class="nav-item" :aria-current="route.name === item.route ? 'page' : undefined">
                <component :is="item.icon" aria-hidden="true" />
                <span class="min-w-0 flex-1 truncate">{{ item.label }}</span>
                <span v-if="item.route === 'admin.messages' && inbox.unread.value" class="num-badge h-6 min-w-6 px-1.5" :aria-label="`${inbox.unread.value} غير مقروءة`">
                  {{ inbox.unread.value > 99 ? '99+' : inbox.unread.value }}
                </span>
              </RouterLink>
            </li>
          </ul>
        </div>
      </nav>

      <div class="shrink-0 space-y-3 border-t border-line p-3">
        <RouterLink v-if="canContent" :to="{ name: 'admin.live' }" class="btn btn-primary w-full">
          <PencilLine /> التعديل المرئي على الموقع
        </RouterLink>
        <div class="flex items-center gap-3 px-1">
          <!-- «حسابي»: the user's own name and password -->
          <RouterLink
            :to="{ name: 'admin.account' }"
            class="flex min-w-0 flex-1 items-center gap-3 rounded-sm p-1 -m-1 transition-colors duration-(--duration) ease-brand hover:bg-bg"
            :aria-current="route.name === 'admin.account' ? 'page' : undefined"
            title="حسابي"
          >
            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-navy text-sm font-bold text-ivory" aria-hidden="true">{{ initial }}</span>
            <span class="min-w-0 flex-1">
              <span class="block truncate text-sm font-semibold">{{ auth.user?.name }}</span>
              <span class="block text-xs text-ink-muted">حسابي</span>
            </span>
          </RouterLink>
          <button type="button" class="btn-icon is-danger" title="تسجيل الخروج" aria-label="تسجيل الخروج" @click="logout"><LogOut /></button>
        </div>
      </div>
    </aside>

    <div class="min-w-0 lg:flex-1">
      <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-line bg-surface px-4 sm:px-8">
        <button
          type="button"
          class="btn-icon -ms-1 lg:hidden"
          aria-label="فتح القائمة"
          title="القائمة"
          aria-controls="admin-sidebar"
          :aria-expanded="open"
          @click="open = true"
        >
          <Menu />
        </button>
        <nav aria-label="مسار التنقل" class="min-w-0 flex-1">
          <ol class="flex min-w-0 items-center gap-1.5 text-sm text-ink-muted">
            <li class="shrink-0"><RouterLink :to="{ name: 'admin.dashboard' }" class="hover:text-ink">الرئيسية</RouterLink></li>
            <template v-for="(c, i) in crumbs" :key="i">
              <li aria-hidden="true" class="shrink-0"><ChevronLeft :size="16" :stroke-width="1.5" /></li>
              <li
                :class="['min-w-0 truncate', i === crumbs.length - 1 && 'font-semibold text-ink']"
                :aria-current="i === crumbs.length - 1 ? 'page' : undefined"
              >
                <RouterLink v-if="c.to" :to="c.to" class="hover:text-ink">{{ c.label }}</RouterLink>
                <template v-else>{{ c.label }}</template>
              </li>
            </template>
          </ol>
        </nav>
        <a href="/" target="_blank" rel="noopener" class="btn btn-ghost btn-sm max-sm:hidden"><ExternalLink /> افتح الموقع</a>
        <a href="/" target="_blank" rel="noopener" class="btn-icon sm:hidden" aria-label="افتح الموقع" title="افتح الموقع"><ExternalLink /></a>
      </header>

      <main class="mx-auto w-full max-w-270 px-4 py-8 sm:px-8">
        <RouterView />
      </main>
    </div>

    <ToastStack />
    <ConfirmDialog />
  </div>
</template>
