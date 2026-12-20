---
name: design-system-setup
description: Fills the project's design-system template (SKILL.md, tokens.css, reference component) from the user's brand identity. Use when the user runs /design-system-setup, asks to fill or set up the design system, or when design-system/SKILL.md still contains {{...}} placeholders.
---

# Design system setup

Goal: replace every `{{...}}` placeholder in `.claude/skills/design-system/` with real,
verified values, so the `design-system` skill can be enforced. Speak to the user in their language.

Shared reference library: `G:/Lan_Production/TFourthGitHub/ZNahgRepo/Ruky/frontend-design-kit/library` (its `INDEX.md` lists every reference).

## 0. Understand the project → `brief.md`
Read what already exists (README, existing pages, content, the brand guide). Then ask the user, in
ONE message, only what is still unknown from `brief.md`: what the project is, audience segments,
the one action a visitor must take, tone (is / is not), available photos and proof, sitemap,
similar sites and how this one should differ. Fill `brief.md` from the answers. Every later step
uses it.

## 1. Gather the identity
Sources, in order of preference:
1. Files the user points to: brand guide (PDF, PPTX, images), Figma exports, logo files.
2. Existing project styles (tailwind config, CSS variables, theme files) if the user says they are on-brand.
3. Questions to the user for anything still missing.

Read the sources fully. Extract: colors (with hex), fonts (Arabic and Latin), logo usage, the
signature pattern or motif, tone, and any do/don't rules the guide states.

Ask the user in ONE message for everything the sources did not settle. Typical gaps:
- Which color is the single accent for primary actions?
- The feel in 2–3 words, and 1–2 products whose restraint they like.
- How the pattern should appear (description or image) and where it is allowed.
- Corner style (sharp / slightly rounded), icon set, image style.
- RTL only, LTR only, or both? Light only, or dark mode too?
Do not invent brand values. A sensible default for something non-brand (spacing scale,
motion timing) is fine: say which defaults you chose.

## 2. Build the palette and verify contrast
- Map brand colors onto the token roles in SKILL.md. Brand palettes rarely include enough
  neutrals: derive surface, border and muted-text steps from the brand's darkest/lightest tones.
- Measure every text and UI pair:
  `node .claude/skills/design-system/scripts/contrast.mjs <fg> <bg> ...`
- If a brand color fails as text (< 4.5:1), keep it for large or decorative use and pick a
  darker or lighter step for text. Tell the user about each such adjustment.
- Write the measured ratios into the SKILL.md table.

## 3. Fill the files
1. `tokens.css`: replace values, remove the `{{...}}` comments, implement the real pattern in `.pattern`.
   Move it into the app's styles folder (e.g. `src/styles/tokens.css`) and import it globally.
   If the project uses Tailwind, map the tokens into the theme (v4: `@theme`; v3: `theme.extend`)
   and remove or override the default color palette so off-brand colors are unavailable.
   If fonts are self-hosted or from Google Fonts, wire up the loading.
2. `SKILL.md`: fill every placeholder, set `{{TOKENS_PATH}}` and `{{REFERENCE_PATH}}` to the real
   paths, delete options that do not apply, and add any brand-specific rules from the guide.
   Remove the "If this file still contains placeholders" note at the top.
3. Reference component: rewrite `reference.html` in the project's stack (React, Vue, plain HTML...)
   at a sensible path in the source tree, showing a section with the pattern, a card, a form field
   with error, primary/secondary/disabled buttons. Use tokens only. Delete `reference.html` if replaced.
4. If the project has no UI code yet, keep `reference.html` and the tokens file in place and say so.
5. `layouts.md`: fill the width placeholders from the tokens. Adjust or remove patterns that clash with
   the brief (e.g. drop the overlay header if there are no good photos).

## 3b. Pick references
- Read the library `INDEX.md`. Shortlist 6–12 references that fit the brief's tone, audience and
  content: at least one each for header, hero, sections and footer when available.
- Show the shortlist to the user (id, one line on why it fits, intended page or section) and let them
  add or remove items.
- Copy the approved files into `.claude/skills/design-system/references/` (images/ and code/), and write
  `references/INDEX.md` entries. Keep the library's "Take" and "Avoid" notes, and add "Use for:" pointing
  to this project's pages and sections.
- If the library lacks something important (e.g. no RTL hero), say so and suggest the user add references
  with `/add-reference` from the kit folder.

## 3c. Stop-hook commands
Look at the project's scripts (package.json, Makefile...). If it has lint, typecheck or test commands
that run in under ~2 minutes, propose adding them to `.claude/hooks/design-stop.config.json` under
`commands` (e.g. `"npm run lint --silent"`). Add only those the user approves, and run each once to
confirm it passes now: a command that already fails would block every task.

## 4. Verify
- `grep -rn "{{" .claude/skills/design-system` returns nothing (ignore matches in copied reference code).
- Render the reference component and check it at 375px and 1440px (and in RTL/LTR as configured).
- Edit one UI file to confirm the hook in `.claude/settings.json` runs (it prints violations, if any).

## 5. Report
Summarize in a few lines: final palette with contrast results, any brand colors adjusted and why,
defaults you chose, file locations. Then ask whether to delete this setup skill
(`.claude/skills/design-system-setup/`), since it is no longer needed.
