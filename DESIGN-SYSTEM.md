# MATECH Design System

Rules for building every page of the MATECH Communication website.
Live reference: create a private page using the **Design System (internal)** template
(visible to editors only, never indexed).

Source of truth: `theme.json` (editor presets) → `assets/src/scss/settings/_tokens.scss`
(primitives + semantic tokens) → components. Never hard-code a colour, size or
duration in a component; add or reuse a token.

---

## 1. Brand character

Corporate, precise, engineered. Generous white space, a restrained palette and
one signature motif: the **gold signal line** (short gold bar or underline) that
marks focus, progress and calls to action.

## 2. Colour

| Role | Token | Use |
|---|---|---|
| Brand / headings | `--mt-navy-800` `#0F2550` | Headings, primary buttons, logo |
| Dark surfaces | `--mt-navy-900/950` | Hero, CTA panel, footer, dark sections |
| Links / interactive | `--mt-navy-600` `#1D4F91` | Links, icons, eyebrows on light |
| Accent | `--mt-gold-500` `#F2C200` | Conversion buttons, signal lines, highlights |
| Text | `--mt-neutral-900` / `-600` | Body / secondary text |
| Lines | `--mt-neutral-200` | Borders, dividers |
| Backgrounds | white, `--mt-navy-50` | Page / alternate sections |

Rules
- **White is the default background.** Alternate with `l-section--subtle` (navy-50).
  Use at most one dark section between two light ones, plus hero, CTA and footer.
- **Gold is never text on white** (contrast 1.7:1). Gold is for fills, 2–3px lines,
  the `.t-highlight` underline, and text on navy only.
- **One gold button per view.** It is always the quote / inquiry action.
- Components use **semantic** tokens (`--mt-color-heading`, `--mt-color-text-muted`,
  `--mt-color-border`…). Wrap content in `.is-dark`, `l-section--dark`/`--deep`
  and the same components re-colour themselves for navy backgrounds.
- Text contrast: ≥ 4.5:1 for body, ≥ 3:1 for large text and UI borders (WCAG AA).

## 3. Typography

Inter (variable, self-hosted, optical sizing). Fluid sizes between 360px and 1440px.

| Style | Class | Size | Use |
|---|---|---|---|
| Display | `.t-display` | 44 → 80px | Home hero only |
| H1 | `h1`, `.t-h1` | 36 → 60px | One per page (page hero) |
| H2 | `h2`, `.t-h2` | 30 → 46px | Section titles |
| H3 | `h3`, `.t-h3` | 22 → 30px | Sub-sections |
| H4 | `h4`, `.t-h4` | 19 → 22px | Card titles |
| Lead | `.t-lead` | 18 → 21px | Section intros, hero intro |
| Body | — | 16px / 1.65 | Running text (max 68ch) |
| Small / Caption | `.t-small` / `.t-caption` | 14 / 13px | Meta, notes |
| Eyebrow | `.t-eyebrow` | 12px caps +14% | Label above headings |

Rules
- Exactly one `h1` per page. Never skip heading levels; use `.t-*` classes to change
  the look of a heading without changing its level.
- Headings: weight 700, negative tracking (already applied). Body: weight 400.
  Buttons and labels: 600. Avoid 300 and below.
- Sentence case for headings and buttons. Uppercase only for eyebrows.
- Highlight one key phrase per heading at most: `<span class="t-highlight">…</span>`.

## 4. Spacing & layout

- **4px scale**: `--mt-space-2xs 4 · xs 8 · sm 12 · md 16 · lg 24 · xl 32 · 2xl 48 · 3xl 64 · 4xl 96`.
- **Sections**: `.l-section` (64 → 112px), `--sm`, `--lg`. Never add ad-hoc vertical padding.
- **Containers**: `.l-container` 1240px (default), `--narrow` 760px (reading/forms),
  `--wide` 1440px. Gutters are fluid (16 → 40px).
