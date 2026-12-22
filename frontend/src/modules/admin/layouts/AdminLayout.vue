<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import {
  ChevronDown,
  ChevronLeft,
  ChevronsLeft,
  ChevronsRight,
  ExternalLink,
  LayoutDashboard,
  LogOut,
  Menu,
  PencilLine,
  UserRound,
  X,
} from 'lucide-vue-next'
import BrandLogo from '@/shared/components/brand/BrandLogo.vue'
import symbolReversed from '@/assets/brand/symbol-reversed.svg'
import { useAuthStore } from '../stores/auth'
import { adminNavigation } from '../navigation'
import { useInbox } from '../composables/useInbox'
import { sitePage, sitePages } from '../content/schemas'
import { roleLabel } from '../lib/roles'
import { pageIcons } from '../lib/pageIcons'
import ToastStack from '../components/ToastStack.vue'
import ConfirmDialog from '../components/ConfirmDialog.vue'
import '../admin.css'

/**
 * Dashboard shell: a navy sidebar on the right that follows the site's pages (on wide screens it folds
 * down to its icons, and remembers it), a white top bar with the breadcrumb, the visual editor and the
 * user's menu («حسابي», sign out), and the content at most 1200px wide. Below lg the sidebar is a drawer.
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
const role = computed(() => roleLabel(auth.user?.roles))

// Folded sidebar (lg and up): icons only, kept between visits.
const FOLD_KEY = 'ruky.admin.sidebar'
const folded = ref(localStorage.getItem(FOLD_KEY) === 'folded')
watch(folded, (f) => localStorage.setItem(FOLD_KEY, f ? 'folded' : 'open'))
/** Labels show in the drawer (mobile) and in the open sidebar. */
const compact = computed(() => folded.value && !isMobile.value)

// User menu in the top bar
const menuOpen = ref(false)
const menuRoot = ref<HTMLElement | null>(null)
watch(() => route.fullPath, () => (menuOpen.value = false))
function onDocClick(e: MouseEvent): void {
  if (menuOpen.value && menuRoot.value && !menuRoot.value.contains(e.target as Node)) menuOpen.value = false
}
function onMenuKey(e: KeyboardEvent): void {
  if (e.key === 'Escape' && menuOpen.value) {
    menuOpen.value = false
    menuRoot.value?.querySelector<HTMLElement>('button')?.focus()
  }
}
onMounted(() => {
  document.addEventListener('click', onDocClick)
  document.addEventListener('keydown', onMenuKey)
})
onBeforeUnmount(() => {
  document.removeEventListener('click', onDocClick)
  document.removeEventListener('keydown', onMenuKey)
})
</script>

