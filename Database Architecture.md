# ICL ITATS Database Architecture

## 1. Modeling Principles

1. **UUID Primary Keys:** Seluruh entitas domain dan proyeksi menggunakan UUID (`uuid('id')->primary()`) secara konsisten.
2. **Relational Integrity:** Foreign key (`foreignUuid`) diterapkan pada seluruh relasi inti dengan aturan `cascadeOnDelete` atau `nullOnDelete` sesuai semantik audit.
3. **Append-Only History:** Tabel `reassessments` dan `competency_snapshots` bersifat *append-only*; penilaian ulang selalu menambah baris baru yang menautkan `previous_id`.
4. **Versioned Rules:** Setiap `career_competencies` dan `reassessments` menyimpan `rule_version` (`v1.0` / `v1.1`).
5. **CQRS-Lite Read Models:** Tabel proyeksi (`*_projections`) bersifat derivatif dan dapat dibangun ulang kapan saja melalui `php artisan icl:rebuild-projections`.

## 2. Entity Relationship Overview

```mermaid
erDiagram
  USERS ||--o{ EVIDENCE : submits
  USERS ||--o{ ASSESSMENT_ATTEMPTS : takes
  USERS ||--o{ DEVELOPMENT_PLANS : owns
  USERS ||--o{ REASSESSMENTS : receives
  USERS ||--o{ AI_GENERATIONS : reviews
  USERS ||--o{ SUPPORT_TICKETS : creates
  USERS ||--o{ STUDENT_READINESS_PROJECTIONS : summarizes

  CAREERS ||--o{ CAREER_COMPETENCIES : requires
  COMPETENCIES ||--o{ CAREER_COMPETENCIES : mapped_in
  CAREERS ||--o{ ASSESSMENTS : defines
  CAREERS ||--o{ INSTITUTION_ANALYTICS_PROJECTIONS : aggregates

  ASSESSMENTS ||--o{ ASSESSMENT_ITEMS : contains
  ASSESSMENT_ATTEMPTS ||--o{ ASSESSMENT_RESULTS : records

  EVIDENCE ||--o{ EVIDENCE_COMPETENCIES : proves
  COMPETENCIES ||--o{ EVIDENCE_COMPETENCIES : proven_by
  EVIDENCE ||--o{ FEEDBACK : receives

  DEVELOPMENT_PLANS ||--o{ DEVELOPMENT_ACTIVITIES : tracks
  DEVELOPMENT_ACTIVITIES ||--o{ ACTIVITY_EVIDENCE : completed_with
  EVIDENCE ||--o{ ACTIVITY_EVIDENCE : satisfies

  REASSESSMENTS ||--o{ COMPETENCY_SNAPSHOTS : freezes
  REASSESSMENTS ||--o{ REASSESSMENT_DIFF_PROJECTIONS : compares
```

## 3. Schema Inventory (21 Domain & Projection Tables)

### 3.1 Identity, Access & Support
- **`users`**: `id` (UUID PK), `name`, `email` (unique), `password` (bcrypt), `role` (`student|reviewer|admin`), `program`, `semester`, `bio`, `avatar_url`, `target_career_id` (FK `careers.id` nullOnDelete), `reviewer_visibility` (bool), `ai_consent` (bool), `public_portfolio_enabled` (bool), `public_portfolio_slug` (unique nullable), `portfolio_links` (json nullable), `remember_token`, timestamps.
- **`support_tickets`**: `id` (UUID PK), `user_id` (nullable FK `users.id`), `name`, `email`, `category`, `message`, `status` (`open|in_progress|resolved`, indexed), `admin_note`, timestamps.

### 3.2 Career & Competency Curriculum
- **`careers`**: `id` (UUID PK), `name`, `slug` (unique), `description`, `status` (`draft|published|archived`), `version` (int), `source_notes`, `created_by` (FK `users.id`), timestamps.
- **`competencies`**: `id` (UUID PK), `name`, `slug` (unique), `description`, `domain` (`Technical|SoftSkill|Management|Tooling`), timestamps.
- **`career_competencies`**: `id` (UUID PK), `career_id` (FK), `competency_id` (FK), `required_level` (decimal 4,2), `priority` (`high|medium|low`), `weight` (decimal 4,2), `rule_version`, `source_notes`, timestamps. Unique: `(career_id, competency_id, rule_version)`.

### 3.3 Assessment & Multi-Evidence
- **`assessments`**: `id` (UUID PK), `career_id` (FK), `title`, `version`, `status`, timestamps.
- **`assessment_items`**: `id` (UUID PK), `assessment_id` (FK), `competency_id` (FK), `prompt`, `item_type`, `max_score` (decimal 4,2), `position` (int), timestamps.
- **`assessment_attempts`**: `id` (UUID PK), `user_id` (FK), `assessment_id` (FK), `career_id` (FK), `status`, `submitted_at`, timestamps. Index: `(user_id, career_id)`.
- **`assessment_results`**: `id` (UUID PK), `attempt_id` (FK), `competency_id` (FK), `score`, `max_score`, `explanation`, timestamps.
- **`evidence`**: `id` (UUID PK), `user_id` (FK), `title`, `type` (`project|portfolio|test|certificate|reflection|other`), `description`, `source_url` (nullable), `storage_key` (nullable), `obtained_at`, `validation_status` (`draft|pending|verified|needs_revision`, indexed), `reviewer_id` (nullable FK), `reviewer_note`, timestamps. Index: `(user_id, validation_status)`.
- **`evidence_competencies`**: `evidence_id` (FK), `competency_id` (FK), `relevance` (decimal 3,2), `note`. PK: `(evidence_id, competency_id)`.

