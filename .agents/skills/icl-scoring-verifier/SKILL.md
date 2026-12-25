---
name: icl-scoring-verifier
description: Verify ICL ITATS server-authoritative scoring rules (v1.1), weighted readiness projections, append-only reassessment snapshots, and authorization invariants.
---

# ICL ITATS Scoring & Projection Verifier

Use this skill whenever editing `ScoringService`, `ReassessmentService`, `app/Projections/*`, `CareerContextService`, or evidence/assessment/development-plan mutations.

## Core Invariants
1. **Weighted Scoring (`App\Services\ScoringService::RULE_VERSION = 'v1.1'`):**
   - Verified evidence bonus: `+1.0 * relevance`, capped at `+2.0` per competency.
   - Pending (provisional) evidence bonus: `+0.5 * relevance`, capped at `+1.0` per competency.
   - `current_level = min(5.0, assessment_score + verified_bonus + provisional_bonus)`.
   - Gap sorting: open gaps first, then priority (`high > medium > low`), then `gap * weight` descending.
2. **Append-Only Snapshots:**
   - Never overwrite existing `reassessments` or `competency_snapshots` rows; always chain `previous_id` and update `reassessment_diff_projections`.
3. **Career Isolation & Authorization:**
   - Non-admin users may only resolve and select `careers.status === 'published'`.
   - `GET /careers/{slug}` is strictly read-only; target updates use `POST /careers/{slug}/select`.
   - Completing a `DevelopmentActivity` requires linked `activity_evidence` OR an explicit `reflection`/`override_reason`.
4. **AI Boundary:**
   - `AiSupportService` never alters scores and never calls external HTTP in PHPUnit tests; failed or opted-out calls fall back cleanly to `DeterministicFallbackProvider`.

## Verification Commands
```powershell
php artisan migrate:fresh --seed
php artisan icl:rebuild-projections
.\vendor\bin\pint --test
php artisan test --compact
```
