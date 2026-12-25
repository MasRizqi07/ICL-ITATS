# Walkthrough: ICL ITATS Comprehensive Overhaul (2026)

This walkthrough records the completed Phase 0 through Phase 8 overhaul of ICL ITATS, covering backend domain architecture, read-model projections, AI supporting pipeline, Evolved Light + Obsidian UI system, accessibility, and automated verification.

## 1. Architecture, Security & Domain Upgrades
- **Unified Career Resolution (`App\Services\CareerContextService`):** Replaced duplicated career-resolution logic across `ResolvesCareer` and `AppServiceProvider`, enforcing `status = 'published'` for non-admin users and moving student career selection to explicit `POST /careers/{slug}/select`.
- **Authorization Policies (`app/Policies/*`):** Added `CareerPolicy`, `EvidencePolicy`, `DevelopmentActivityPolicy`, and `AiGenerationPolicy` to enforce server-side ownership, reviewer self-review prevention, verified evidence delete protection, and draft career isolation.
- **Weighted Scoring Engine v1.1 (`App\Services\ScoringService`):** Added weighted readiness index, relevance-scaled evidence bonuses (verified capped at `+2.0`, pending provisional capped at `+1.0`), deterministic priority-then-weighted-gap sorting, and transparent score breakdown metadata.
- **CQRS-Lite Read-Model Projections (`app/Projections/*`):** Added `student_readiness_projections`, `reassessment_diff_projections`, and `institution_analytics_projections` tables, synchronous projectors, and `php artisan icl:rebuild-projections`.
- **Staged AI Supporting Pipeline (`app/Services/Ai/*`, `AiSupportService`):** Implemented `AiProviderInterface`, `GeminiAiProvider` (structured JSON with timeout/retry via Laravel HTTP client), and honest `DeterministicFallbackProvider` respecting `users.ai_consent` with full `Terima / Edit / Tolak` persistence.
- **Closed Functional Gaps:** Added Evidence Edit/Resubmit (`needs_revision -> pending`), Activity Completion Gate (linked `activity_evidence` OR explicit reflection/override), Reassessment Before/After Diff + SVG Trend Chart + Printable Export (`/reassessments/export`), Reviewer History & Student Progress Inspector, Admin Career/Mapping/Assessment/Analytics/Support Tickets CRUD, real Password & Privacy persistence, Public Verified Portfolio (`/p/{slug}`), Notification read tracking, and real Support Ticket submission.

## 2. Design System, Accessibility & Anti-Slop v4.1.0 Overhaul
- **Canonical Direction ([DESIGN.md](./DESIGN.md)):** Codified the Evolved Light + Obsidian system (`Plus Jakarta Sans`, `DM Sans`, `JetBrains Mono`) with 19/19 foreground/background pairs verified at WCAG AA (`>= 4.5:1`) via `contrast-check.py`.
- **Tailwind v4 CSS & Single JS Controller (`resources/css/app.css`, `resources/js/app.js`):** Wrapped component classes in `@layer components`, fixed duplicate dark-mode listeners, added base `cursor: pointer`, `:focus-visible`, `prefers-reduced-motion`, accessible Escape/focus-restoring modals and drawers, and live FAQ search.
- **Blade UI Component Kit (`resources/views/components/ui/*`):** Created `icon`, `status-badge`, `competency-bar`, `page-header`, `empty-state`, and `modal`.
- **Anti-Slop Cleanup:** Removed all em dashes, raw `*markdown*` asterisks, decorative H1 emojis, fictional team members on `/about`, hardcoded AI summary text, `user-scalable=no`, dot-grid patterns, ambient glow orbs, and endless pulse/float loops.
- **Project-Local Skills:** Added `.agents/skills/icl-scoring-verifier/SKILL.md` and `.agents/skills/icl-ui-gate/SKILL.md`.

## 3. Verification Commands
- `npm run build`: PASS
- `.\vendor\bin\pint --test`: PASS
- `php artisan migrate:fresh --seed`: PASS
- `php artisan icl:rebuild-projections`: PASS
- `php artisan test --compact`: 78 tests passed, 0 failed
