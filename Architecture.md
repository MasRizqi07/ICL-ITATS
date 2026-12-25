# ICL ITATS System Architecture

## 1. Architecture Context

ICL ITATS dibangun sebagai **Modular Monolith** menggunakan PHP 8.3+ dan Laravel 13 untuk populasi awal di bawah 1.000 pengguna kampus serta kebutuhan demonstrasi yang andal. Arsitektur ini menyeimbangkan disiplin batas domain, keandalan transaksi relasional, dan kemudahan deployment pada satu layanan web + satu basis data PostgreSQL.

## 2. High-Level System Context

```mermaid
flowchart TB
  subgraph Clients["Browser Clients (Desktop 1440px & Mobile 375px)"]
    Student["Mahasiswa"]
    Reviewer["Dosen Reviewer"]
    Admin["Administrator"]
    Public["Pengunjung / Portofolio Publik"]
  end

  subgraph App["ICL ITATS Laravel 13 Modular Monolith"]
    HTTP["Routes, Middleware (Auth, Role, Throttle), FormRequests"]
    Policies["Authorization Policies (Career, Evidence, Activity, AI)"]
    Services["Domain Services (CareerContext, Scoring v1.1, Reassessment, AiSupport)"]
    Projections["CQRS-Lite Projectors (Readiness, Snapshot Diff, Institution Analytics)"]
    Views["Blade SSR + UI Component Kit + Tailwind CSS v4 (Light & Obsidian)"]
  end

  subgraph Infra["Persistence & Optional External Adapters"]
    DB[("PostgreSQL / SQLite")]
    PrivateStorage["Private Local Disk (storage/app/private/evidence)"]
    Gemini["Optional Gemini API via AiProviderInterface"]
  end

  Clients --> HTTP --> Policies --> Services
  Services --> DB
  Services --> PrivateStorage
  Services --> Gemini
  Services --> Projections --> DB
  HTTP --> Views --> Clients
```

## 3. Repository & Module Structure

```text
app/
  Console/Commands/
    RebuildProjectionsCommand.php       # php artisan icl:rebuild-projections
  Http/
    Controllers/                        # Thin HTTP coordinators per bounded workflow
    Middleware/EnsureUserHasRole.php    # Strict server-side role guard
    Requests/                           # Input validation & authorization FormRequests
  Models/                               # Eloquent UUID models (Core + Projections)
  Policies/                             # Career, Evidence, DevelopmentActivity, AiGeneration
  Projections/                          # Synchronous read-model projectors
    StudentReadinessProjector.php
    ReassessmentDiffProjector.php
    InstitutionAnalyticsProjector.php
  Services/
    CareerContextService.php            # Single authoritative career context resolver
    ScoringService.php                  # Weighted Rule v1.1 deterministic engine
    ReassessmentService.php             # Atomic append-only snapshot coordinator
    AiSupportService.php                # 5-stage AI pipeline + accept/edit/reject
    Ai/
      AiProviderInterface.php
      GeminiAiProvider.php
      DeterministicFallbackProvider.php
  Traits/ResolvesCareer.php             # Thin delegate to CareerContextService
resources/
  css/app.css                           # Evolved Light + Obsidian tokens & @layer components
  js/app.js                             # Single UX controller (theme, drawers, modals, FAQ)
  views/components/ui/                  # Reusable Blade UI kit (icon, badge, bar, modal, etc.)
```

## 4. Core Runtime Sequence (Evidence Review -> Snapshot -> Projection)

```mermaid
sequenceDiagram
  participant S as Student
  participant R as Reviewer
  participant A as Laravel App
  participant Sc as ScoringService v1.1
  participant P as Read-Model Projectors
  participant D as PostgreSQL

  S->>A: POST /evidence (URL / private file)
  A->>D: Save evidence (pending) + pivot competencies
  A->>Sc: Calculate gap (provisional +0.5 * relevance, cap +1.0)
  A->>P: Create snapshot & update readiness projection
  R->>A: POST /reviewer/evidence/{id} (verified + note)
  A->>D: Begin DB::transaction
  A->>D: Update evidence (verified) & insert feedback
  A->>Sc: Recalculate gap (verified +1.0 * relevance, cap +2.0)
  A->>D: Insert append-only reassessment + competency_snapshots
  A->>P: Update diff, student readiness & institution projections
  A->>D: Commit transaction
  A-->>R: Redirect with confirmation
```

## 5. Scoring Engine & Read-Model Projections