<template>
  <div class="adm min-h-dvh lg:flex" :style="{ '--adm-sidebar': compact ? '5rem' : '16rem' }">
    <div v-if="open" class="fixed inset-0 z-40 bg-navy/40 lg:hidden" aria-hidden="true" @click="open = false" />

    <!-- Sidebar: navy, the site's pages then the dashboard's own sections -->
    <aside
      id="admin-sidebar"
      :class="[
        'theme-dark z-50 flex h-dvh w-72 flex-col max-lg:fixed max-lg:inset-y-0 max-lg:start-0 max-lg:transition-transform max-lg:duration-200 lg:sticky lg:top-0 lg:shrink-0 lg:transition-[width] lg:duration-200 lg:ease-brand',
        compact ? 'lg:w-20' : 'lg:w-64',
        !open && 'max-lg:invisible max-lg:translate-x-full',
      ]"
      :inert="isMobile && !open ? true : undefined"
      aria-label="القائمة الرئيسية"
    >
      <div :class="['relative flex h-16 shrink-0 items-center gap-3 border-b border-line', compact ? 'justify-center px-3' : 'px-6']">
        <RouterLink :to="{ name: 'admin.dashboard' }" class="flex min-w-0 items-center rounded-sm" aria-label="لوحة التحكم، الرئيسية">
          <img v-if="compact" :src="symbolReversed" alt="" width="40" height="40" class="size-10" />
          <BrandLogo v-else variant="reversed" class="w-30" />
        </RouterLink>
        <button type="button" class="btn-icon ms-auto lg:hidden" aria-label="إغلاق القائمة" title="إغلاق القائمة" @click="open = false"><X /></button>
        <!-- Fold / unfold (lg and up): sits on the sidebar's edge -->
        <button
          type="button"
          class="fold-btn absolute top-1/2 -end-4 hidden -translate-y-1/2 max-lg:hidden lg:inline-grid"
          :aria-label="folded ? 'افتح القائمة الجانبية' : 'صغّر القائمة الجانبية'"
          :title="folded ? 'افتح القائمة الجانبية' : 'صغّر القائمة الجانبية'"
          :aria-expanded="!folded"
          aria-controls="admin-sidebar"
          @click="folded = !folded"
        >
          <!-- The sidebar is on the right: folding moves its edge right, unfolding left -->
          <ChevronsRight v-if="!folded" aria-hidden="true" />
          <ChevronsLeft v-else aria-hidden="true" />
        </button>
      </div>

      <nav class="flex-1 space-y-6 overflow-y-auto overflow-x-hidden px-3 py-5" aria-label="أقسام لوحة التحكم">
        <ul>
          <li>
            <RouterLink
              :to="{ name: 'admin.dashboard' }"
              :class="['nav-item', compact && 'is-compact']"
              :title="compact ? 'الرئيسية' : undefined"
              :aria-current="route.name === 'admin.dashboard' ? 'page' : undefined"
            >
              <LayoutDashboard aria-hidden="true" /> <span :class="compact && 'sr-only'">الرئيسية</span>
            </RouterLink>
          </li>
        </ul>
        <div v-if="canContent">
          <p v-if="!compact" class="nav-group">صفحات الموقع</p>
          <hr v-else class="mx-3 mb-3 border-line" />
          <ul class="space-y-1">
            <li v-for="p in sitePages" :key="p.key">
              <RouterLink
                :to="{ name: 'admin.site', params: { page: p.key } }"
                :class="['nav-item', compact && 'is-compact']"
                :title="compact ? p.label : undefined"
                :aria-current="currentPage?.key === p.key ? 'page' : undefined"
              >
                <component :is="pageIcons[p.key]" aria-hidden="true" />
                <span :class="compact ? 'sr-only' : 'min-w-0 flex-1 truncate'">{{ p.label }}</span>
              </RouterLink>
            </li>
          </ul>
        </div>
        <div v-if="manage.length">
          <p v-if="!compact" class="nav-group">الإدارة</p>
          <hr v-else class="mx-3 mb-3 border-line" />
          <ul class="space-y-1">
            <li v-for="item in manage" :key="item.route">
              <RouterLink
                :to="{ name: item.route }"
                :class="['nav-item', compact && 'is-compact']"
                :title="compact ? item.label : undefined"
                :aria-current="route.name === item.route ? 'page' : undefined"
              >
                <span class="relative shrink-0">
                  <component :is="item.icon" aria-hidden="true" />
                  <span
                    v-if="compact && item.route === 'admin.messages' && inbox.unread.value"
                    class="absolute -top-1 -end-1 size-2.5 rounded-full bg-spark ring-2 ring-navy"
                    aria-hidden="true"
                  />
                </span>
                <span :class="compact ? 'sr-only' : 'min-w-0 flex-1 truncate'">{{ item.label }}</span>
                <span
                  v-if="item.route === 'admin.messages' && inbox.unread.value"
                  :class="compact ? 'sr-only' : 'nav-count'"
                  :aria-label="`${inbox.unread.value} غير مقروءة`"
                >
                  {{ inbox.unread.value > 99 ? '99+' : inbox.unread.value }}
                </span>
              </RouterLink>
            </li>
          </ul>
        </div>
      </nav>

      <!-- Mobile: the user's links, which sit in the top bar on wide screens -->
      <div class="shrink-0 space-y-1 border-t border-line p-3 lg:hidden">
        <RouterLink :to="{ name: 'admin.account' }" class="nav-item" :aria-current="route.name === 'admin.account' ? 'page' : undefined">
          <UserRound aria-hidden="true" /> حسابي
        </RouterLink>
        <button type="button" class="nav-item" @click="logout"><LogOut aria-hidden="true" /> تسجيل الخروج</button>
      </div>
    </aside>

    <div class="min-w-0 lg:flex-1">
      <!-- Top bar: where you are, the visual editor, and your account -->
      <header class="sticky top-0 z-30 flex h-16 items-center gap-2 border-b border-line bg-surface px-4 sm:gap-3 sm:px-8">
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

        <a href="/" target="_blank" rel="noopener" class="btn btn-ghost btn-sm max-md:hidden"><ExternalLink /> افتح الموقع</a>
        <a href="/" target="_blank" rel="noopener" class="btn-icon md:hidden" aria-label="افتح الموقع" title="افتح الموقع"><ExternalLink /></a>
        <RouterLink v-if="canContent" :to="{ name: 'admin.live' }" class="btn btn-primary btn-sm max-sm:hidden">
          <PencilLine /> التعديل المرئي
        </RouterLink>

        <span class="mx-1 hidden h-8 w-px bg-line lg:block" aria-hidden="true" />

        <!-- User menu (lg and up; the drawer holds the same links on smaller screens) -->
        <div ref="menuRoot" class="relative max-lg:hidden">
          <button
            type="button"
            class="user-chip"
            :aria-expanded="menuOpen"
            aria-haspopup="menu"
            aria-controls="admin-user-menu"
            @click="menuOpen = !menuOpen"
          >
            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-navy text-sm font-bold text-ivory" aria-hidden="true">{{ initial }}</span>
            <span class="min-w-0 text-start leading-tight">
              <span class="block max-w-40 truncate text-sm font-semibold">{{ auth.user?.name }}</span>
              <span class="block text-xs text-ink-muted">{{ role }}</span>
            </span>
            <ChevronDown :size="16" :stroke-width="1.5" :class="['shrink-0 text-ink-muted transition-transform duration-(--duration) ease-brand', menuOpen && 'rotate-180']" aria-hidden="true" />
          </button>
          <Transition
            enter-active-class="transition duration-150 ease-brand"
            enter-from-class="-translate-y-1 opacity-0"
            leave-active-class="transition duration-100 ease-brand"
            leave-to-class="opacity-0"
          >
            <div v-if="menuOpen" id="admin-user-menu" role="menu" class="card absolute end-0 top-full z-40 mt-2 w-64 p-2 shadow-1">
              <p class="truncate px-3 pt-1 pb-2 text-xs text-ink-muted" dir="ltr">{{ auth.user?.email }}</p>
              <hr class="mb-1 border-line" />
              <RouterLink :to="{ name: 'admin.account' }" role="menuitem" class="menu-item"><UserRound aria-hidden="true" /> حسابي</RouterLink>
              <button type="button" role="menuitem" class="menu-item is-danger" @click="logout"><LogOut aria-hidden="true" /> تسجيل الخروج</button>
            </div>
          </Transition>
        </div>
      </header>

      <main class="mx-auto w-full max-w-content px-4 py-8 sm:px-8">
        <RouterView />
      </main>
    </div>

    <ToastStack />
    <ConfirmDialog />
  </div>
</template>
