# Composition playbook

How pages are composed in this project. Read before designing any header, hero, section or page.
Project references (`references/INDEX.md`) override the generic patterns here when they disagree.

## Core principles
1. **Content decides layout.** Start from the real content (or specific placeholders) of each section, then
   pick the layout that serves it. Never start from "a hero, then three cards, then a CTA".
2. **Rhythm, not repetition.** Alternate density and width down the page. Two consecutive sections never
   share the same layout.
3. **Asymmetry by default.** Use 12 columns with unequal spans (7/5, 8/4, 5/7, 3/9) and offset starts.
   Symmetric, centered compositions are a deliberate choice for one moment per page at most.
4. **Break the box on purpose.** At least two sections per page escape the container (see techniques).
   Everything else aligns to the grid precisely, so the breaks read as intentional.
5. **Type as a graphic.** Scale contrast between headline and body is large (≥ 3×) in heroes and key moments.
6. **One focal point per viewport.** One primary action, one dominant element.

## Widths
| Name | Max width | Use |
|---|---|---|
| narrow | 680px (`max-w-narrow`) | long text, forms, articles |
| content | 1200px (`max-w-content`) | default sections |
| wide | 1360px (`max-w-wide`) | galleries, bento, comparison tables |
| full-bleed | 100vw | bands, photos, pattern areas |

## Techniques for breaking the box
- **Edge bleed:** content stays in the container on one side; the image runs to the viewport edge on the other.
- **Boundary crossing:** an image or card overlaps the next section with a negative margin. Change the background between the two sections so the overlap reads.
- **Full-bleed band:** a solid or patterned band across the viewport holding one statement, number or quote.
- **Oversized type:** a headline or numeral large enough to crop at the edge or sit behind content.
- **Sticky side heading:** the section title sticks on one side while the content scrolls on the other.
- **Horizontal rail:** a scroll-snapping row for galleries or case studies, with the first item aligned to the container and the last one bleeding off the edge.
- **Index numerals:** large `01 / 02 / 03` markers that structure a list instead of icons.

## Header patterns
- **H1 Standard:** logo at start, up to 6 nav items, one CTA at the end. Height 64–80px. A 1px bottom border appears on scroll instead of a shadow.
- **H2 Two-tier:** a small utility row (phone, language, login) above the main row. Suits institutions and services.
- **H3 Overlay:** transparent over a full-bleed hero, with light text. Becomes solid on scroll. Needs a photo with a calm area at the top.
Rules: the active item gets a 2px underline in `--accent`, not a pill. On mobile the menu opens as a full-height sheet, not a dropdown. The AR/EN toggle shows the language name, not a flag. Logo size follows the brand guide.

## Hero patterns
- **Split bleed:** 7/5 split. Headline, one line of support and one CTA on one side; a real photo or product view bleeding to the viewport edge on the other.
- **Typographic:** headline at `clamp(48px, 8vw, 120px)` with tight leading, starting at the grid edge. A small supporting image or the pattern sits in the remaining space.
- **Full-bleed photo:** content anchored bottom-start over a photo, with a flat dark overlay (`rgb(0 0 0 / .4)`) only when needed for legibility.
- **Proof first:** a short headline over a large real screenshot or artifact that is cropped by the next section.
- **Pattern field:** the signature pattern fills the hero; content sits on a solid block that interrupts the pattern.
Rules: headline at most ~8 words and specific to the project. One primary CTA, plus an optional text link. Height follows the content; use 100vh only for full-bleed photo heroes. Never combine a centered headline, two buttons and a decorative blob.

## Section patterns (alternatives to the three-card grid)
- **Numbered list:** rows with index numerals, a title and two lines of text, separated by 1px dividers.
- **Sticky aside:** a sticky title and intro on one side, scrolling items on the other.
- **Lead and supporting:** one large feature (8 columns) beside two or three smaller ones stacked (4 columns).
- **Bento:** unequal tiles with real content (a number, a photo, a quote). Every tile has a different job.
- **Statement band:** a full-bleed band holding one sentence or one large number.
- **Comparison table:** for options, plans or before/after.
- **Media and caption pairs:** alternating image and text placement only when there are at least three items. Vary the image sizes.
- **Quote:** one real testimonial in large type with name and role. Never a carousel of three made-up quotes.

## Page rhythm template
Plan each page as a sequence with deliberately varied density and width, for example:
`header → hero (bleed) → proof strip (narrow, quiet) → main offer (sticky aside) → statement band (full-bleed) → details (numbered list) → case/quote (wide) → CTA (pattern band) → footer`

## Footer
Treat the footer as a section: structured columns (about, links, contact, social), a legal row, and the logo.
Give it the same craft as the header.

## Spacing between and inside sections
- Section padding comes from tokens (desktop / mobile).
- Space between a heading and its content is always `--space-6` or `--space-7`; pick one and keep it.
- Related items sit closer together than unrelated ones. When in doubt, add more space between groups, not inside them.
