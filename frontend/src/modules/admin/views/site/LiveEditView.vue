<script setup lang="ts">
import UiSelect from '@/shared/components/ui/UiSelect.vue'
import { computed, nextTick, onBeforeUnmount, onMounted, ref } from 'vue'
import { onBeforeRouteLeave, useRoute } from 'vue-router'
import { ArrowLeft, ArrowRight, ExternalLink, Monitor, MousePointerClick, RotateCw, Smartphone } from 'lucide-vue-next'
import type { SectionKey } from '@/modules/public/content/sections'
import type { EditorMessage } from '@/modules/public/editing/bridge'
import SectionEditor from '../../components/SectionEditor.vue'
import ToastStack from '../../components/ToastStack.vue'
import ConfirmDialog from '../../components/ConfirmDialog.vue'
import { sitePages, type Block, type SitePage } from '../../content/schemas'
import { useSectionDraft } from '../../composables/useSectionDraft'
import { useToast } from '../../composables/useToast'
import { useCmsSections } from '../../stores/sections'
import '../../admin.css'

/**
 * Visual editor: the real site in an iframe (same origin) beside the editing panel.
 *  - Click any outlined text or picture on the page to open its field (the site sends `ruqi:edit`).
 *  - Or pick a part of the page from the panel.
 *  - Every keystroke shows on the page at once, before saving (the panel sends `ruqi:draft`).
 *  - Closing without saving puts the saved text back.
 * The site side is modules/public/editing/bridge.ts; outside this editor visitors get none of it.
 */
const route = useRoute()
const store = useCmsSections()
const toast = useToast()
const base = import.meta.env.BASE_URL.replace(/\/+$/, '')

onMounted(() => document.body.classList.add('adm'))
onBeforeUnmount(() => document.body.classList.remove('adm'))

const frame = ref<HTMLIFrameElement | null>(null)
const startPage = sitePages.find((p) => p.key === route.query.page) ?? sitePages[0]!
const src = ref(`${base}${startPage.path}`)
const currentPath = ref(startPage.path)
const device = ref<'desktop' | 'mobile'>('desktop')
const loading = ref(true)
const page = computed<SitePage | undefined>(() => sitePages.find((p) => p.path === currentPath.value))

// ---------------------------------------------------------------- talking to the site
/** Sections saved in this session: re-sent after a reload so the page never shows a cached old copy. */
const touched = new Set<SectionKey>()

function post(message: EditorMessage) {
  frame.value?.contentWindow?.postMessage(JSON.parse(JSON.stringify(message)), window.location.origin)
}
function sendDraft(key: SectionKey, data: unknown) {
  // null = "drop the draft": send the saved copy instead (the site's own copy may be older than a save).
  post({ type: 'ruqi:draft', key, data: data ?? store.copy(key) })
}
const editor = useSectionDraft(sendDraft)

function onMessage(e: MessageEvent) {
  if (e.origin !== window.location.origin || e.source !== frame.value?.contentWindow) return
  const m = e.data as EditorMessage
  if (m?.type === 'ruqi:route') {
    currentPath.value = m.path
    loading.value = false
    for (const key of touched) sendDraft(key, null)
    if (editor.block.value && editor.draft.value) sendDraft(editor.block.value.section, editor.draft.value)
  } else if (m?.type === 'ruqi:edit') {
    void editFromSite(m.key, m.path)
  }
}
onMounted(() => window.addEventListener('message', onMessage))
onBeforeUnmount(() => window.removeEventListener('message', onMessage))

// ---------------------------------------------------------------- opening a part
const focusPath = ref('')

async function openBlock(block: Block, path = '') {
  if (!(await editor.open(block))) return
  focusPath.value = ''
  await nextTick()
  focusPath.value = path
}

/** A click on the site: the block of this page that edits that field (else any page's). */
async function editFromSite(key: SectionKey, path: string) {
  const field = path.split('.')[0] ?? ''
  const match = (b: Block) => b.section === key && b.fields.includes(field)
  const block = page.value?.blocks.find(match) ?? sitePages.flatMap((p) => p.blocks).find(match)
  if (block) await openBlock(block, path)
  else if (key === 'governance') toast.info('المجلدات والملفات تُدار من «مدير الملفات» في صفحة ملفات الحوكمة.')
  else toast.info('هذا الجزء لا يُعدَّل من هنا بعد.')
}

async function backToList() {
  if (await editor.close()) focusPath.value = ''
}
async function save() {
  if (!editor.block.value) return
  const key = editor.block.value.section
  if (await editor.save()) touched.add(key)
}

// ---------------------------------------------------------------- toolbar
async function goTo(key: string) {
  const p = sitePages.find((x) => x.key === key)
  if (!p || !(await editor.close())) return
  loading.value = true
  src.value = `${base}${p.path}`
  currentPath.value = p.path
}
function reload() {
  loading.value = true
  frame.value?.contentWindow?.location.reload()
}

onMounted(async () => {
  await store.load()
  const block = startPage.blocks.find((b) => b.id === route.query.block && !b.manager)
  if (block) await openBlock(block)
})
onBeforeRouteLeave(() => editor.release())
</script>

