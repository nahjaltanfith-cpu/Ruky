<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, reactive, ref } from 'vue'
import { onBeforeRouteLeave } from 'vue-router'
import {
  ArrowDown,
  ArrowUp,
  ChevronDown,
  ExternalLink,
  FileText,
  FolderPlus,
  Pencil,
  RefreshCw,
  RotateCw,
  Trash2,
} from 'lucide-vue-next'
import { ApiError } from '@/core/api/errors'
import { assetUrl, type GovFile, type GovFolder, type SiteSections } from '@/modules/public/content/sections'
import { iconFor } from '@/shared/icons/registry'
import PageHead from '../../components/PageHead.vue'
import DrawerPanel from '../../components/DrawerPanel.vue'
import FieldRenderer from '../../components/fields/FieldRenderer.vue'
import FileUploadZone from '../../components/upload/FileUploadZone.vue'
import { sectionFields, type Field } from '../../content/schemas'
import { serverErrors, validateFields, type Errors } from '../../content/validate'
import { useConfirm } from '../../composables/useConfirm'
import { useToast } from '../../composables/useToast'
import { useUploads } from '../../composables/useUploads'
import { mediaApi } from '../../api'
import { baseName, checkFile, formatSize, PDF_ACCEPT, shortId, sitePath } from '../../lib/media'
import { renderPdfPages } from '../../lib/pdfPages'
import { useCmsSections } from '../../stores/sections'
import { clone } from '../../lib/clone'

/**
 * Governance file manager (site page «ملفات الحوكمة»): folders (title, line, icon, «قريبًا») and the PDF
 * files inside them. Uploading a PDF also renders each page to a WebP image in the browser, so the site
 * can show the document as pages on any phone. Changes are staged and saved together with «احفظ».
 */
type Draft = SiteSections['governance']

const store = useCmsSections()
const toast = useToast()
const { confirm } = useConfirm()

const draft = ref<Draft | null>(null)
const original = ref('')
const errors = ref<Errors>({})
const saving = ref(false)
const dirty = computed(() => !!draft.value && JSON.stringify(draft.value) !== original.value)

function reset() {
  draft.value = store.copy('governance')
  original.value = JSON.stringify(draft.value)
  errors.value = {}
  const first = draft.value.folders.find((f) => f.files.length)
  if (first && !openIds.value.size) openIds.value = new Set([first.id])
}
onMounted(async () => {
  await store.load()
  if (store.loaded) reset()
})

// ---------------------------------------------------------------- folders
const openIds = ref(new Set<string>())
function toggle(id: string) {
  const next = new Set(openIds.value)
  if (next.has(id)) next.delete(id)
  else next.add(id)
  openIds.value = next
}
function moveFolder(i: number, to: number) {
  const list = draft.value!.folders
  if (to < 0 || to >= list.length) return
  const [f] = list.splice(i, 1)
  list.splice(to, 0, f!)
}
async function removeFolder(i: number) {
  const f = draft.value!.folders[i]!
  const ok = await confirm({
    title: `حذف مجلد «${f.title}»؟`,
    message: f.files.length
      ? `فيه ${docCount(f.files.length)}، وستختفي كلها من الموقع بعد الحفظ.`
      : 'سيختفي المجلد من الموقع بعد الحفظ.',
    confirmLabel: 'احذف المجلد',
    danger: true,
  })
  if (ok) draft.value!.folders.splice(i, 1)
}

/** 1 مستند · 2 مستندان · 3–10 مستندات · 11+ مستندًا */
function docCount(n: number): string {
  if (n === 1) return 'مستند واحد'
  if (n === 2) return 'مستندان'
  return n <= 10 ? `${n} مستندات` : `${n} مستندًا`
}

/** The folder's state as the visitor sees it: hidden on purpose, empty, or its document count. */
function folderStatus(folder: GovFolder): { label: string; cls: string } {
  if (folder.coming_soon) return { label: 'قريبًا (يدويًا)', cls: 'status-warning' }
  if (!folder.files.length) return { label: 'قريبًا', cls: '' }
  return { label: docCount(folder.files.length), cls: 'status-success' }
}

