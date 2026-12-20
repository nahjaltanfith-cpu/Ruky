// Stop hook: runs when Claude is about to finish.
// 1. Re-checks every UI file Claude edited in this session against design-rules.mjs.
// 2. Runs the optional commands in design-stop.config.json (e.g. "npm run lint", "npm test").
// Exit code 2 keeps Claude working until they pass. After `maxBlocks` consecutive blocks it lets
// Claude stop and warns the user instead, so a problem Claude cannot fix never loops forever.
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { execSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';
import { checkFile, isChecked } from './design-rules.mjs';

let input;
try {
  input = JSON.parse(fs.readFileSync(0, 'utf8'));
} catch {
  process.exit(0);
}

const hookDir = path.dirname(fileURLToPath(import.meta.url));
const projectDir = process.env.CLAUDE_PROJECT_DIR || input.cwd || process.cwd();

let config = { commands: [], maxBlocks: 3, commandTimeoutSeconds: 180 };
try {
  config = { ...config, ...JSON.parse(fs.readFileSync(path.join(hookDir, 'design-stop.config.json'), 'utf8')) };
} catch {}

// Files Claude edited in this session, read from the transcript.
// If the transcript cannot be read, fall back to git's uncommitted files.
function editedFiles() {
  const files = new Set();
  try {
    const lines = fs.readFileSync(input.transcript_path, 'utf8').split('\n');
    for (const line of lines) {
      if (!line.includes('"tool_use"')) continue;
      let entry;
      try {
        entry = JSON.parse(line);
      } catch {
        continue;
      }
      const content = entry?.message?.content;
      if (!Array.isArray(content)) continue;
      for (const part of content) {
        const fp = part?.input?.file_path;
        if (part?.type === 'tool_use' && /^(Edit|Write|MultiEdit)$/.test(part.name) && fp) {
          files.add(path.resolve(projectDir, fp));
        }
      }
    }
    return [...files];
  } catch {}

  for (const cmd of ['git diff --name-only --relative HEAD', 'git ls-files --others --exclude-standard']) {
    try {
      const out = execSync(cmd, { cwd: projectDir, stdio: ['ignore', 'pipe', 'ignore'], encoding: 'utf8' });
      out.split(/\r?\n/).filter(Boolean).forEach((f) => files.add(path.resolve(projectDir, f)));
    } catch {}
  }
  return [...files];
}

const problems = [];

const uiFiles = editedFiles().filter(isChecked);

for (const file of uiFiles) {
  const hits = checkFile(file);
  if (hits.length) {
    problems.push(`${path.relative(projectDir, file)}:\n${hits.map((h) => `  - ${h}`).join('\n')}`);
  }
}

// Commands run only when this session touched UI files, so backend-only or Q&A turns stay fast.
for (const cmd of uiFiles.length ? config.commands : []) {
  try {
    execSync(cmd, {
      cwd: projectDir,
      stdio: ['ignore', 'pipe', 'pipe'],
      encoding: 'utf8',
      timeout: config.commandTimeoutSeconds * 1000,
    });
  } catch (err) {
    const output = `${err.stdout ?? ''}\n${err.stderr ?? ''}`.trim().split(/\r?\n/).slice(-40).join('\n');
    problems.push(`Command failed: ${cmd}\n${output}`);
  }
}

// Count consecutive blocks per session to avoid an endless loop.
const counterFile = path.join(os.tmpdir(), `claude-design-stop-${input.session_id ?? 'default'}.txt`);
if (!problems.length) {
  fs.rmSync(counterFile, { force: true });
  process.exit(0);
}

let blocks = 0;
try {
  blocks = Number(fs.readFileSync(counterFile, 'utf8')) || 0;
} catch {}

if (blocks >= config.maxBlocks) {
  fs.rmSync(counterFile, { force: true });
  console.log(
    JSON.stringify({
      systemMessage: `Design checks still failing after ${blocks} attempts; Claude stopped anyway. Review:\n${problems.join('\n')}`,
    })
  );
  process.exit(0);
}

fs.writeFileSync(counterFile, String(blocks + 1));
console.error(
  `Before finishing, fix these design-system / check failures (attempt ${blocks + 1} of ${config.maxBlocks}):\n\n` +
    `${problems.join('\n\n')}\n\nFollow .claude/skills/design-system/SKILL.md. ` +
    'If a failure is not caused by your changes or cannot be fixed, explain it to the user instead.'
);
process.exit(2);
