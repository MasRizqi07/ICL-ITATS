# Changelog

Seluruh perubahan penting pada **ICL ITATS** dicatat pada dokumen ini mengikuti format Keep a Changelog.

## [2.0.0] - 2026-12-25

### Added
- **Weighted Scoring Engine `v1.1`:** Menambahkan perhitungan indeks kesiapan berbobot, bonus bukti berskala relevansi dengan batas maksimum (`+2.0` terverifikasi, `+1.0` provisional), urutan prioritas deterministik, dan rincian skor transparan.
- **CQRS-Lite Read-Model Projections:** Menambahkan tabel `student_readiness_projections`, `reassessment_diff_projections`, dan `institution_analytics_projections`, projector sinkron di `app/Projections/`, serta perintah `php artisan icl:rebuild-projections`.
- **Staged AI Supporting Pipeline:** Menambahkan `AiProviderInterface`, `GeminiAiProvider` (structured JSON dengan timeout/retry), `DeterministicFallbackProvider`, kontrol `ai_consent`, dan alur review `Terima / Edit / Tolak` yang membuat `DevelopmentActivity` nyata.
- **Authorization Policies:** Menambahkan `CareerPolicy`, `EvidencePolicy`, `DevelopmentActivityPolicy`, dan `AiGenerationPolicy`.
- **Student Workflow Expansions:** Katalog karier multi-track dengan pemilihan eksplisit `POST /careers/{slug}/select`, edit & ajukan ulang bukti `needs_revision`, completion gate aktivitas (`activity_evidence` atau refleksi eksplisit), auto-generate aktivitas dari gap, komparator Reassessment Before/After + grafik tren SVG, laporan siap cetak `/reassessments/export`, pengaturan sandi & privasi persisten, serta portofolio publik baca-saja `/p/{slug}`.
- **Reviewer & Admin Expansions:** Tab Riwayat Verifikasi + Inspektor Progres Mahasiswa untuk reviewer; edit/versi karier, Matriks Pemetaan Kompetensi, Builder Butir Asesmen, Analitik Kesiapan Institusi, dan Manajemen Tiket Bantuan (`support_tickets`) untuk admin.
- **Evolved Light + Obsidian Design System:** Menambahkan [DESIGN.md](./DESIGN.md), Blade UI Component Kit (`resources/views/components/ui/*`), Tailwind v4 `@layer components`, dan 19 pasangan token terverifikasi WCAG AA.
- **Project Tooling & Docs:** Menambahkan project-local skills (`icl-scoring-verifier`, `icl-ui-gate`), `docs/DEPLOYMENT.md`, `docs/LICENSES.md`, `CONTRIBUTING.md`, `SECURITY.md`, dan memperluas test suite dari 58 menjadi **78 PHPUnit tests (313 assertions)**.

### Fixed
- Memperbaiki tombol toggle Dark Mode yang tidak berfungsi akibat duplikasi event listener di `app.js` dan Blade inline script.
- Menghapus `maximum-scale=1.0, user-scalable=no` pada viewport untuk kepatuhan WCAG 1.4.4.
- Memperbaiki endpoint saran AI yang sebelumnya mengembalikan JSON mentah saat disubmit via form HTML.
- Memperbaiki isolasi karier `draft`/`archived` dan menghilangkan mutasi state pada `GET /careers/{slug}`.
- Memperbaiki urutan resolusi karier di `ReviewerController` dan membungkus alur review dalam `DB::transaction`.
- Memperbaiki kegagalan `php artisan test` pada clean checkout dengan `$this->withoutVite()` di `tests/TestCase.php` dan urutan `npm run build` pada CI workflow.
- Menghapus data tim fiktif di `/about`, teks AI hardcoded di dashboard, fake-success alert di `/support`, raw `*markdown*`, emoji dekoratif pada H1, em dash, dan overflow header mobile `375px`.

## [1.0.0] - 2026-08-17

### Added
- Rilis MVP awal ICL ITATS (autentikasi multi-role, peta kompetensi dasar, asesmen mandiri, unggah & unduh bukti privat, kalkulasi skill gap `v1.0`, rencana pengembangan dasar, reassessment snapshot, dan konfigurasi Railway).