- **Grids**: `.l-grid--2/3/4/auto`; gap is `--mt-grid-gap` (16 → 32px).
- **Flow**: `.l-stack` (vertical), `.l-cluster` (wrapping row), `.l-split` (2 columns ≥ 1024px).
- **Breakpoints** (min-width, mobile-first): sm 640 · md 768 · lg 1024 · xl 1280 · 2xl 1536.
  Desktop navigation starts at `lg`.
- **Radius**: 6px small controls · 10px buttons/inputs · 16px cards · 24px large panels.
- **Elevation**: none at rest on white (use borders); `shadow-sm` on grey sections;
  `shadow-lg` only on hover; `shadow-xl` for floating panels (CTA, mega menu).

## 5. Components

| Component | File | Variants |
|---|---|---|
| Button | `components/button.php` | accent · primary · secondary · outline · light · link; small/medium/large; icon-only; `.is-loading` |
| Card | `components/card.php` | default · elevated · feature (icon + "01") · dark |
| Section heading | `components/section-heading.php` | eyebrow or number · start/center · default/large · optional action |
| Badge | `components/badge.php` | neutral · info · success · accent · outline |
| Stat | `components/stat.php` | — |
| Accordion | `components/accordion.php` | native `<details>` |
| Logo grid | `components/logo-grid.php` | default · compact |
| Tech pattern | `components/tech-pattern.php` | dark (default) · `--light` |
| Page hero / CTA | `global/page-hero.php`, `global/cta-quote.php` | — |

Rules
- Build pages from components; add a variant before writing page-specific CSS.
- A linked card has **one** link (the stretched title link). Don't nest other links in it.
- Section heading order: eyebrow → title → intro → (action). Numbered eyebrows
  ("01") are for ordered sequences only (e.g. sections of one page).

## 6. Iconography & visuals

- Line icons on a 24px grid, 1.75–2px stroke, round caps, `currentColor`. Add new
  icons to `assets/icons/sprite.svg` in the same style.
- Icons in cards sit in a 52px tile (`--mt-color-icon-bg`).
- Technology visuals (`.u-bg-grid`, `.u-bg-dots`, `.u-bg-glow`, tech pattern) are
  decorative only, always behind content, and used at most once per section.
- Photography: real projects, equipment and team; cool colour grading; avoid generic
  stock imagery. Logos of partners/clients only with permission.

## 7. Motion

| Token | Value | Use |
|---|---|---|
| `--mt-duration-fast` | 150ms | Colour changes, small controls |
| `--mt-duration` | 250ms | Hover lift, buttons, cards |
| `--mt-duration-slow` | 450ms | Signal line, panels |
| `--mt-duration-slower` | 800ms | Scroll reveal, image zoom |
| `--mt-ease-out` | `cubic-bezier(.22,1,.36,1)` | Default easing |

- Hover: lift 1px (buttons) / 4px (cards), arrow nudge 3–4px, image zoom 1.05.
- Scroll reveal: `data-reveal` (`up` default, `fade`, `scale`); stagger children with
  `data-reveal-group`. Use on section content, not on navigation or above-the-fold text.
- Animate only `transform` and `opacity` (plus colours). No parallax, no autoplay
  carousels, no bouncing.
- `prefers-reduced-motion`: all transitions collapse, reveal is disabled, light
  pulses stop. Never rely on motion to convey information.

## 8. Accessibility (non-negotiable)

- Visible focus on every interactive element (2px ring, gold on dark sections).
- Touch targets ≥ 44px. Icon-only buttons need a text label (`icon_only` handles it).
- Everything works without JavaScript (menus, accordion, reveal, counters).
- Logical properties throughout (`margin-inline`, `inset-inline`) so Arabic RTL works.

## 9. Naming

`l-` layout · `c-` component (BEM: `c-card__title--large`) · `t-` typography ·
`u-` utility · `is-`/`has-` JS state · `data-*` JS hooks (never styled directly) ·
`ds-` style-guide only.
