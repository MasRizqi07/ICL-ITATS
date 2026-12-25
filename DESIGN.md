# ICL ITATS Design Direction (Evolved Light + Obsidian)

## Brand & Aesthetic Thesis
- **Name:** Academic Precision Command Surface
- **Audience:** University students, career reviewers (lecturers), and curriculum administrators at ITATS Surabaya.
- **Dial (App Workspace):** `ENERGY 2 / RHYTHM 2 / MOTION 1`
- **Dial (Public Pages):** `ENERGY 2 / RHYTHM 3 / MOTION 2`
- **Differentiation Anchor:** Dual-Target Competency Matrix Bars (solid verified fill + provisional segment + vertical required-level pin + tabular monospace delta) and Append-Only Snapshot Diff Timelines.

## Color System (WCAG AA Verified)
Active palette capped to 2 core hues (Blue + Teal), semantic statuses (Amber + Red), and 1 isolated AI hue (Violet), over neutral canvas/surface layers.

### Light Mode (`:root`)
- `--bg-canvas`: `#F8FAFC`
- `--bg-surface`: `#FFFFFF`
- `--bg-elevated`: `#F1F5F9`
- `--text-primary`: `#0B1C30` (16.41:1 on canvas)
- `--text-secondary`: `#334155`
- `--text-muted`: `#475569` (7.58:1 on surface, 7.24:1 on canvas)
- `--border-subtle`: `#D9E0E8`
- `--accent-primary`: `#1D4ED8` (6.70:1 white on blue)
- `--accent-teal`: `#0F766E` (5.47:1 on white)
- `--accent-amber`: `#B45309` (5.02:1 on white)
- `--accent-red`: `#B42318` (6.57:1 on white)
- `--accent-ai`: `#6D28D9` (7.10:1 on white)

### Obsidian Dark Mode (`.dark`)
- `--bg-canvas`: `#0B1326`
- `--bg-surface`: `#0F172A`
- `--bg-elevated`: `#1E293B`
- `--text-primary`: `#F8FAFC` (17.68:1 on canvas)
- `--text-secondary`: `#CBD5E1` (12.46:1 on canvas)
- `--text-muted`: `#94A3B8` (6.96:1 on surface, 5.71:1 on elevated)
- `--border-subtle`: `rgba(148, 163, 184, 0.18)`
- `--accent-primary`: `#60A5FA` (7.02:1 on surface; `#0B1326` CTA text 7.28:1)
- `--accent-teal`: `#2DD4BF` (9.59:1 on surface)
- `--accent-amber`: `#FBBF24` (10.69:1 on surface)
- `--accent-red`: `#F87171` (6.45:1 on surface)
- `--accent-ai`: `#C4B5FD` (7.92:1 on elevated)

## Typography
- **Display & Headings:** `Plus Jakarta Sans` (600, 700, 800), fluid `clamp()`, tracking `-0.025em`.
- **Body & UI:** `DM Sans` (400, 500, 600), base `15px` (`0.9375rem`), line-height `1.6`.
- **Tabular Scores, Deltas & Slugs:** `JetBrains Mono` (500, 600), `font-variant-numeric: tabular-nums`.

## Anti-Slop Guardrails
- Zero em dashes (`—`), zero decorative emojis in headings/buttons, zero raw markdown asterisks in rendered UI.
- Glass `backdrop-filter` capped to 1 sticky header element; zero ambient `blur-3xl` orbs; zero dot-grid backgrounds; zero endless animations.
- Every interactive control meets >= 44x44px tap area on touch screens, shows `cursor: pointer` when enabled, and preserves visible `:focus-visible` rings in both Light and Obsidian themes.
