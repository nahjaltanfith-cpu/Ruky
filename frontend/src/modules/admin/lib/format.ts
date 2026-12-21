/** Dates in Arabic words with Latin digits (as on the site): «قبل ٣ ساعات» → «قبل 3 ساعات». */
const rtf = new Intl.RelativeTimeFormat('ar-SA-u-nu-latn', { numeric: 'auto' })

export function timeAgo(iso: string | null | undefined): string {
  if (!iso) return ''
  const seconds = Math.round((new Date(iso).getTime() - Date.now()) / 1000)
  const steps: [Intl.RelativeTimeFormatUnit, number][] = [
    ['year', 31536000],
    ['month', 2592000],
    ['week', 604800],
    ['day', 86400],
    ['hour', 3600],
    ['minute', 60],
  ]
  for (const [unit, size] of steps) {
    if (Math.abs(seconds) >= size) return rtf.format(Math.round(seconds / size), unit)
  }
  return 'الآن'
}
