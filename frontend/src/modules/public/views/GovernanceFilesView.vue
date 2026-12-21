<script setup lang="ts">
import { computed, nextTick, onBeforeUnmount, ref, watch } from 'vue'
import { ChevronDown, Clock, Download, Eye, FileText, FolderOpen, X } from 'lucide-vue-next'
import PageHero from '../components/PageHero.vue'
import DonateBand from '../components/DonateBand.vue'
import SiteIcon from '../components/SiteIcon.vue'
import { assetUrl, type GovFile } from '../content/sections'
import { ed } from '../editing/bridge'
import { useSiteSections } from '../stores/sections'

/**
 * Governance › files (nav: الحوكمة › ملفات الحوكمة). Two-level accordion (user request, after a reference):
 * 1. Folders: icon, title, a short line and the number of files; an empty folder, or one the CMS marks
 *    «قريبًا», shows «قريبًا» and does not open.
 * 2. Files inside a folder: a folder with one file shows it straight away; with several, each file is its
 *    own closed row (title + download) that opens to show the document. Several can be open at once.
 * The document is shown as page images (same on every phone); an eye button enlarges it in a dialog.
 * Folders, files and page images are managed in the dashboard (Ruky CMS › ملفات الحوكمة); page images
 * are WebP renders of each PDF, made in the browser when the PDF is uploaded.
 */
const store = useSiteSections()
const page = computed(() => store.sections.governance)
const folders = computed(() =>
  page.value.folders.map((f) => ({
    ...f,
    // «قريبًا» hides the files even when some are uploaded (the CMS switch), and always for an empty folder.
    files: f.coming_soon ? [] : f.files.map((file) => ({ ...file, href: assetUrl(file.href), pages: file.pages.map(assetUrl) })),
  })),
)

const openFolder = ref<number | null>(null)
const toggleFolder = (i: number) => (openFolder.value = openFolder.value === i ? null : i)

const openFiles = ref(new Set<string>())
const fileKey = (fi: number, i: number) => `${fi}-${i}`
function toggleFile(key: string) {
  const s = new Set(openFiles.value)
  if (s.has(key)) s.delete(key)
  else s.add(key)
  openFiles.value = s
}

const preview = ref<GovFile | null>(null)
const closeBtn = ref<HTMLButtonElement | null>(null)
let opener: HTMLElement | null = null

function show(f: GovFile, e: MouseEvent) {
  opener = e.currentTarget as HTMLElement
  preview.value = f
}
function hide() {
  preview.value = null
}
function onKey(e: KeyboardEvent) {
  if (e.key === 'Escape') hide()
}

watch(preview, async (v) => {
  document.documentElement.classList.toggle('overflow-hidden', !!v)
  if (v) {
    window.addEventListener('keydown', onKey)
    await nextTick()
    closeBtn.value?.focus()
  } else {
    window.removeEventListener('keydown', onKey)
    opener?.focus()
  }
})
onBeforeUnmount(() => {
  window.removeEventListener('keydown', onKey)
  document.documentElement.classList.remove('overflow-hidden')
})
</script>

