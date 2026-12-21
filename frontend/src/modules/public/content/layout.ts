/**
 * Layout rules for lists whose length is set in the CMS. Class names are written out in full so Tailwind
 * generates them.
 */

const valueWidths: Record<number, string> = {
  1: 'lg:w-full',
  2: 'lg:w-1/2',
  3: 'lg:w-1/3',
  4: 'lg:w-1/4',
  5: 'lg:w-1/5',
}

/**
 * Values band: up to five values share one row. More wrap into rows of 3, 4 or 5, picking the size that
 * leaves the fewest empty places in the last row (ties go to the wider row): 6 = 3 + 3, 7 = 4 + 3,
 * 8 = 4 + 4, 9 = 3 + 3 + 3, 10 = 5 + 5. The list is centered, so a shorter last row sits in the middle.
 */
export function valueColumns(count: number): { cols: number; width: string } {
  let cols = Math.max(1, count)
  if (count > 5) {
    const gap = (c: number) => (c - (count % c)) % c
    cols = [5, 4, 3].reduce((best, c) => (gap(c) < gap(best) ? c : best), 5)
  }
  return { cols, width: valueWidths[cols] ?? 'lg:w-1/3' }
}

/**
 * Home programs grid (6 tracks on lg): three cards per row. When the last row holds one program it becomes
 * one wide card (photo one third, text two thirds); when it holds two, they share the row.
 */
export function programCell(index: number, count: number): { cell: string; wide: boolean } {
  const rest = count % 3
  if (rest === 1 && index === count - 1) return { cell: 'lg:col-span-6 lg:grid lg:grid-cols-3 lg:gap-6', wide: true }
  if (rest === 2 && index >= count - 2) return { cell: 'lg:col-span-3', wide: false }
  return { cell: 'lg:col-span-2', wide: false }
}

/** Button targets from the CMS: a site path (/contact?type=program) or an https:// address. */
export const isExternal = (link: string) => link.startsWith('https://')
