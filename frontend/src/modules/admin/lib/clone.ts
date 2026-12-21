/**
 * Deep copy of section data. Sections are plain JSON, and this also works on Vue's reactive proxies,
 * which `structuredClone` refuses ("could not be cloned").
 */
export const clone = <T>(value: T): T => JSON.parse(JSON.stringify(value)) as T
