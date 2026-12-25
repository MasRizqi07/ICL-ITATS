---
name: icl-ui-gate
description: Enforce ICL ITATS Evolved Light + Obsidian visual tokens, WCAG AA contrast, Tailwind v4 cascade rules, and Anti-Slop v4.1.0 checks on Blade, CSS, and JS edits.
---

# ICL ITATS UI & Anti-Slop Quality Gate

Use this skill whenever editing `resources/views/**`, `resources/css/app.css`, `resources/js/app.js`, or `DESIGN.md`.

## Mandatory Checks
1. **Tailwind v4 Cascade:** Keep custom `.btn-*`, `.form-input`, and `.surface-*` rules inside `@layer components` in `resources/css/app.css` so utility classes (`hidden`, `px-*`, `min-h-*`) always override them predictably.
2. **Dual Theme (Light + Obsidian Dark):** Verify both `:root` and `.dark` contrast ratios stay `>= 4.5:1` for normal text and `>= 3:1` for UI boundaries (`contrast-check.py`). Keep theme toggle bound only once in `resources/js/app.js` via `[data-theme-toggle]`.
3. **Zero AI Slop:** No em dashes (`—`), no decorative emojis in headings/buttons, no literal `*markdown*` asterisks in Blade copy, no `user-scalable=no`, no `bg-dots-pattern`, no ambient `blur-3xl` orbs, no `animate-float` / `animate-ping` / `pulse-glow`, and no fictional people/stats.
4. **Responsive Reflow & Accessibility:** Verify `375px` (phone) and `1440px` (desktop) have zero horizontal overflow, `>= 44x44px` tap targets, visible `:focus-visible`, `Escape` closing for modals/drawers, and role-scoped navigation.

## Verification Commands
```powershell
npm run build
php artisan view:clear
php artisan test --compact
Select-String -Path "resources\views\**\*.blade.php","resources\css\*.css","resources\js\*.js" -Pattern "—|user-scalable=no|animate-float|animate-ping|pulse-glow|bg-dots-pattern|\*skill gap\*|\*snapshot\*"
```
