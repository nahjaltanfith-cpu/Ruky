// PostToolUse hook: runs after every Edit/Write on the edited file.
// Exit code 2 sends the violations back to Claude to fix. Rules live in design-rules.mjs.
import fs from 'node:fs';
import { checkFile } from './design-rules.mjs';

let input;
try {
  input = JSON.parse(fs.readFileSync(0, 'utf8'));
} catch {
  process.exit(0);
}

const file = input.tool_input?.file_path ?? '';
const hits = checkFile(file);

if (hits.length) {
  console.error(
    `Design-system violations in ${file}:\n${hits.map((h) => `- ${h}`).join('\n')}\n` +
      'Fix them per .claude/skills/design-system/SKILL.md.'
  );
  process.exit(2);
}
