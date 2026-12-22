import shipped from './site-sections.json'

/**
 * The editable parts of the site (backend: App\Enums\SiteSectionKey). The CMS stores one JSON document per
 * key; the site reads them from /api/v1/public/sections. `site-sections.json` is the text the site shipped
 * with: the backend seeds it into the database, and the site falls back to it when the API cannot be reached.
 * It must stay identical to backend/database/data/site-sections.json (checked by a unit test).
 *
 * Asset fields hold a site-relative path (/storage/media/... for uploads, /docs/... for shipped files),
 * or null for "use the built-in picture".
 */
export type Asset = string | null

export interface ValueItem {
  title: string
  text: string
}
export interface GoalItem {
  title: string
  text: string
  icon: string | null
  icon_image: Asset
}
export interface PathItem {
  key: 'people' | 'orgs'
  label: string
  title: string
  text: string
  includes: string[]
  cta_label: string
  cta_link: string
}
export interface ProgramItem {
  slug: string
  title: string
  audience: string | null
  summary: string
  points: string[]
  tags: string[]
  /** One photo per program: the home card and the programs page. */
  image: Asset
  image_alt: string | null
  cta_label: string
}
export interface ServiceItem {
  title: string
  text: string
  tags: string[]
  icon: string | null
  icon_image: Asset
}
export interface GovFile {
  id: string
  title: string
  href: string
  pages: string[]
  size: number | null
}
export interface GovFolder {
  id: string
  title: string
  text: string | null
  icon: string | null
  coming_soon: boolean
  files: GovFile[]
}

/** A PDF on the site and its pages as images (so it reads on every phone). */
export interface SiteDocument {
  href: string
  pages: string[]
  size: number | null
}
export interface Card {
  title: string
  text: string
}
export interface FaqItem {
  q: string
  a: string
}

interface PageHead {
  page_title: string
  page_lead: string | null
}

export interface SiteSections {
  identity: { vision: string; mission: string; mission_short: string; aim: string; tagline: string }
  about: {
    home_lead: string
    home_image: Asset
    /** The cut-out photo in the home hero; null keeps the bundled one. */
    hero_image: Asset
    /** The room photo behind the hero; null keeps the temporary one. */
    hero_bg_image: Asset
    /** Home hero headline; a line break in it breaks the line on desktop only. */
    hero_title: string
    /** The paragraph under the home hero headline. */
    hero_lead: string
    page_title: string
    page_lead: string | null
    mission_image: Asset
    values_lead: string | null
    highlights: { value: string; label: string }[]
  }
  values: { items: ValueItem[] }
  goals: { image: Asset; items: GoalItem[] }
  paths: { items: PathItem[] }
  programs: PageHead & {
    items: ProgramItem[]
    partner_title: string
    partner_lead: string | null
    partner_steps: Card[]
    band_text: string | null
    band_title: string
  }
  services: PageHead & {
    items: ServiceItem[]
    /** The navy request band at the bottom of the page; its last word is coral. */
    request_title: string
    request_text: string
    request_button: string
    faq: FaqItem[]
  }
  governance: PageHead & { folders: GovFolder[] }
  /** Names and roles only: never ID numbers. The first member is the chairman. */
  board: PageHead & {
    term_label: string | null
    members: { name: string; role: string }[]
    chairman_message: string
    chairman_image: Asset
  }
  bylaws: PageHead & {
    title: string
    text: string | null
    document: SiteDocument
    facts: { label: string; value: string }[]
    parts: string[]
    faq_title: string
    faq: FaqItem[]
  }
  volunteer: PageHead & { areas_title: string; areas: Card[]; image: Asset; faq_title: string; faq: FaqItem[] }
  donate: PageHead & {
    ways_title: string
    ways: Card[]
    form_title: string
    form_lead: string | null
    band_text: string | null
    band_title: string
  }
  contact: PageHead & {
    reply_note: string | null
    /** The line quoted over the photo beside the form. */
    quote: string
    /** The photo beside the form; null keeps the temporary one. */
    image: Asset
  }
}

export type SectionKey = keyof SiteSections

export const sectionKeys = Object.keys(shipped) as SectionKey[]

/** A fresh copy of the shipped text (callers may edit it). */
export function shippedSections(): SiteSections {
  return structuredClone(shipped) as SiteSections
}

/** Site-relative asset path → URL (respects the app's base path). */
export function assetUrl(path: string): string {
  return `${import.meta.env.BASE_URL.replace(/\/$/, '')}${path}`
}

/** 01, 02, 03 … */
export const num = (i: number) => String(i + 1).padStart(2, '0')
