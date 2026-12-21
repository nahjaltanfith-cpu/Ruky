<script setup lang="ts">
import { computed } from 'vue'
import { assetUrl, type SiteDocument } from '@/modules/public/content/sections'
import { iconFor } from '@/shared/icons/registry'
import { blockFields, type Block, type Field } from '../content/schemas'

/**
 * What a block really says on the site, in a few lines (sharah DESIGN §7 «كارت الجزء»): the first line of
 * each text, thumbnails, and the titles of list items as chips.
 */
const props = defineProps<{ block: Block; data: Record<string, unknown> }>()

const fields = computed(() => blockFields(props.block))
const text = (f: Field) => String(props.data[f.key] ?? '').trim()
const doc = (f: Field) => props.data[f.key] as SiteDocument | undefined
const strings = (f: Field) => (Array.isArray(props.data[f.key]) ? (props.data[f.key] as string[]) : [])
const list = (f: Field) => (Array.isArray(props.data[f.key]) ? (props.data[f.key] as Record<string, unknown>[]) : [])
</script>

<template>
  <div class="space-y-3">
    <template v-for="f in fields" :key="f.key">
      <div v-if="f.type === 'text' || f.type === 'textarea'" class="min-w-0">
        <p class="text-xs text-ink-muted">{{ f.label }}</p>
        <p v-if="text(f)" class="line-clamp-2 text-sm">{{ text(f) }}</p>
        <p v-else class="text-sm text-ink-muted">لم يُكتب، فلا يظهر على الموقع.</p>
      </div>

      <div v-else-if="f.type === 'image'" class="flex items-center gap-3">
        <img
          v-if="data[f.key] || f.fallback"
          :src="data[f.key] ? assetUrl(String(data[f.key])) : f.fallback!.photos(f.key)[0]"
          alt=""
          :class="['size-14 shrink-0 rounded-sm border bg-bg object-cover', data[f.key] ? 'border-line' : 'border-dashed border-line-strong']"
        />
        <span v-else class="grid size-14 shrink-0 place-items-center rounded-sm border border-dashed border-line-strong text-xs text-ink-muted">
          لا صورة
        </span>
        <p class="text-sm text-ink-muted">
          {{ f.label
          }}{{ data[f.key] ? '' : f.fallback?.kind === 'default' ? ': الصورة الأصلية' : ': صورة مؤقتة حتى ترفع صورة' }}
        </p>
      </div>

      <div v-else-if="f.type === 'document' && doc(f)" class="flex items-center gap-3">
        <img
          v-if="doc(f)!.pages[0]"
          :src="assetUrl(doc(f)!.pages[0]!)"
          alt=""
          class="h-14 w-10 shrink-0 rounded-sm border border-line bg-bg object-cover object-top"
        />
        <p class="text-sm text-ink-muted">{{ f.label }}: {{ doc(f)!.pages.length }} {{ doc(f)!.pages.length === 1 ? 'صفحة' : 'صفحات' }}</p>
      </div>

      <div v-else-if="f.type === 'strings'">
        <p class="text-xs text-ink-muted">{{ f.label }} · {{ strings(f).length }}</p>
        <p v-if="!strings(f).length" class="text-sm text-ink-muted">لا يوجد بعد.</p>
        <ul v-else class="mt-1 flex flex-wrap gap-1.5">
          <li v-for="(item, i) in strings(f).slice(0, 8)" :key="i" class="chip max-w-64 text-ink"><span class="truncate">{{ item }}</span></li>
        </ul>
      </div>

      <div v-else-if="f.type === 'items'">
        <p class="text-xs text-ink-muted">{{ f.label }} · {{ list(f).length }}</p>
        <p v-if="!list(f).length" class="text-sm text-ink-muted">لا يوجد بعد.</p>
        <ul v-else class="mt-1 flex flex-wrap gap-1.5">
          <li v-for="(item, i) in list(f).slice(0, 8)" :key="i" class="chip max-w-64 gap-1.5 text-ink">
            <component
              :is="iconFor(item.icon as string)"
              v-if="f.fields.some((x) => x.type === 'icon')"
              :size="14"
              :stroke-width="1.5"
              aria-hidden="true"
            />
            <span class="truncate">{{ item[f.titleKey] || '—' }}</span>
          </li>
          <li v-if="list(f).length > 8" class="px-1 text-xs text-ink-muted">و{{ list(f).length - 8 }} أخرى</li>
        </ul>
      </div>
    </template>
  </div>
</template>
