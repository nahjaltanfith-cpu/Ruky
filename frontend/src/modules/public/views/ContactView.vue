<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import ContactCard from '../components/ContactCard.vue'
import { requestTypes } from '../content/site'
import { ed } from '../editing/bridge'
import { useSiteSections } from '../stores/sections'

/**
 * Contact page: the shared contact card. Partnership, membership, volunteering and consultations come
 * here with ?type=..., which preselects the request type.
 */
const route = useRoute()
const store = useSiteSections()
const c = computed(() => store.sections.contact)

type RequestType = (typeof requestTypes)[number]['value']
const isType = (v: unknown): v is RequestType => requestTypes.some((t) => t.value === v)
const type = computed<RequestType>(() => (isType(route.query.type) ? route.query.type : 'general'))
</script>

<template>
  <ContactCard :title="c.page_title" heading-tag="h1" :type="type" :title-attrs="ed('contact', 'page_title')" />
</template>
