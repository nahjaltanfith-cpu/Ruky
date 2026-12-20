---
name: design-system
description: Mandatory visual identity rules for this project. Use before creating, editing, or reviewing ANY UI — components, pages, styles, layouts, icons, or interface copy.
---

# Design System: {{BRAND_NAME}}

> If this file still contains `{{...}}` placeholders, it has not been filled yet.
> Tell the user to run `/design-system-setup` before doing UI work, and do not guess values.

## Character (read first)
{{2–3 sentences describing the feel. Example: "Precise and architectural. Feels like a
well-printed technical manual: confident, calm, structured. Never playful, never glossy."}}

Restraint we share with: {{e.g. Linear docs, Stripe Press, museum signage}}.

## Operating rules
1. Every color, radius, shadow, spacing and font value comes from `{{TOKENS_PATH}}`. No raw hex, no arbitrary values (`p-[13px]`, `text-[#...]`).
2. If a needed value does not exist in tokens, stop and ask. Do not invent one.
3. Before writing a new component, open `{{REFERENCE_PATH}}` and match its structure, spacing rhythm and state handling.
4. When a request is visually ambiguous, choose the more restrained option.
5. After UI work, render the page and check it at 375px and 1440px, in RTL and LTR if both are supported, before reporting done.

## Files in this skill
| File | Read when |
|---|---|
| `brief.md` | always, before any design decision: what the project is and who it is for |
| `layouts.md` | before any header, hero, section or page |
| `references/INDEX.md` | before any header, hero, section or page: open the referenced images/code that match |
| `{{REFERENCE_PATH}}` | before any new component |

## Page and section workflow
For a new page, or a new header, hero or section:
1. **Read** `brief.md`, `layouts.md` and `references/INDEX.md`. Open (view) the 2–4 references whose
   "Use for" matches the task. Read reference code, not only images, when it exists.
2. **Plan before code.** Show the user a short plan and wait for approval on new pages:

   | # | Section | Purpose (from brief) | Content | Layout pattern | Width | Reference | What makes it not generic |
   |---|---|---|---|---|---|---|---|

   Check the plan against `layouts.md`: varied rhythm, no two consecutive sections with the same layout,
   at least two deliberate box-breaks, one primary action.
3. **Build section by section**, tokens only, matching the reference's proportions and spacing rather
   than its colors and assets.
4. **Compare.** Render a screenshot of the result and look at it next to the reference. List the concrete
   differences (proportions, type scale, spacing, alignment) and fix them before reporting done.
For small edits to an existing section, steps 1 and 4 are enough.

## Color tokens
| Token | Value | Use | Contrast |
|---|---|---|---|
| `--bg` | {{#FFFFFF}} | page background | — |
| `--surface` | {{...}} | cards, panels | — |
| `--surface-2` | {{...}} | featured sections, hover step | — |
| `--border` | {{...}} | decorative 1px dividers, card edges | decorative, no minimum |
| `--border-strong` | {{...}} | input and control borders | {{≥ 3:1 vs bg}} |
| `--text` | {{...}} | body, headings | {{≥ 12:1 on bg}} |
| `--text-muted` | {{...}} | secondary text only | {{≥ 4.5:1 on bg}} |
| `--accent` | {{...}} | ONE primary action per view, active states | {{≥ 4.5:1 with --on-accent}} |
| `--accent-hover` | {{...}} | hover of accent | |
| `--on-accent` | {{...}} | text on accent | |
| `--focus` | {{...}} | focus ring | {{≥ 3:1 vs adjacent}} |
| `--danger` / `--success` / `--warning` | {{...}} | status only, never decoration | |

Accent covers under ~10% of any screen. Status colors are never decorative.
Contrast values are measured with `scripts/contrast.mjs`, not estimated.

## Typography
- Headings: {{FONT}}, weights {{600}} only.
- Body: {{FONT}}, weights {{400 / 500}}.
- Arabic: {{FONT}}; line-height ≥ 1.7 for Arabic body text. Never apply letter-spacing to Arabic.
- Scale (px): {{12 / 14 / 16 / 20 / 24 / 32 / 48}}. No other sizes.
- Paragraph max width: 68ch.
- Uppercase + letter-spaced labels: {{not used | only for ...}}.

## Spacing and shape
- Spacing scale (px): {{4 / 8 / 12 / 16 / 24 / 32 / 48 / 64 / 96}}. Section padding {{96}} desktop, {{48}} mobile.
- Radius: `--radius-sm` {{4px}} (inputs, buttons), `--radius-md` {{8px}} (cards). Nothing rounder except avatars.
- Elevation: borders first. `--shadow-1` only for popovers, menus, dialogs.
- Use logical properties (`margin-inline-start`, `padding-inline`, Tailwind `ps-*`/`pe-*`). Layout must work in RTL and LTR.

## Signature pattern
- What: {{e.g. 24px isometric grid of 1px lines in --border at 60% opacity}}
- Implementation: the `.pattern` class in the tokens file. Never re-implement it inline.
- Allowed in: {{hero background, empty states, section dividers}}.
- Forbidden: behind body text, inside cards, inside forms.
- At most one patterned region per viewport.

## Interaction states (every interactive element needs all of them)
| State | Spec |
|---|---|
| Hover | background moves one step (`--surface` → `--surface-2`) or border → `--text-muted`. No scale, no shadow growth, no glow. |
| Focus-visible | `outline: 2px solid var(--focus); outline-offset: 2px;` Never remove the outline without this. |
| Active | {{one step darker background | translateY(1px)}} |
| Disabled | opacity .45, `cursor: not-allowed`, no hover change |
| Loading | skeleton matching the final layout, or inline spinner; button width stays fixed |
| Error | `--danger` border plus message text under the field; never color alone |

Motion: `var(--duration)` with `var(--ease)`, only on color, background, border and opacity. Respect `prefers-reduced-motion`.

## Icons and imagery
- Icon set: {{lucide}} only, stroke {{1.5}}, sizes {{16 / 20}}. Never emoji as icons.
- Images: {{real product screenshots | photography style ...}}. No AI blobs, no abstract 3D shapes.

## Copy
- Concrete verbs that say what happens ("Export invoices as CSV"), not hype.
- Banned words: unlock, seamless, supercharge, elevate, revolutionize, effortless, magic {{+ Arabic equivalents you dislike}}.
- Never fabricate stats, logos or testimonials. Use `[placeholder: real metric]`.

## Forbidden, with the replacement
| Don't | Do instead |
|---|---|
| Gradients of any kind, gradient text | solid tokens |
| `backdrop-blur`, glassmorphism | solid surface |
| Colored or glowing shadows | border or `--shadow-1` |
| `hover:scale-*`, bounce, float, pulsing dots | color-only state changes |
| Purple / indigo / violet {{unless in palette}} | palette colors only |
| Three equal cards with icon-in-rounded-square | a layout chosen from the actual content (`layouts.md`) |
| Centered hero with headline, two buttons and a blob | a hero pattern from `layouts.md` or a reference |
| Every section in the same container width | the width scale in `layouts.md` |
| Centering everything | start-aligned by default |
| "✨ New" badges, emoji, sparkles | plain text label, accent border if needed |
| Unmodified shadcn / Tailwind defaults | restyled to tokens |

## Done checklist
- [ ] Page followed an approved plan; layouts vary; at least two deliberate box-breaks
- [ ] Compared against the chosen reference(s) and differences fixed
- [ ] No raw hex or arbitrary values outside the tokens file
- [ ] Every interactive element has hover, focus-visible, active, disabled
- [ ] Text contrast ≥ 4.5:1, UI boundaries ≥ 3:1 (measured)
- [ ] Works at 375px and 1440px, RTL and LTR
- [ ] Only one accent-colored action per view
- [ ] Pattern used only where allowed
- [ ] Rendered and visually checked
