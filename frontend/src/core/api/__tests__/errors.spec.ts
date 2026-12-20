import { describe, expect, it } from 'vitest'
import { ApiError, kindFromStatus } from '../errors'

describe('kindFromStatus', () => {
  it.each([
    [401, 'unauthenticated'],
    [403, 'forbidden'],
    [419, 'csrf'],
    [422, 'validation'],
    [429, 'rate_limited'],
    [500, 'server'],
    [503, 'server'],
  ] as const)('%i -> %s', (status, kind) => {
    expect(kindFromStatus(status)).toBe(kind)
  })

  it('returns the first message of a field', () => {
    const error = new ApiError('validation', 'x', 422, { email: ['bad', 'worse'] })
    expect(error.field('email')).toBe('bad')
    expect(error.field('name')).toBeUndefined()
  })
})