### 5.1 Deterministic Weighted Scoring (`ScoringService::RULE_VERSION = 'v1.1'`)
- **Verified Bonus:** `+1.0 * relevance` per bukti `verified`, maksimal `+2.0` per kompetensi.
- **Provisional Bonus:** `+0.5 * relevance` per bukti `pending`, maksimal `+1.0` per kompetensi.
- **Level Akhir:** `current_level = min(5.0, assessment_score + verified_bonus + provisional_bonus)`.
- **Indeks Kesiapan Berbobot:** `sum(min(1.0, current / required) * weight) / sum(weight) * 100`.
- **Urutan Prioritas:** Gap terbuka diutamakan, lalu tingkat prioritas (`high > medium > low`), lalu `gap * weight` terbesar.

### 5.2 Pragmatic CQRS-Lite Read Models
Tanpa kompleksitas Event Sourcing penuh, sistem memelihara 3 tabel proyeksi sinkron yang diperbarui secara transaksional setiap kali ada mutasi domain:
1. `student_readiness_projections`: Mempercepat render Dashboard Mahasiswa (*Next Best Action*, indeks kesiapan, ringkasan bukti, delta terbaru).
2. `reassessment_diff_projections`: Menyimpan delta level dan gap antar snapshot (`previous_reassessment_id -> reassessment_id`) untuk tabel Before/After dan grafik SVG.
3. `institution_analytics_projections`: Mengagregasi kesiapan rata-rata dan kompetensi *bottleneck* per program studi dan karier untuk `/admin/analytics`.

Seluruh read-model dapat dibangun ulang kapan saja secara idempoten dengan `php artisan icl:rebuild-projections`.

## 6. Staged AI Supporting Pipeline (`AiSupportService`)

```text
1. Acquire (minimized anonymous context; check user.ai_consent)
2. Prepare (versioned structured JSON prompt template)
3. Process (GeminiAiProvider with 15s timeout & 15m cache, or DeterministicFallbackProvider)
4. Parse   (strict JSON validation; auto-fallback on HTTP/parse error)
5. Render  (persist in ai_generations with human review: Accept / Edit / Reject)
```

- Pengujian otomatis (`app()->runningUnitTests()`) secara default mengikat `DeterministicFallbackProvider` dan menguji `GeminiAiProvider` melalui `Http::fake()`, sehingga suite test tidak pernah bergantung pada jaringan eksternal.
- Data identitas pribadi (nama, email, bio) tidak pernah dimasukkan ke payload prompt.

## 7. Security Architecture

- **Authentication & Sessions:** Password di-hash via Bcrypt (`BCRYPT_ROUNDS=12`), regenerasi sesi saat login/ganti sandi, invalidasi sesi saat logout.
- **Authorization & IDOR Protection:** Middleware `role:student|reviewer|admin` + 4 Laravel Policies (`CareerPolicy`, `EvidencePolicy`, `DevelopmentActivityPolicy`, `AiGenerationPolicy`) memverifikasi kepemilikan sumber daya pada setiap mutasi, unduhan berkas privat, review bukti, dan review saran AI.
- **Rate Limiting:** Login (`10/min`), tiket dukungan (`10/min`), dan saran AI (`30/min`).
- **File & URL Safety:** Validasi MIME (`pdf,jpg,jpeg,png,zip`), ukuran maksimal `10MB`, penyimpanan di disk privat `local`, pembersihan file otomatis jika transaksi DB gagal, dan validasi URL ketat `url:http,https`.
- **Demo Environment Guard:** Rute `/login/quick/{role}` menolak akses (`403`) di environment `production` ketika `APP_DEBUG=false`.

## 8. Architecture Decision Records (ADR)

| ADR | Keputusan | Alasan & Batas |
| :--- | :--- | :--- |
| **ADR-001** | Modular Monolith (Laravel 13) | Tim kecil dan alur produk terpadu; menekan kompleksitas orkestrasi dan deployment. |
| **ADR-002** | PostgreSQL System of Record (SQLite untuk test) | Kebutuhan kuat pada relasi FK, transaksi ACID, dan riwayat snapshot yang dapat diaudit. |
| **ADR-003** | Server-Authoritative Versioned Scoring (`v1.1`) | Menjamin konsistensi deterministik dan transparansi sumber skor. |
| **ADR-004** | AI sebagai Adapter Non-Otoritatif | Melindungi alur inti dari kegagalan/halusinasi LLM melalui fallback deterministik dan kontrol `Terima/Edit/Tolak`. |
| **ADR-005** | Synchronous Read-Model Projections | Memberikan performa baca dashboard dan analitik cohort instan tanpa infrastruktur broker pesan tambahan. |
| **ADR-006** | Explicit State Mutations (`POST` untuk pilih karier) | Mencegah mutasi tak sengaja melalui `GET /careers/{slug}` dan mencegah akses karier `draft`/`archived`. |
