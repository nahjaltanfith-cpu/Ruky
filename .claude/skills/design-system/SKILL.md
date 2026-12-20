---
name: design-system
description: Mandatory visual identity rules for this project. Use before creating, editing, or reviewing ANY UI — components, pages, styles, layouts, icons, or interface copy.
---

# Design System: رُقي (Ruqi)

Source of truth for the brand: `brand/Ruqi-Brand-Assets/07_Brand-Guidelines/Ruqi_Brand_Guidelines.pdf`
(local only, not in git). This file turns it into web rules.

## Character (read first)
Calm, structured and trustworthy: an institution for human capital that talks with confidence and
explains with clarity. Warm ivory pages, deep navy for weight, and one coral spark that stays rare.
Professional, credible, modern. Never crowded, never childish, never showy.

Restraint we share with: the brand guide itself (ivory pages, navy panels, square grid), Stripe Press,
well-made government annual reports.

## Operating rules
1. Every color, radius, shadow, spacing and font value comes from `frontend/src/styles/tokens.css`
   (Tailwind v4 `@theme`: use the utilities it generates, e.g. `bg-surface`, `text-ink`, `rounded-md`).
   No raw hex, no arbitrary values (`p-[13px]`, `text-[#...]`). Tailwind's default palette is reset.
2. If a needed value does not exist in tokens, stop and ask. Do not invent one.
3. Before writing a new component, open `frontend/src/shared/design/DesignReference.vue`
   (route `/_design`) and match its structure, spacing rhythm and state handling.
   Reuse `UiButton`, `BrandLogo`, `BrandPattern`, and the components in `frontend/src/modules/public/components/`.
4. When a request is visually ambiguous, choose the more restrained option.
5. After UI work, render the page and check it at 375px and 1440px (RTL) before reporting done.

## Files in this skill
| File | Read when |
|---|---|
| `brief.md` | always, before any design decision: what the project is and who it is for |
| `layouts.md` | before any header, hero, section or page |
| `references/INDEX.md` | before any header, hero, section or page: open the referenced images that match |
| `frontend/src/shared/design/DesignReference.vue` | before any new component |

## Page and section workflow
For a new page, or a new header, hero or section:
1. **Read** `brief.md`, `layouts.md` and `references/INDEX.md`. Open (view) the 2–4 references whose
   "Use for" matches the task.
2. **Plan before code.** Show the user a short plan and wait for approval on new pages:

   | # | Section | Purpose (from brief) | Content | Layout pattern | Width | Reference | What makes it not generic |
   |---|---|---|---|---|---|---|---|

   Check the plan against `layouts.md`: varied rhythm, no two consecutive sections with the same layout,
   at least two deliberate box-breaks, one primary action.
3. **Build section by section**, tokens only, matching the reference's proportions and spacing rather
   than its colors and assets.
4. **Compare.** Render a screenshot of the result and look at it next to the reference. Fix concrete
   differences (proportions, type scale, spacing, alignment) before reporting done.
For small edits to an existing section, steps 1 and 4 are enough.

## Color tokens (Tailwind name → value)
| Token | Value | Use | Contrast (measured) |
|---|---|---|---|
| `bg` | #F6F1E7 ivory | page background | — |
| `surface` | #FFFFFF | cards, panels | — |
| `surface-2` | #E8DCC6 sand | secondary bands, form panels | — |
| `line` | #E2D8C4 | decorative 1px dividers, card edges | decorative |
| `line-strong` | #7E8495 | input and control borders (on ivory/white only) | 3.32 ivory, 3.74 white |
| `ink` | #15203C navy | body, headings | 14.12 ivory, 15.89 white, 11.72 sand |
| `ink-muted` | #525A70 | secondary text | 6.11 ivory, 6.87 white, 5.07 sand |
| `accent` | #C2402B | ONE primary action per view (Donate) | 5.17 with `on-accent` |
| `accent-hover` | #A83524 | hover of accent | 6.56 with `on-accent` |
| `on-accent` | #FFFFFF | text on accent | |
| `accent-text` | #B23A27 | small coral labels (eyebrows) on ivory/white, never on sand | 5.29 ivory, 5.95 white |
| `spark` | #E6543D brand coral | pattern diamonds, icons, decoration, headings ≥ 24px on navy | 4.27 navy (large only), 3.31 ivory (graphics only) |
| `navy` / `navy-2` | #15203C / #1E2B4F | dark bands and panels (use `theme-dark`) | ivory on navy 14.12 |
| `mint` | #2FB79A | charts and indicators only | graphics only |
| `focus` | navy; coral inside `theme-dark` | focus ring | ≥ 3:1 vs adjacent |
| `danger` / `success` / `warning` | #B42318 / #1A7360 / #9A5B00 | status only, never decoration | 5.84 / 5.09 / 4.82 on ivory |

Brand ratio (guide): navy 45%, ivory 35%, sand 10%, coral as a spark only. Accent covers under ~10% of any screen.
Adjustment: brand coral #E6543D fails as text and as button background (3.31–4.27). Buttons use the darker
`accent`, small coral text uses `accent-text`. The original coral stays for graphics and large headings on navy.

