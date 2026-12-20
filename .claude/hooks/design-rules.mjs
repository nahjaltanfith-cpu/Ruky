// Shared design-system rules, used by design-guard.mjs (after each edit) and design-stop.mjs (before finishing).
// Tune the rules list to your project. tokens.css and .claude/ are exempt: raw values live in tokens only.
// Optional "uiPaths" in design-stop.config.json limits checks to those folders (e.g. ["frontend/src"]),
// for repos that also hold a backend or other non-UI code. Empty or missing = the whole project.
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const UI_FILE = /\.(tsx?|jsx?|css|scss|html|vue|svelte|astro)$/;

const hookDir = path.dirname(fileURLToPath(import.meta.url));
const projectDir = process.env.CLAUDE_PROJECT_DIR || path.resolve(hookDir, '..', '..');
let uiPaths = [];
try {
  uiPaths = JSON.parse(fs.readFileSync(path.join(hookDir, 'design-stop.config.json'), 'utf8')).uiPaths ?? [];
} catch {}
const normalize = (p) => p.replace(/\\/g, '/').replace(/^\.\//, '').replace(/\/+$/, '').toLowerCase();
const uiRoots = uiPaths.map(normalize).filter(Boolean);

function inUiPaths(file) {
  if (!uiRoots.length) return true;
  const rel = normalize(path.relative(projectDir, path.resolve(projectDir, file)));
  return uiRoots.some((root) => rel === root || rel.startsWith(root + '/'));
}

const rules = [
  [/bg-gradient-to-|bg-linear-|(?<!repeating-)linear-gradient\(|radial-gradient\(/, 'Gradient: use solid tokens'],
  [/bg-clip-text/, 'Gradient text is forbidden'],
  [/backdrop-blur|backdrop-filter/, 'Glassmorphism is forbidden'],
  [/\b(indigo|violet|purple|fuchsia)-\d{2,3}\b/, 'Color outside the palette'],
  [/shadow-\w+-\d{3}/, 'Colored shadow / glow is forbidden'],
  [/hover:scale-|animate-bounce|animate-ping/, 'Forbidden motion'],
  [/(?<!href=["'])(?<![\w&])#(?:[0-9a-fA-F]{8}|[0-9a-fA-F]{6}|[0-9a-fA-F]{3,4})\b(?![\w-])/, 'Raw hex: use var(--token)'],
  [/-\[\d+(?:\.\d+)?px\]/, 'Arbitrary px value: use the spacing scale'],
  [/\p{Extended_Pictographic}/u, 'Emoji in UI: use the icon set'],
];

export function isChecked(file) {
  return (
    UI_FILE.test(file) && !/tokens\.css$/.test(file) && !/[\\/]\.claude[\\/]/.test(file) && inUiPaths(file)
  );
}

// Returns a list of violation messages for one file ([] when clean, unreadable or exempt).
export function checkFile(file) {
  if (!isChecked(file)) return [];
  let src;
  try {
    src = fs.readFileSync(file, 'utf8');
  } catch {
    return [];
  }
  const hits = rules.filter(([re]) => re.test(src)).map(([, msg]) => msg);
  if (/outline:\s*none|\boutline-none\b/.test(src) && !/focus-visible/.test(src)) {
    hits.push('Outline removed with no :focus-visible replacement');
  }
  return hits;
}
