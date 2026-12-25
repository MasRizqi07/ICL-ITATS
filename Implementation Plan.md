# ICL ITATS Implementation Plan & Feature Status Ledger

## 1. Build Objective

Membangun dan menyempurnakan aplikasi web Laravel 13 + PostgreSQL yang siap didemonstrasikan secara end-to-end untuk alur:

```text
Login -> Target Karier -> Peta Kompetensi -> Asesmen & Bukti
-> Skill Gap (Rule v1.1) -> Rencana Pengembangan (+ AI Review)
-> Bukti Baru & Review Dosen -> Reassessment Before/After & Ekspor
```

## 2. Feature Status Ledger (Updated Post-Overhaul v2.0)

| Fase | Modul / Deliverable | Status | Bukti Verifikasi |
| :--- | :--- | :---: | :--- |
| **Phase 0** | Bootstrap, CI Pipeline (`Vite -> Pint -> PHPUnit`), `TestCase::withoutVite()`, `CareerContextService` | **DONE** | `.github/workflows/ci.yml`, `tests/TestCase.php` |
| **Phase 1** | Identity, Role Middleware, 4 Policies (`Career`, `Evidence`, `Activity`, `AI`), Profile, Settings Password & Privacy, Public Portfolio | **DONE** | `AuthorizationTest`, `OverhaulWorkflowsTest` |
| **Phase 2** | Multi-Career Catalog (3 published + 1 draft), explicit `POST /careers/{slug}/select`, Admin Career CRUD, Competency Mapping Matrix | **DONE** | `CareerSelectionTest`, `OverhaulWorkflowsTest` |
| **Phase 3** | Assessment Builder & Student Assessment Flow, Evidence Upload (URL + Private 10MB file), Edit/Resubmit `needs_revision`, Verified Delete Guard | **DONE** | `AssessmentValidationTest`, `EvidenceUploadAndValidationTest`, `OverhaulWorkflowsTest` |
| **Phase 4** | Weighted Scoring Engine `v1.1` (relevance scaling, bonus caps, priority sorting, score breakdown) & Skill Gap UI | **DONE** | `ScoringServiceTest`, `ScoringServiceV11Test` |
| **Phase 5** | Development Plan, Auto-Generate from Gaps, Activity Completion Evidence/Reflection Gate (`activity_evidence`) | **DONE** | `DevelopmentPlanTest`, `OverhaulWorkflowsTest` |
| **Phase 6** | Append-Only Reassessment Snapshots, `ReassessmentDiffProjector`, Before/After Comparator, SVG Trend Chart, Printable Export (`/reassessments/export`) | **DONE** | `RegressionJourneyTest`, `OverhaulWorkflowsTest` |
| **Phase 7** | Atomic Reviewer Queue + History, Anti Self-Review Policy, Student Progress Inspector, Role-Aware Notifications + `mark-read` | **DONE** | `AuthorizationTest`, `OverhaulWorkflowsTest` |
| **Phase 8** | Staged AI Pipeline (`AiProviderInterface`, `GeminiAiProvider`, `DeterministicFallbackProvider`), `ai_consent` Gate, `Terima / Edit / Tolak` Lifecycle | **DONE** | `AiProviderAndSecurityEdgeCasesTest` |
| **Phase 9** | CQRS-Lite Projections (`StudentReadiness`, `ReassessmentDiff`, `InstitutionAnalytics`), Admin Analytics Dashboard, Support Ticket Persistence | **DONE** | `php artisan icl:rebuild-projections`, `OverhaulWorkflowsTest` |
| **Phase 10** | Evolved Light + Obsidian UI Overhaul (`DESIGN.md`, Tailwind v4 `@layer components`), WCAG AA (19/19), Anti-Slop v4.1.0, Live Browser QA (1440px & 375px), Docs Suite | **DONE** | `78 passed (313 assertions)`, Pint PASS, Vite build PASS, 0 console errors |

## 3. Engineering Working Rules

1. Seluruh kalkulasi skor dan otorisasi bersifat *server-authoritative* dan berversi.
2. Tidak ada data survei fiktif, testimoni fiktif, nama tim fiktif, atau klaim metrik tanpa sumber.
3. Setiap perubahan skema menggunakan migrasi reversible dan seeder idempoten berlabel demo.
4. AI selalu bersifat opsional dengan fallback deterministik; test suite tidak pernah memanggil HTTP eksternal live.
5. Setiap fase diverifikasi dengan `./vendor/bin/pint --test`, `npm run build`, dan `php artisan test --compact`.

## 4. Definition of Done (Verified)

- [x] Perilaku user story inti berjalan end-to-end tanpa edit basis data manual.
- [x] Otorisasi peran dan Policy ditegakkan di sisi server (termasuk uji negatif `403`).
- [x] State kosong, validasi, error, loading, dan akses ditolak tersedia di layar inti.
- [x] Migrasi dan seeder idempoten berhasil pada `migrate:fresh --seed`.
- [x] Automated tests lulus 100% (`78 passed, 313 assertions`) dan Pint lulus tanpa pelanggaran.
- [x] Verifikasi interaktif desktop (`1440px`) dan mobile (`375px`) lulus pada Light dan Obsidian Dark tanpa horizontal overflow dan 0 console error.
- [x] Seluruh dokumentasi proyek (`README.md`, `PRD.md`, `Architecture.md`, `Database Architecture.md`, `DESIGN.md`, `Design Systems.md`, `docs/DEPLOYMENT.md`, `docs/LICENSES.md`, `CONTRIBUTING.md`, `SECURITY.md`, `CHANGELOG.md`) mutakhir sesuai codebase.