// Folder drawer: edits a copy, «طبّق» puts it in the list (saved with the page's «احفظ»).
const folderFields: Field[] = [
  { type: 'text', key: 'title', label: 'اسم المجلد', max: 80 },
  { type: 'textarea', key: 'text', label: 'وصف قصير', hint: 'سطر واحد تحت اسم المجلد.', max: 200, optional: true, rows: 2 },
  { type: 'icon', key: 'icon', label: 'الأيقونة' },
]
const folderEdit = reactive<{ index: number | null; open: boolean; data: GovFolder | null; errors: Errors }>({
  index: null,
  open: false,
  data: null,
  errors: {},
})
function editFolder(i: number | null) {
  const base: GovFolder = i === null
    ? { id: shortId('folder'), title: '', text: '', icon: 'folder-open', coming_soon: false, files: [] }
    : clone(draft.value!.folders[i]!)
  Object.assign(folderEdit, { index: i, open: true, data: reactive(base), errors: {} })
}
function applyFolder() {
  const data = folderEdit.data!
  folderEdit.errors = validateFields(folderFields, data as unknown as Record<string, unknown>)
  if (Object.keys(folderEdit.errors).length) return
  if (folderEdit.index === null) {
    draft.value!.folders.push(clone(data))
    openIds.value = new Set([...openIds.value, data.id])
  } else {
    // Keep the files as they are in the list (uploads may have finished while the drawer was open).
    const current = draft.value!.folders[folderEdit.index]!
    Object.assign(current, { title: data.title, text: data.text, icon: data.icon, coming_soon: data.coming_soon })
  }
  folderEdit.open = false
}

// ---------------------------------------------------------------- files
const queues = new Map<string, ReturnType<typeof useUploads>>()
const queue = (folderId: string) => queues.get(folderId) ?? (queues.set(folderId, useUploads()), queues.get(folderId)!)
const busy = computed(() => [...queues.values()].some((q) => q.busy.value))

/** Upload one PDF: the file, then its pages as images. Returns the new file entry. */
function uploadPdf(folder: GovFolder, file: File): Promise<GovFile | null> {
  return queue(folder.id).start(file, 'pdf', async (item) => {
    const problem = checkFile(file, 'pdf')
    if (problem) throw new Error(problem)
    const signal = item.controller.signal
    item.stage = 'يرفع الملف…'
    const media = await mediaApi.uploadWithProgress(file, { signal, onProgress: (f) => (item.progress = f * 0.3) })
    item.stage = 'يحوّل الصفحات إلى صور…'
    const pages = await renderPdfPages(
      file,
      (done, total) => {
        item.stage = `يحوّل الصفحات إلى صور (${done} من ${total})…`
        item.progress = 0.3 + (0.2 * done) / total
      },
      signal,
    )
    const paths: string[] = []
    for (const [i, page] of pages.entries()) {
      item.stage = `يرفع صور الصفحات (${i + 1} من ${pages.length})…`
      const m = await mediaApi.uploadWithProgress(page, {
        signal,
        onProgress: (f) => (item.progress = 0.5 + (0.5 * (i + f)) / pages.length),
      })
      paths.push(sitePath(m.url))
    }
    return { id: shortId('file'), title: baseName(file.name), href: sitePath(media.url), pages: paths, size: file.size }
  })
}

async function addFiles(folder: GovFolder, files: File[]) {
  for (const file of files) {
    const entry = await uploadPdf(folder, file)
    if (entry) {
      folder.files.push(entry)
      toast.success(`رُفع «${entry.title}». احفظ ليظهر على الموقع.`)
    }
  }
}
async function replaceFile(folder: GovFolder, index: number, e: Event) {
  const el = e.target as HTMLInputElement
  const file = el.files?.[0]
  el.value = ''
  if (!file) return
  const entry = await uploadPdf(folder, file)
  const current = folder.files[index]
  if (entry && current) {
    // Same place and title; new document and pages.
    Object.assign(current, { href: entry.href, pages: entry.pages, size: entry.size })
    toast.success(`استُبدل ملف «${current.title}». احفظ ليظهر على الموقع.`)
  }
}
function moveFile(folder: GovFolder, i: number, to: number) {
  if (to < 0 || to >= folder.files.length) return
  const [f] = folder.files.splice(i, 1)
  folder.files.splice(to, 0, f!)
}
async function removeFile(folder: GovFolder, i: number) {
  const f = folder.files[i]!
  const ok = await confirm({
    title: `حذف «${f.title}»؟`,
    message: 'سيختفي الملف من الموقع بعد الحفظ.',
    confirmLabel: 'احذف الملف',
    danger: true,
  })
  if (ok) folder.files.splice(i, 1)
}

