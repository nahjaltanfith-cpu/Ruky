// @vitest-environment node
import { readFileSync } from 'node:fs'
import { fileURLToPath } from 'node:url'
import { describe, expect, it } from 'vitest'
import shipped from '../site-sections.json'

describe('shipped site sections', () => {
  it('match the backend seed file, so the fallback text equals what the database starts with', () => {
    const backend = JSON.parse(
      readFileSync(fileURLToPath(new URL('../../../../../../backend/database/data/site-sections.json', import.meta.url)), 'utf8'),
    )
    expect(shipped).toEqual(backend)
  })

  it('keep the strategic goals at exactly five', () => {
    expect(shipped.goals.items).toHaveLength(5)
  })
})