`theme-dark` (class) re-maps `bg`, `surface`, `ink`, `ink-muted`, `line`, `accent-text`, `focus` for navy sections:
inside it, write the same utilities and they stay legible.

## Typography (guide p.06)
- Headings: Alexandria, weights 700 (sub-headings) and 800 (page titles). Logo is never typeset.
- Body: IBM Plex Sans Arabic, weights 400 / 500 / 600 (labels).
- Line-height: body 1.8 (`leading-body`), headings 1.3. Never apply letter-spacing to Arabic.
- Scale (px): 12 / 14 / 16 / 18 / 24 / 32 / 40 / 56 / 72 (`text-xs` … `text-5xl`). No other sizes.
  Page title 40–72 (800), section title 24–32 (700), body 16–18, label 12–14 (600).
- Paragraph max width: 68ch (`max-w-narrow` for text blocks).
- Uppercase + letter-spaced labels: only the Latin "RUQI" inside the logo file.

## Spacing and shape
- Spacing: 4px base. Steps 1 2 3 4 6 8 12 16 24 32 (= 4 … 128px). Section padding `py-24` desktop, `py-16` mobile.
- Radius: `rounded-sm` 8px (buttons, inputs), `rounded-md` 16px (cards, panels). `rounded-full` for avatars only.
- Elevation: borders first. `shadow-1` only for popovers, menus, dialogs.
- RTL only. Use logical utilities (`ps-*`, `pe-*`, `ms-*`, `me-*`, `start-*`, `end-*`, `text-start`).

## Signature pattern (guide p.07)
- What: a grid of squares, gap = 1/4 square. Filled ivory squares get denser toward the left
  (forward in Arabic), outlined squares are future skills, coral diamonds ≤ 5% of cells. On navy.
- Implementation: `<BrandPattern>` inside an element with the `.pattern` class (colors live in tokens).
  Never re-implement it inline.
- Allowed in: hero bands, page-title bands, the donate band, footer top edge, empty states.
- Forbidden: behind body text, inside cards, inside forms. At most one patterned region per viewport.
- Text over the pattern always sits on a solid navy block.

## Logo (guide p.03–04)
- Only the official files via `<BrandLogo>` (`color` on ivory/white, `reversed` on navy). Min width 120px.
- Never stretch, rotate, recolor, remove the outlined squares, or place on a busy background.
- Safe space: one square width on every side.

## Interaction states (every interactive element needs all of them)
| State | Spec |
|---|---|
| Hover | background moves one step or border → `ink-muted`. No scale, no shadow growth, no glow. |
| Focus-visible | `outline: 2px solid var(--color-focus); outline-offset: 2px` (global in tokens). |
| Active | `translate-y-px` |
| Disabled | `opacity-45`, `cursor-not-allowed`, no hover change |
| Loading | skeleton matching the final layout, or inline spinner; button width stays fixed |
| Error | `danger` border plus message text under the field; never color alone |

Motion: `duration-(--duration)` with `ease-brand`, only on color, background, border and opacity. Reduced motion respected.

## Icons and imagery
- Icon set: `lucide-vue-next` only, stroke 1.5, sizes 16 / 20 / 24. Never emoji as icons.
- Images: real photos of the association's people and programs. Until they exist, use `<TempImage>`
  (a labelled placeholder), never stock filler or AI imagery.

## Copy
- Formal Modern Standard Arabic, concrete verbs that say what happens ("سجّل في البرنامج"), not hype.
- Banned: ثوري، سحري، بلا حدود، الأفضل على الإطلاق، unlock, seamless, supercharge, elevate, revolutionize, effortless, magic.
- Never fabricate stats, names, partners or testimonials. Use `[placeholder: ...]` brackets in Arabic: `[اسم العضو]`.

## Forbidden, with the replacement
| Don't | Do instead |
|---|---|
| Gradients of any kind, gradient text | solid tokens |
| `backdrop-blur`, glassmorphism | solid surface |
| Colored or glowing shadows | border or `shadow-1` |
| `hover:scale-*`, bounce, float, pulsing dots | color-only state changes |
| Purple / indigo / violet / teal-as-decoration | palette colors only (mint is for data only) |
| Three equal cards with icon-in-rounded-square | a layout chosen from the content (`layouts.md`) |
| Centered hero with headline, two buttons and a blob | a hero pattern from `layouts.md` or a reference |
| Every section in the same container width | the width scale in `layouts.md` |
| Centering everything | start-aligned by default |
| "✨ New" badges, emoji, sparkles | plain text label, accent border if needed |
| Coral as large fills or body text | coral as a spark: diamonds, one label, one action |

## Done checklist
- [ ] Page followed an approved plan; layouts vary; at least two deliberate box-breaks
- [ ] Compared against the chosen reference(s) and differences fixed
- [ ] No raw hex or arbitrary values outside the tokens file
- [ ] Every interactive element has hover, focus-visible, active, disabled
- [ ] Text contrast ≥ 4.5:1, UI boundaries ≥ 3:1 (measured)
- [ ] Works at 375px and 1440px, RTL
- [ ] Only one accent-colored action per view
- [ ] Pattern used only where allowed
- [ ] Rendered and visually checked