### 3.4 Development Plan, Review & AI Audit
- **`development_plans`**: `id` (UUID PK), `user_id` (FK), `career_id` (FK), `status` (`active|paused|completed|archived`), timestamps. Indexes: `(user_id, career_id)`, `(user_id, status)`.
- **`development_activities`**: `id` (UUID PK), `plan_id` (FK), `competency_id` (FK), `title`, `description`, `expected_evidence`, `priority`, `status` (`not_started|in_progress|blocked|completed`), `target_date`, `completed_at`, `reflection`, `override_reason`, timestamps.
- **`activity_evidence`**: `activity_id` (FK), `evidence_id` (FK). PK: `(activity_id, evidence_id)`.
- **`feedback`**: `id` (UUID PK), `reviewer_id` (FK), `student_id` (FK, indexed), `evidence_id` (nullable FK), `competency_id` (nullable FK), `body`, `decision_status` (`verified|needs_revision`), `read_at` (nullable timestamp), timestamps.
- **`ai_generations`**: `id` (UUID PK), `user_id` (nullable FK), `purpose`, `input_reference` (json), `output_text`, `provider`, `model`, `status` (`generated|accepted|edited|rejected|failed`), timestamps.

### 3.5 Append-Only Reassessment & Read-Model Projections
- **`reassessments`**: `id` (UUID PK), `user_id` (FK), `career_id` (FK), `previous_id` (nullable self-FK), `rule_version`, `status`, `completed_at`, timestamps. Index: `(user_id, career_id)`.
- **`competency_snapshots`**: `id` (UUID PK), `reassessment_id` (FK), `competency_id` (FK), `required_level`, `current_level`, `gap`, `status`, `evidence_summary`, `explanation`, timestamps.
- **`student_readiness_projections`**: `id` (UUID PK), `user_id` (FK), `career_id` (FK), `readiness_score`, `weighted_current_avg`, `weighted_required_avg`, `total_competencies`, `met_count`, `verified_count`, `gap_count`, `top_gap_competency_id`, `top_gap_competency_name`, `top_gap_value`, `verified_evidence_count`, `pending_evidence_count`, `needs_revision_count`, `active_plan_completed`, `active_plan_total`, `latest_reassessment_id`, `latest_delta`, `rule_version`, `rebuilt_at`, timestamps. Unique: `(user_id, career_id)`.
- **`reassessment_diff_projections`**: `id` (UUID PK), `reassessment_id` (FK), `previous_reassessment_id` (nullable FK), `competency_id` (FK), `previous_level`, `current_level`, `delta_level`, `previous_gap`, `current_gap`, `delta_gap`, `previous_status`, `current_status`, timestamps. Unique: `(reassessment_id, competency_id)`.
- **`institution_analytics_projections`**: `id` (UUID PK), `program` (indexed), `career_id` (FK), `students_count`, `avg_readiness_score`, `verified_evidence_total`, `pending_evidence_total`, `top_bottleneck_competency`, `top_bottleneck_avg_gap`, `rebuilt_at`, timestamps. Unique: `(program, career_id)`.

*(Selain 21 tabel domain di atas, Laravel juga menyediakan tabel infrastruktur standar `cache`, `jobs`, `sessions`, dan `migrations`.)*

## 4. Atomic Transaction Boundaries (`DB::transaction`)

Operasi multi-tulis berikut dibungkus dalam transaksi basis data atomik:
1. Submit asesmen mandiri (`assessment_attempts` + `assessment_results` + `reassessment` + `snapshots` + `projections`).
2. Unggah/revisi bukti (`evidence` + `evidence_competencies` + snapshot/projection + cleanup file privat jika rollback).
3. Verifikasi bukti oleh reviewer (`evidence` update + `feedback` insert + `reassessment` + `snapshots` + `projections`).
4. Penyelesaian aktivitas pengembangan (`development_activities` update + `activity_evidence` sync).
5. Sinkronisasi matriks pemetaan kompetensi admin (`career_competencies` sync + rebuild `institution_analytics_projections`).

## 5. Migration Order & Demo Seed Data

Urutan migrasi aktif di `database/migrations/`:
1. `0001_01_01_000000_create_users_table.php` (kerangka awal Laravel + `sessions`)
2. `0001_01_01_000001_create_cache_table.php`
3. `0001_01_01_000002_create_jobs_table.php`
4. `2026_01_01_000000_create_icl_itats_tables.php` (17 tabel inti UUID)
5. `2026_08_17_000001_add_target_career_id_to_users_table.php`
6. `2026_08_18_000001_add_overhaul_columns_and_tables.php` (privasi, portofolio publik, `read_at`, `override_reason`, `support_tickets`, dan 3 tabel read-model projection)

`DatabaseSeeder` bersifat idempoten (`firstOrCreate` / `syncWithoutDetaching`) dan menanam data demo berlabel: 4 akun (2 mahasiswa, 1 reviewer, 1 admin), 3 karier terpublikasi + 1 karier draft, 11 kompetensi, 3 instrumen asesmen lengkap, bukti multi-status (`verified`, `pending`, `needs_revision`), 2 snapshot reassessment berantai, serta proyeksi analitik awal.
