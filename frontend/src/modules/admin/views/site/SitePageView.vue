<script setup lang="ts">
import { computed, onMounted, watch } from 'vue'
import { onBeforeRouteLeave, useRoute, useRouter } from 'vue-router'
import { ArrowLeft, ExternalLink, Eye, Pencil, PencilLine, RotateCw } from 'lucide-vue-next'
import PageHead from '../../components/PageHead.vue'
import DrawerPanel from '../../components/DrawerPanel.vue'
import SectionEditor from '../../components/SectionEditor.vue'
import BlockSummary from '../../components/BlockSummary.vue'
import { sitePage, type Block } from '../../content/schemas'
import { useSectionDraft } from '../../composables/useSectionDraft'
import { timeAgo } from '../../lib/format'
import { useCmsSections } from '../../stores/sections'

/**
 * One site page in form mode (sharah DESIGN §2): its parts in the order a visitor sees them, each with what
 * it really says on the site, «تعديل» (the drawer) and «اعرضه على الموقع» (the visual editor at that page).
 */
const route = useRoute()
const router = useRouter()
const store = useCmsSections()
const editor = useSectionDraft()

const page = computed(() => sitePage(String(route.params.page)))
watch(page, (p) => !p && router.replace({ name: 'admin.dashboard' }), { immediate: true })
onMounted(() => store.load())

const data = (b: Block) => store.copy(b.section) as unknown as Record<string, unknown>
const row = (b: Block) => store.rows[b.section]

async function edit(b: Block) {
  await editor.open(b)
}
async function close() {
  await editor.close()
}
async function saveAndClose() {
  if (await editor.save()) await editor.close()
}

onBeforeRouteLeave(() => editor.release())
</script>

<template>
  <div v-if="page">
    <PageHead :title="page.label" :description="page.description">
      <a :href="page.path" target="_blank" rel="noopener" class="btn btn-outline"><ExternalLink /> اعرضها على الموقع</a>
      <RouterLink :to="{ name: 'admin.live', query: { page: page.key } }" class="btn btn-primary"><PencilLine /> عدّلها مرئيًا</RouterLink>
    </PageHead>

    <div v-if="store.loading && !store.loaded" class="space-y-4" aria-hidden="true">
      <div v-for="i in 3" :key="i" class="card space-y-3 p-6">
        <div class="skeleton h-5 w-40" />
        <div class="skeleton h-4 w-3/4" />
        <div class="skeleton h-4 w-1/2" />
      </div>
    </div>

    <div v-else-if="store.error" class="card p-8 text-center" role="alert">
      <p class="font-semibold">تعذّر تحميل أجزاء الصفحة.</p>
      <p class="mt-1 text-sm text-ink-muted">{{ store.error }}</p>
      <button type="button" class="btn btn-outline btn-sm mt-4" @click="store.load(true)"><RotateCw /> حاول مرة أخرى</button>
    </div>

    <ol v-else class="space-y-4">
      <li v-for="(b, n) in page.blocks" :key="b.id">
        <article class="card">
          <header class="flex flex-wrap items-center gap-x-4 gap-y-2 px-6 pt-5">
            <span class="num-badge" aria-hidden="true">{{ n + 1 }}</span>
            <div class="min-w-48 flex-1">
              <h2 class="text-lg font-bold">{{ b.label }}</h2>
              <p v-if="b.note" class="text-sm text-ink-muted">{{ b.note }}</p>
            </div>
            <div class="flex shrink-0 items-center gap-2">
            <RouterLink
              v-if="!b.manager"
              :to="{ name: 'admin.live', query: { page: page.key, block: b.id } }"
              class="btn btn-ghost btn-sm"
            >
              <Eye /> اعرضه على الموقع
            </RouterLink>
            <RouterLink v-if="b.manager" :to="{ name: b.manager.route }" class="btn btn-outline btn-sm">
              {{ b.manager.label }} <ArrowLeft />
            </RouterLink>
            <button v-else type="button" class="btn btn-outline btn-sm" @click="edit(b)"><Pencil /> تعديل</button>
            </div>
          </header>

          <div class="px-6 pt-4 pb-5">
            <BlockSummary v-if="!b.manager" :block="b" :data="data(b)" />
            <p v-else class="text-sm text-ink-muted">
              {{ (data(b).folders as unknown[]).length }} مجلدات. أنشئ المجلدات وارفع ملفات PDF وغيّر ترتيبها من مدير الملفات.
            </p>
          </div>

          <p class="border-t border-line px-6 py-2.5 text-xs text-ink-muted">
            <template v-if="row(b)?.updated_at">
              آخر تعديل {{ timeAgo(row(b)?.updated_at) }}<template v-if="row(b)?.updated_by"> · {{ row(b)?.updated_by?.name }}</template>
            </template>
            <template v-else>النص الأصلي للموقع، لم يُعدَّل بعد.</template>
          </p>
        </article>
      </li>
    </ol>

    <DrawerPanel
      :open="!!editor.block.value"
      :title="editor.block.value ? `تعديل: ${editor.block.value.label}` : ''"
      :note="editor.block.value ? `${page.label}${editor.block.value.note ? '، ' + editor.block.value.note : ''}` : ''"
      wide
      @close="close"
    >
      <SectionEditor
        v-if="editor.block.value && editor.draft.value"
        :block="editor.block.value"
        :draft="editor.draft.value"
        :errors="editor.errors.value"
      />
      <template #footer>
        <span v-if="editor.dirty.value" class="me-auto text-sm text-ink-muted">تعديلات لم تُحفظ بعد</span>
        <RouterLink
          v-else-if="editor.block.value"
          :to="{ name: 'admin.live', query: { page: page.key, block: editor.block.value.id } }"
          class="btn btn-ghost me-auto"
        >
          <Eye /> اعرضه على الموقع
        </RouterLink>
        <button type="button" class="btn btn-outline" @click="close">إلغاء</button>
        <button type="button" class="btn btn-primary min-w-28" :disabled="editor.saving.value || !editor.dirty.value" @click="saveAndClose">
          {{ editor.saving.value ? 'يحفظ…' : 'احفظ' }}
        </button>
      </template>
    </DrawerPanel>
  </div>
</template>