<template>
  <PageHero :title="page.page_title" :lead="page.page_lead ?? undefined" v-bind="ed('governance', 'page_title')" />

  <section class="mx-auto max-w-content px-6 py-16 md:py-24">
    <ul class="space-y-4">
      <li v-for="(folder, fi) in folders" :key="folder.id" class="border border-line bg-surface">
        <!-- Level 1: folder row -->
        <button
          type="button"
          class="flex w-full items-center gap-4 p-4 text-start transition-colors duration-(--duration) ease-brand md:gap-6 md:p-6"
          :class="folder.files.length ? 'cursor-pointer hover:bg-bg' : 'cursor-default'"
          :disabled="!folder.files.length"
          :aria-expanded="folder.files.length ? openFolder === fi : undefined"
          :aria-controls="folder.files.length ? `folder-${fi}` : undefined"
          @click="toggleFolder(fi)"
        >
          <span
            class="inline-flex size-12 shrink-0 items-center justify-center md:size-14"
            :class="folder.files.length ? 'bg-accent text-on-accent' : 'bg-surface-2 text-ink-muted'"
          >
            <SiteIcon :name="folder.icon" :fallback="FolderOpen" />
          </span>
          <span class="min-w-0 flex-1">
            <span class="block font-heading text-lg font-bold md:text-xl" v-bind="ed('governance', `folders.${fi}.title`)">
              {{ folder.title }}
            </span>
            <span v-if="folder.text" class="mt-1 block text-sm text-ink-muted">{{ folder.text }}</span>
          </span>
          <template v-if="folder.files.length">
            <span class="hidden shrink-0 border border-line px-3 py-1 text-xs font-semibold text-accent-text sm:inline-block">
              {{ folder.files.length }} {{ folder.files.length === 1 ? 'مستند' : 'مستندات' }}
            </span>
            <ChevronDown
              :size="20"
              :stroke-width="1.5"
              :class="['shrink-0 transition-transform duration-(--duration) ease-brand', openFolder === fi && 'rotate-180']"
              aria-hidden="true"
            />
          </template>
          <span v-else class="inline-flex shrink-0 items-center gap-2 text-sm font-semibold text-ink">
            <Clock :size="16" :stroke-width="1.5" aria-hidden="true" />
            قريبًا
          </span>
        </button>

        <!-- Level 2: the folder's files -->
        <div v-if="openFolder === fi" :id="`folder-${fi}`" class="space-y-4 border-t border-line p-4 md:p-6">
          <div v-for="(f, i) in folder.files" :key="fileKey(fi, i)" class="border border-line">
            <!-- File row: with one file it is a plain header; with several it toggles the document -->
            <div class="flex items-center gap-3 bg-bg px-4 py-3">
              <button
                v-if="folder.files.length > 1"
                type="button"
                class="flex min-w-0 flex-1 cursor-pointer items-center gap-3 text-start font-semibold transition-colors duration-(--duration) ease-brand hover:text-accent-text"
                :aria-expanded="openFiles.has(fileKey(fi, i))"
                :aria-controls="`file-${fileKey(fi, i)}`"
                @click="toggleFile(fileKey(fi, i))"
              >
                <ChevronDown
                  :size="20"
                  :stroke-width="1.5"
                  :class="['shrink-0 transition-transform duration-(--duration) ease-brand', openFiles.has(fileKey(fi, i)) && 'rotate-180']"
                  aria-hidden="true"
                />
                <FileText :size="20" :stroke-width="1.5" class="shrink-0 text-accent-text" aria-hidden="true" />
                <span class="truncate">{{ f.title }}</span>
              </button>
              <p v-else class="flex min-w-0 flex-1 items-center gap-3 font-semibold">
                <FileText :size="20" :stroke-width="1.5" class="shrink-0 text-accent-text" aria-hidden="true" />
                <span class="truncate">{{ f.title }}</span>
              </p>
              <a
                :href="f.href"
                download
                class="inline-flex h-10 shrink-0 items-center gap-2 bg-navy px-4 text-sm font-semibold text-white transition-colors duration-(--duration) ease-brand hover:bg-navy-2 active:translate-y-px"
                :aria-label="`تحميل ${f.title}`"
              >
                <Download :size="16" :stroke-width="1.5" aria-hidden="true" />
                <span class="hidden sm:inline">تحميل</span>
              </a>
            </div>

            <!-- The document: one page at full width, several pages in a scrolling frame -->
            <div
              v-if="folder.files.length === 1 || openFiles.has(fileKey(fi, i))"
              :id="`file-${fileKey(fi, i)}`"
              class="relative bg-surface-2 p-3 md:p-6"
            >
              <img v-if="f.pages.length === 1" :src="f.pages[0]" :alt="f.title" class="block h-auto w-full bg-white" />
              <div
                v-else
                class="mx-auto aspect-5/7 max-w-xl overflow-y-auto"
                tabindex="0"
                role="region"
                :aria-label="`${f.title}، مرّر لقراءة الصفحات`"
              >
                <div class="flex flex-col gap-2">
                  <img
                    v-for="(src, p) in f.pages"
                    :key="src"
                    :src="src"
                    :alt="`${f.title}، الصفحة ${p + 1} من ${f.pages.length}`"
                    :loading="p < 2 ? 'eager' : 'lazy'"
                    class="block h-auto w-full bg-white"
                  />
                </div>
              </div>
              <button
                type="button"
                class="group absolute top-5 right-5 inline-flex size-11 cursor-pointer items-center justify-center overflow-hidden bg-navy text-white active:translate-y-px md:top-9 md:right-9"
                :aria-label="`تكبير ${f.title}`"
                @click="show(f, $event)"
              >
                <span class="fill-center absolute inset-0 bg-accent" aria-hidden="true" />
                <Eye :size="20" :stroke-width="1.5" class="relative" aria-hidden="true" />
              </button>
            </div>
          </div>
        </div>
      </li>
    </ul>
  </section>

  <DonateBand :show-button="true" flush />

  <!-- Dialog: navy veil, a bar (title, download, close) and the document at reading size -->
  <Teleport to="body">
    <Transition
      enter-active-class="transition-opacity duration-300 ease-brand"
      leave-active-class="transition-opacity duration-200 ease-brand"
      enter-from-class="opacity-0"
      leave-to-class="opacity-0"
    >
      <div
        v-if="preview"
        class="fixed inset-0 z-50 flex flex-col bg-navy/90"
        role="dialog"
        aria-modal="true"
        aria-labelledby="doc-dialog-title"
        @click.self="hide"
      >
        <div class="theme-dark border-b border-line">
          <div class="mx-auto flex h-16 max-w-content items-center justify-between gap-4 px-6">
            <h2 id="doc-dialog-title" class="font-heading text-lg font-bold">{{ preview.title }}</h2>
            <div class="flex items-center gap-2">
              <a
                :href="preview.href"
                download
                class="inline-flex h-10 cursor-pointer items-center gap-2 px-4 text-sm font-semibold transition-colors duration-(--duration) ease-brand hover:text-accent-text active:translate-y-px"
              >
                <Download :size="16" :stroke-width="1.5" aria-hidden="true" />
                تحميل
              </a>
              <button
                ref="closeBtn"
                type="button"
                class="inline-flex size-10 cursor-pointer items-center justify-center transition-colors duration-(--duration) ease-brand hover:text-accent-text active:translate-y-px"
                aria-label="إغلاق"
                @click="hide"
              >
                <X :size="20" :stroke-width="1.5" aria-hidden="true" />
              </button>
            </div>
          </div>
        </div>

        <div class="flex-1 overflow-y-auto px-4 py-6 md:py-10" @click.self="hide">
          <div
            class="mx-auto flex flex-col gap-4"
            :class="preview.pages.length === 1 ? 'max-w-5xl' : 'max-w-narrow'"
            @click.self="hide"
          >
            <img
              v-for="(src, p) in preview.pages"
              :key="src"
              :src="src"
              :alt="preview.pages.length === 1 ? preview.title : `${preview.title}، الصفحة ${p + 1}`"
              loading="lazy"
              class="block h-auto w-full bg-white"
            />
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>