// ---------------------------------------------------------------- save
const checkFields: Field[] = [
  ...sectionFields.governance,
  {
    type: 'items',
    key: 'folders',
    label: 'المجلدات',
    singular: 'مجلد',
    max: 20,
    titleKey: 'title',
    fields: [
      { type: 'text', key: 'title', label: 'اسم المجلد', max: 80 },
      { type: 'textarea', key: 'text', label: 'الوصف', max: 200, optional: true },
      {
        type: 'items',
        key: 'files',
        label: 'الملفات',
        singular: 'ملف',
        max: 30,
        titleKey: 'title',
        fields: [{ type: 'text', key: 'title', label: 'اسم الملف', max: 120 }],
      },
    ],
  },
]
async function save() {
  if (!draft.value) return
  if (busy.value) {
    toast.info('انتظر حتى يكتمل رفع الملفات ثم احفظ.')
    return
  }
  errors.value = validateFields(checkFields, draft.value as unknown as Record<string, unknown>)
  if (Object.keys(errors.value).length) {
    toast.error('راجع الخانات المعلّمة بالأحمر ثم احفظ.')
    return
  }
  saving.value = true
  try {
    await store.save('governance', draft.value)
    const open = openIds.value
    reset()
    openIds.value = open
    toast.success('تم الحفظ، والملفات ظاهرة على الموقع الآن.')
  } catch (e) {
    if (e instanceof ApiError && e.kind === 'validation') errors.value = serverErrors(e.errors)
    toast.error(e instanceof ApiError && e.kind === 'validation' ? 'لم يُحفظ: راجع الخانات المعلّمة بالأحمر.' : e instanceof Error ? e.message : 'تعذّر الحفظ.')
  } finally {
    saving.value = false
  }
}
async function discard() {
  const ok = await confirm({
    title: 'التراجع عن التعديلات؟',
    message: 'ستعود المجلدات والملفات كما هي على الموقع الآن. الملفات المرفوعة تبقى في مكتبة الوسائط.',
    confirmLabel: 'تراجع',
    danger: true,
  })
  if (ok) reset()
}

const folderError = (i: number) => Object.keys(errors.value).some((p) => p === `folders.${i}.title` || p === `folders.${i}.text`)

// Leaving with unsaved work or uploads in progress asks first.
onBeforeRouteLeave(async () => {
  if (!dirty.value && !busy.value) return true
  return confirm({
    title: 'ترك الصفحة بدون حفظ؟',
    message: busy.value ? 'ما زال رفع بعض الملفات جاريًا، وستضيع إذا تركت الصفحة.' : 'عدّلت المجلدات أو الملفات ولم تحفظ بعد.',
    confirmLabel: 'اتركها',
    danger: true,
  })
})
const beforeUnload = (e: BeforeUnloadEvent) => {
  if (dirty.value || busy.value) e.preventDefault()
}
window.addEventListener('beforeunload', beforeUnload)
onBeforeUnmount(() => window.removeEventListener('beforeunload', beforeUnload))

const PRIVACY = 'قبل الرفع: تأكد أن الوثيقة لا تحتوي أرقام هوية وطنية أو أرقام جوال أو أي بيانات شخصية.'
</script>

