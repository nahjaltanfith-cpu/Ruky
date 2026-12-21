import { computed } from 'vue'
import { useSiteSettingsStore } from '../stores/settings'
import { org } from '../content/site'

export type SocialNetwork = 'x' | 'linkedin' | 'instagram' | 'youtube' | 'facebook'

export const socialLabels: Record<SocialNetwork, string> = {
  x: 'إكس (تويتر)',
  linkedin: 'لينكدإن',
  instagram: 'إنستغرام',
  youtube: 'يوتيوب',
  facebook: 'فيسبوك',
}

const text = (v: unknown): string | null => (typeof v === 'string' && v.trim() ? v.trim() : null)

/**
 * The association's contact details as set in the dashboard (Settings): e-mail, phone, address and
 * social accounts. The e-mail falls back to the address in content/site.ts; the phone and the address
 * there are placeholders, so they stay hidden until set. Links are checked to be https:// here too
 * (the server already refuses anything else).
 */
export function useOrgContact() {
  const settings = useSiteSettingsStore()

  const email = computed(() => text(settings.get('contact', 'email')) ?? org.email)
  const phone = computed(() => text(settings.get('contact', 'phone')))
  const address = computed(() => text(settings.get('contact', 'address')))
  const social = computed(() => {
    const links = settings.get<unknown>('social', 'links')
    if (!Array.isArray(links)) return []
    return links
      .filter(
        (l): l is { network: SocialNetwork; url: string } =>
          !!l && typeof l.url === 'string' && /^https:\/\//i.test(l.url) && l.network in socialLabels,
      )
      .map((l) => ({ network: l.network, href: l.url, label: socialLabels[l.network] }))
  })

  return { email, phone, address, social }
}
