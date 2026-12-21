import { describe, expect, it } from 'vitest'
import { programCell, valueColumns } from '../layout'

describe('valueColumns', () => {
  it('keeps up to five values on one row', () => {
    expect([1, 2, 3, 4, 5].map((n) => valueColumns(n).cols)).toEqual([1, 2, 3, 4, 5])
  })

  it('wraps more values into balanced rows', () => {
    expect(valueColumns(6).cols).toBe(3)
    expect(valueColumns(7).cols).toBe(4)
    expect(valueColumns(8).cols).toBe(4)
    expect(valueColumns(9).cols).toBe(3)
    expect(valueColumns(10).cols).toBe(5)
  })
})

describe('programCell', () => {
  it('turns a single program on the last row into the wide card', () => {
    expect(programCell(3, 4).wide).toBe(true)
    expect(programCell(0, 4).cell).toBe('lg:col-span-2')
  })

  it('lets two programs on the last row share it', () => {
    expect(programCell(3, 5).cell).toBe('lg:col-span-3')
    expect(programCell(4, 5).cell).toBe('lg:col-span-3')
    expect(programCell(2, 5).cell).toBe('lg:col-span-2')
  })

  it('keeps full rows of three as they are', () => {
    expect([0, 1, 2, 3, 4, 5].every((i) => programCell(i, 6).cell === 'lg:col-span-2')).toBe(true)
  })
})
