import { describe, expect, it } from 'vitest'
import { safeRedirect } from '../guards'

describe('safeRedirect', () => {
  it('keeps admin paths', () => {
    expect(safeRedirect('/admin/posts?page=2')).toBe('/admin/posts?page=2')
  })

  it.each([
    '//evil.example/admin',
    'https://evil.example',
    '/posts',
    'javascript:alert(1)',
    undefined,
  ])('rejects %s', (value) => {
    expect(safeRedirect(value)).toEqual({ name: 'admin.dashboard' })
  })
})