<template>
  <section class="pb-24">
    <PageHead title="ملفات الحوكمة" description="مجلدات الوثائق الرسمية وملفاتها كما تظهر في صفحة «ملفات الحوكمة».">
      <a href="/governance/files" target="_blank" rel="noopener" class="btn btn-outline"><ExternalLink /> اعرضها على الموقع</a>
      <button type="button" class="btn btn-outline" @click="editFolder(null)"><FolderPlus /> أضف مجلدًا</button>
    </PageHead>

    <div v-if="store.loading && !draft" class="space-y-4" aria-hidden="true">
      <div v-for="i in 3" :key="i" class="card flex items-center gap-4 p-5">
        <div class="skeleton size-12" />
        <div class="flex-1 space-y-2"><div class="skeleton h-5 w-48" /><div class="skeleton h-4 w-2/3" /></div>
      </div>
    </div>

    <div v-else-if="store.error && !draft" class="card p-8 text-center" role="alert">
      <p class="font-semibold">تعذّر تحميل ملفات الحوكمة.</p>
      <p class="mt-1 text-sm text-ink-muted">{{ store.error }}</p>
      <button type="button" class="btn btn-outline btn-sm mt-4" @click="store.load(true).then(reset)"><RotateCw /> حاول مرة أخرى</button>
    </div>

    <template v-else-if="draft">
      <!-- Page heading -->
      <div class="card mb-6 grid gap-5 p-6 md:grid-cols-2">
        <FieldRenderer
          v-for="f in sectionFields.governance"
          :key="f.key"
          :field="f"
          :container="draft as unknown as Record<string, unknown>"
          :path="f.key"
          :errors="errors"
        />
      </div>

      <p v-if="!draft.folders.length" class="card p-8 text-center text-ink-muted">
        لا توجد مجلدات بعد.
        <button type="button" class="font-semibold text-ink underline underline-offset-4" @click="editFolder(null)">أضف أول مجلد</button>
      </p>

      <ol class="space-y-4">
        <li v-for="(folder, fi) in draft.folders" :key="folder.id" :class="['card', folderError(fi) && 'border-danger']">
          <!-- Folder row -->
          <div class="flex flex-wrap items-center gap-3 p-4 md:flex-nowrap md:gap-4 md:p-5">
            <button
              type="button"
              class="flex min-w-0 flex-1 items-center gap-4 text-start max-md:basis-full"
              :aria-expanded="openIds.has(folder.id)"
              :aria-controls="`gov-folder-${folder.id}`"
              @click="toggle(folder.id)"
            >
              <span
                :class="[
                  'grid size-12 shrink-0 place-items-center rounded-sm',
                  folder.files.length && !folder.coming_soon ? 'bg-navy text-ivory' : 'bg-surface-2 text-ink-muted',
                ]"
                aria-hidden="true"
              >
                <component :is="iconFor(folder.icon)" :size="24" :stroke-width="1.5" />
              </span>
              <span class="min-w-0 flex-1">
                <span class="block truncate font-heading font-bold">{{ folder.title || 'مجلد بلا اسم' }}</span>
                <span v-if="folder.text" class="block truncate text-sm text-ink-muted">{{ folder.text }}</span>
                <!-- Below md the status sits under the text, so the title keeps the row's width. -->
                <span :class="['status mt-1 md:hidden', folderStatus(folder).cls]">{{ folderStatus(folder).label }}</span>
              </span>
              <span :class="['status shrink-0 max-md:hidden', folderStatus(folder).cls]">{{ folderStatus(folder).label }}</span>
              <ChevronDown :size="20" :stroke-width="1.5" :class="['shrink-0 text-ink-muted', openIds.has(folder.id) && 'rotate-180']" aria-hidden="true" />
            </button>
            <div class="flex items-center gap-1 max-md:ms-auto">
              <button type="button" class="btn-icon" :disabled="fi === 0" :aria-label="`انقل مجلد «${folder.title}» لأعلى`" title="لأعلى" @click="moveFolder(fi, fi - 1)">
                <ArrowUp />
              </button>
              <button
                type="button"
                class="btn-icon"
                :disabled="fi === draft.folders.length - 1"
                :aria-label="`انقل مجلد «${folder.title}» لأسفل`"
                title="لأسفل"
                @click="moveFolder(fi, fi + 1)"
              >
                <ArrowDown />
              </button>
              <button type="button" class="btn btn-ghost btn-sm" @click="editFolder(fi)"><Pencil /> تعديل</button>
              <button type="button" class="btn-icon is-danger" :aria-label="`احذف مجلد «${folder.title}»`" title="احذف المجلد" @click="removeFolder(fi)">
                <Trash2 />
              </button>
            </div>
          </div>
          <p v-if="errors[`folders.${fi}.title`]" class="field-error px-5 pb-3">{{ errors[`folders.${fi}.title`] }} افتح «تعديل».</p>

          <!-- Files -->
          <div v-if="openIds.has(folder.id)" :id="`gov-folder-${folder.id}`" class="space-y-3 border-t border-line p-4 md:p-5">
            <p v-if="folder.coming_soon && folder.files.length" class="text-sm text-warning">
              المجلد معروض «قريبًا»، فملفاته مخفية عن الزوار. غيّر ذلك من «تعديل».
            </p>
            <ul v-if="folder.files.length" class="space-y-2">
              <li v-for="(file, i) in folder.files" :key="file.id" class="flex flex-wrap items-center gap-3 rounded-md border border-line p-3 md:flex-nowrap">
                <span class="grid size-10 shrink-0 place-items-center rounded-sm bg-bg text-accent-text" aria-hidden="true">
                  <FileText :size="20" :stroke-width="1.5" />
                </span>
                <div class="min-w-0 flex-1 basis-48">
                  <input
                    v-model="file.title"
                    class="input h-9"
                    dir="auto"
                    maxlength="120"
                    :aria-label="`اسم الملف ${i + 1} كما يظهر على الموقع`"
                    :aria-invalid="!!errors[`folders.${fi}.files.${i}.title`]"
                  />
                  <p class="mt-1 flex flex-wrap items-center gap-2 text-xs text-ink-muted">
                    <span class="chip">PDF</span>
                    <span v-if="file.size">{{ formatSize(file.size) }}</span>
                    <span>{{ file.pages.length }} {{ file.pages.length === 1 ? 'صفحة' : 'صفحات' }}</span>
                  </p>
                  <p v-if="errors[`folders.${fi}.files.${i}.title`]" class="field-error">{{ errors[`folders.${fi}.files.${i}.title`] }}</p>
                </div>
                <div class="flex items-center gap-1">
                  <a :href="assetUrl(file.href)" target="_blank" rel="noopener" class="btn-icon" :aria-label="`افتح ${file.title}`" title="افتح الملف">
                    <ExternalLink />
                  </a>
                  <label class="btn-icon" :title="`استبدل ملف ${file.title}`">
                    <RefreshCw aria-hidden="true" />
                    <span class="sr-only">استبدل ملف {{ file.title }}</span>
                    <input type="file" class="sr-only" :accept="PDF_ACCEPT" @change="replaceFile(folder, i, $event)" />
                  </label>
                  <button type="button" class="btn-icon" :disabled="i === 0" :aria-label="`انقل ${file.title} لأعلى`" title="لأعلى" @click="moveFile(folder, i, i - 1)">
                    <ArrowUp />
                  </button>
                  <button
                    type="button"
                    class="btn-icon"
                    :disabled="i === folder.files.length - 1"
                    :aria-label="`انقل ${file.title} لأسفل`"
                    title="لأسفل"
                    @click="moveFile(folder, i, i + 1)"
                  >
                    <ArrowDown />
                  </button>
                  <button type="button" class="btn-icon is-danger" :aria-label="`احذف ${file.title}`" title="احذف الملف" @click="removeFile(folder, i)">
                    <Trash2 />
                  </button>
                </div>
              </li>
            </ul>

            <FileUploadZone
              kind="pdf"
              :accept="PDF_ACCEPT"
              multiple
              :compact="folder.files.length > 0"
              :title="folder.files.length ? 'أضف ملفات PDF إلى هذا المجلد' : ''"
              hint="PDF حتى 20 ميغابايت. تُحوَّل صفحاته إلى صور تلقائيًا ليقرأها الزائر على أي جوال."
              :warning="PRIVACY"
              :items="queue(folder.id).items.value"
              @select="addFiles(folder, $event)"
              @cancel="queue(folder.id).cancel"
              @dismiss="queue(folder.id).remove"
            />
          </div>
        </li>
      </ol>
    </template>

    <!-- Save bar: appears with unsaved changes -->
    <div
      v-if="dirty || busy"
      class="fixed inset-x-0 bottom-0 z-30 border-t border-line bg-surface lg:start-64"
      role="region"
      aria-label="حفظ التعديلات"
    >
      <div class="mx-auto flex max-w-270 flex-wrap items-center gap-3 px-4 py-3 sm:px-8">
        <p class="me-auto text-sm text-ink-muted">{{ busy ? 'يرفع الملفات… احفظ بعد اكتمال الرفع.' : 'تعديلات لم تُحفظ بعد.' }}</p>
        <button type="button" class="btn btn-outline" :disabled="saving || !dirty" @click="discard">تراجع</button>
        <button type="button" class="btn btn-primary min-w-28" :disabled="saving || busy || !dirty" @click="save">
          {{ saving ? 'يحفظ…' : 'احفظ' }}
        </button>
      </div>
    </div>

    <DrawerPanel
      :open="folderEdit.open"
      :title="folderEdit.index === null ? 'مجلد جديد' : 'تعديل المجلد'"
      note="يظهر المجلد في صفحة «ملفات الحوكمة». يُحفظ مع باقي التعديلات عند الضغط على «احفظ»."
      @close="folderEdit.open = false"
    >
      <div v-if="folderEdit.data" class="space-y-6">
        <FieldRenderer
          v-for="f in folderFields"
          :key="f.key"
          :field="f"
          :container="folderEdit.data as unknown as Record<string, unknown>"
          :path="f.key"
          :errors="folderEdit.errors"
        />
        <label class="flex cursor-pointer items-start gap-3 rounded-md border border-line p-4">
          <input v-model="folderEdit.data.coming_soon" type="checkbox" class="mt-1 size-4 accent-navy" />
          <span>
            <span class="block text-sm font-semibold">اعرضه «قريبًا»</span>
            <span class="block text-sm text-ink-muted">يُخفي ملفات المجلد عن الزوار ويكتب «قريبًا» مكان العدد. المجلد الفارغ يظهر «قريبًا» تلقائيًا.</span>
          </span>
        </label>
      </div>
      <template #footer>
        <button type="button" class="btn btn-outline ms-auto" @click="folderEdit.open = false">إلغاء</button>
        <button type="button" class="btn btn-primary min-w-28" @click="applyFolder">{{ folderEdit.index === null ? 'أضف المجلد' : 'طبّق' }}</button>
      </template>
    </DrawerPanel>
  </section>
</template>