<template>
  <div class="adm flex h-dvh flex-col">
    <!-- Toolbar -->
    <header class="flex h-14 shrink-0 items-center gap-2 border-b border-line bg-surface px-3 sm:gap-3 sm:px-4">
      <RouterLink :to="{ name: 'admin.dashboard' }" class="btn btn-ghost btn-sm"><ArrowRight /> <span class="max-sm:hidden">لوحة التحكم</span></RouterLink>
      <label class="sr-only" for="live-page">الصفحة</label>
      <UiSelect
        id="live-page"
        :model-value="page?.key ?? ''"
        :options="sitePages.map((p) => ({ value: p.key, label: p.label }))"
        placeholder="صفحة أخرى"
        bordered
        rounded
        trigger-class="input h-8 text-sm"
        class="w-44"
        @change="goTo"
      />
      <div class="seg ms-auto max-md:hidden" role="group" aria-label="حجم المعاينة">
        <button type="button" :aria-pressed="device === 'desktop'" @click="device = 'desktop'"><Monitor aria-hidden="true" /> شاشة كبيرة</button>
        <button type="button" :aria-pressed="device === 'mobile'" @click="device = 'mobile'"><Smartphone aria-hidden="true" /> جوال</button>
      </div>
      <button type="button" class="btn-icon max-md:ms-auto" aria-label="أعد تحميل الصفحة" title="أعد تحميل الصفحة" @click="reload"><RotateCw /></button>
      <a :href="`${base}${currentPath}`" target="_blank" rel="noopener" class="btn-icon" aria-label="افتح الصفحة في نافذة جديدة" title="افتحها في نافذة جديدة">
        <ExternalLink />
      </a>
    </header>

    <div class="flex min-h-0 flex-1 flex-col lg:flex-row">
      <!-- Panel (start side) -->
      <aside class="order-2 flex min-h-0 flex-1 flex-col border-line bg-surface lg:order-none lg:w-md lg:flex-none lg:border-e" aria-label="لوحة التعديل">
        <template v-if="!editor.block.value">
          <div class="border-b border-line px-5 py-4">
            <h1 class="text-lg font-bold">{{ page?.label ?? 'صفحة أخرى' }}</h1>
            <p class="mt-1 flex items-start gap-2 text-sm text-ink-muted">
              <MousePointerClick :size="16" :stroke-width="1.5" class="mt-1 shrink-0" aria-hidden="true" />
              اضغط على أي نص أو صورة محاطة بإطار في الصفحة لتعديله، أو اختر جزءًا من القائمة.
            </p>
          </div>
          <ol v-if="page" class="min-h-0 flex-1 divide-y divide-line overflow-y-auto">
            <li v-for="(b, n) in page.blocks" :key="b.id">
              <RouterLink
                v-if="b.manager"
                :to="{ name: b.manager.route }"
                class="flex items-center gap-3 px-5 py-3 transition-colors duration-(--duration) ease-brand hover:bg-bg"
              >
                <span class="num-badge" aria-hidden="true">{{ n + 1 }}</span>
                <span class="min-w-0 flex-1">
                  <span class="block font-semibold">{{ b.label }}</span>
                  <span class="block text-sm text-ink-muted">{{ b.manager.label }}</span>
                </span>
                <ArrowLeft :size="16" :stroke-width="1.5" class="text-ink-muted" aria-hidden="true" />
              </RouterLink>
              <button
                v-else
                type="button"
                class="flex w-full items-center gap-3 px-5 py-3 text-start transition-colors duration-(--duration) ease-brand hover:bg-bg"
                @click="openBlock(b)"
              >
                <span class="num-badge" aria-hidden="true">{{ n + 1 }}</span>
                <span class="min-w-0 flex-1">
                  <span class="block font-semibold">{{ b.label }}</span>
                  <span v-if="b.note" class="block truncate text-sm text-ink-muted">{{ b.note }}</span>
                </span>
                <ArrowLeft :size="16" :stroke-width="1.5" class="text-ink-muted" aria-hidden="true" />
              </button>
            </li>
          </ol>
          <p v-else class="p-5 text-sm text-ink-muted">هذه الصفحة لا تحتوي أجزاء تُعدَّل من اللوحة بعد. اختر صفحة من القائمة أعلاه.</p>
        </template>

        <template v-else>
          <div class="flex items-center gap-2 border-b border-line px-3 py-3">
            <button type="button" class="btn-icon" aria-label="رجوع إلى أجزاء الصفحة" title="رجوع" @click="backToList"><ArrowRight /></button>
            <h1 class="min-w-0 flex-1 truncate text-lg font-bold">{{ editor.block.value.label }}</h1>
          </div>
          <div class="min-h-0 flex-1 overflow-y-auto px-5 py-5">
            <SectionEditor
              v-if="editor.draft.value"
              :block="editor.block.value"
              :draft="editor.draft.value"
              :errors="editor.errors.value"
              :focus-path="focusPath"
            />
          </div>
          <div class="flex items-center gap-2 border-t border-line bg-bg px-5 py-3">
            <span class="me-auto text-sm text-ink-muted">{{ editor.dirty.value ? 'يظهر في المعاينة، ولم يُحفظ بعد' : 'محفوظ' }}</span>
            <button type="button" class="btn btn-outline" @click="backToList">إغلاق</button>
            <button type="button" class="btn btn-primary min-w-24" :disabled="editor.saving.value || !editor.dirty.value" @click="save">
              {{ editor.saving.value ? 'يحفظ…' : 'احفظ' }}
            </button>
          </div>
        </template>
      </aside>

      <!-- The site -->
      <div class="relative h-96 shrink-0 overflow-auto bg-surface-2 lg:h-auto lg:flex-1">
        <div v-if="loading" class="absolute inset-x-0 top-0 h-1 bg-navy" aria-hidden="true" />
        <iframe
          ref="frame"
          :src="src"
          title="معاينة الموقع"
          :class="['block h-full border-0 bg-bg', device === 'mobile' ? 'mx-auto w-94 border-x border-line' : 'w-full']"
        />
      </div>
    </div>

    <ToastStack />
    <ConfirmDialog />
  </div>
</template>
