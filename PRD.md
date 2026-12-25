# PRD: ICL ITATS (Career Intelligence Platform for University)

**Product:** ICL ITATS (Institutional Career Learning Platform)  
**Competition:** GEMASTIK XIX 2026, Software Development Division  
**Status:** Overhaul v2.0 Implemented & Verified (78 PHPUnit Tests Passed)  
**Stack:** PHP 8.3+, Laravel 13, PostgreSQL / SQLite, Blade, Tailwind CSS v4, Vite 8

---

## 1. Product Summary

ICL ITATS membantu mahasiswa perguruan tinggi menghubungkan target karier industri dengan kompetensi yang dibutuhkan, asesmen multi-bukti, analisis kesenjangan kemampuan (*skill gap*), rencana pengembangan personal, verifikasi dosen reviewer, dan penilaian ulang (*reassessment*) berbasis snapshot permanen.

Siklus inti produk:

```text
Target Karier -> Peta Kompetensi -> Asesmen & Bukti -> Analisis Skill Gap
-> Rencana Pengembangan -> Bukti Baru & Review Dosen -> Reassessment Snapshot
```

Lapisan AI bersifat pendukung (ringkasan, penjelasan, dan draf rekomendasi aktivitas). AI dilarang mengubah skor secara sepihak atau mengambil keputusan karier absolut.

## 2. Problem Statement

Mahasiswa memiliki pengalaman belajar, proyek mata kuliah, sertifikat, aktivitas organisasi, dan portofolio yang tersebar tanpa kerangka terstruktur untuk mengukur kesesuaiannya terhadap profesi tertentu. ICL ITATS menyatukan standar kompetensi, bukti nyata, selisih kemampuan, dan langkah tindak lanjut dalam satu alur yang dapat dijelaskan dan diaudit.

## 3. Goals

- Membantu mahasiswa memilih target karier terpublikasi secara eksplisit.
- Menampilkan peta kompetensi spesifik karier lengkap dengan bobot dan target level.
- Mengumpulkan bukti kemampuan dari berbagai sumber (tautan URL maupun berkas privat).
- Menghasilkan profil kompetensi yang dapat dijelaskan sumber skor dan versi aturannya (`Rule v1.1`).
- Menampilkan analisis skill gap terurut berdasarkan prioritas dan bobot.
- Menyusun rencana pengembangan personal (manual, otomatis dari gap, atau dibantu draf AI).
- Melakukan penilaian ulang setelah bukti baru masuk dan menampilkan perbandingan *before/after*.
- Menyediakan prototipe web siap demo yang responsif, aksesibel (WCAG AA), dan teruji otomatis.

## 4. Non-Goals

- Bukan bursa lowongan kerja atau portal rekrutmen.
- Bukan pengganti konseling karier manusia.
- Tidak menjamin penempatan kerja.
- Bukan sistem sertifikasi kompetensi nasional.
- Tidak melakukan verifikasi kriptografis otomatis untuk setiap sertifikat eksternal.
- Tidak menjadikan AI sebagai mesin penentu skor atau keputusan akhir.
- Tidak memaksakan arsitektur microservices pada tahap purwarupa.

## 5. Users and Roles

| Peran | Kebutuhan Utama | Status Implementasi |
| :--- | :--- | :--- |
| **Student (`student`)** | Pilih karier, asesmen mandiri, unggah/revisi bukti, analisis gap, rencana aksi, reassessment, ekspor progres, kontrol privasi & portofolio publik | Implemented & Tested |
| **Career Reviewer (`reviewer`)** | Tinjau antrean bukti, verifikasi atau minta revisi, beri umpan balik, pantau riwayat review & progres mahasiswa | Implemented & Tested |
| **Administrator (`admin`)** | Kelola profil karier (draft/published/archived, versi), kamus kompetensi, matriks pemetaan bobot, butir asesmen, analitik cohort, tiket bantuan | Implemented & Tested |
| **University Stakeholder** | Melihat agregasi kesiapan per program studi dan kompetensi bottleneck melalui dashboard analitik institusi | Implemented (via Admin Analytics Projection) |

## 6. Scope & Implementation Matrix

### 6.1 Must Have
1. Autentikasi, session protection, rate limiting, dan otorisasi berbasis peran + Policy: **Implemented**
2. Profil mahasiswa & pengaturan akun/sandi/privasi: **Implemented**
3. Katalog & pemilihan target karier eksplisit (`POST /careers/{slug}/select`, isolasi `draft`/`archived`): **Implemented**
4. Peta kompetensi spesifik karier dengan filter domain & bobot: **Implemented**
5. Asesmen mandiri & pengajuan/revisi bukti (URL atau berkas privat maks 10MB): **Implemented**
6. Profil kompetensi berbobot & indeks kesiapan: **Implemented**
7. Analisis skill gap *server-authoritative* dengan rincian skor (`Rule v1.1`): **Implemented**
8. Rencana pengembangan personal + auto-generate dari gap: **Implemented**
9. Pelacakan progres aktivitas dengan syarat penyelesaian (bukti tertaut atau refleksi eksplisit): **Implemented**
10. Riwayat reassessment *append-only* dengan komparasi *before/after* & grafik tren SVG: **Implemented**
11. Manajemen admin untuk karier, pemetaan kompetensi, butir asesmen, dan kamus kurikulum: **Implemented**
12. Data seeder demo berlabel (3 karier terpublikasi, 1 draft, multi-mahasiswa, multi-status): **Implemented**

### 6.2 Should Have
- Umpan balik reviewer & status validasi (`pending`, `verified`, `needs_revision`): **Implemented**
- Saran aktivitas berbantuan AI dengan `GeminiAiProvider` + `DeterministicFallbackProvider` serta kontrol `Terima / Edit / Tolak`: **Implemented**
- Ringkasan progres mahasiswa siap cetak/PDF (`/reassessments/export`): **Implemented**
- Pusat notifikasi berbasis peran dengan pelacakan status baca (`read_at`): **Implemented**
- Portofolio publik baca-saja terverifikasi (`/p/{slug}`, opt-in): **Implemented**
- Analitik kesiapan institusi berbasis read-model projection (`/admin/analytics`): **Implemented**

### 6.3 Deferred (Di Luar Scope Purwarupa)
- Integrasi langsung LMS/SIAKAD kampus eksternal dan impor portofolio otomatis via OAuth.
- Bursa rekrutmen pemberi kerja dan checkout kursus berbayar.
- Verifikasi kredensial otomatis lintas lembaga sertifikasi.
- Prediksi probabilitas kerja berbasis machine learning.

## 7. Functional Requirements Traceability

| ID | Requirement | Implementasi Utama |
| :--- | :--- | :--- |
| FR-01 | Login, logout, password hashing, rate limiting, dan otorisasi peran + Policy | `AuthController`, `EnsureUserHasRole`, `app/Policies/*`, `SettingsController` |
| FR-02 | Kelola identitas mahasiswa, prodi, semester, bio, dan preferensi privasi | `ProfileController`, `SettingsController`, `PublicPortfolioController` |
| FR-03 | Admin membuat, menyunting, mempublikasikan, mengarsipkan, dan menaikkan versi profil karier | `AdminController::careers`, `storeCareer`, `updateCareer` |
| FR-04 | Pemetaan karier ke kompetensi dengan required level, prioritas, bobot, dan catatan sumber | `AdminController::mappings`, `syncMappings`, `career_competencies` |
| FR-05 | Instrumen asesmen mandiri, validasi kelengkapan butir, dan pencatatan attempt | `AssessmentController`, `AdminController::assessments` |
| FR-06 | Metadata bukti, URL/berkas privat, relasi kompetensi, status validasi, revisi, dan catatan reviewer | `EvidenceController`, `EvidencePolicy`, `storage/app/private/evidence` |
| FR-07 | Kalkulasi skor berbobot di server dengan rule version tercatat (`v1.1`) | `ScoringService::calculateGap`, `summarizeReadiness` |
| FR-08 | Perbandingan level saat ini vs target dengan prioritas, bukti, dan penjelasan rinci | `GapAnalysisController`, `pages/gap/index.blade.php` |
| FR-09 | Rencana pengembangan dengan target tanggal, ekspektasi bukti, status, dan syarat penyelesaian | `DevelopmentPlanController`, `activity_evidence` |
| FR-10 | Snapshot reassessment *append-only* beserta komparasi before/after tanpa menimpa data lama | `ReassessmentService`, `ReassessmentDiffProjector`, `ReassessmentController` |
| FR-11 | Reviewer memvalidasi bukti secara atomik, memberi feedback, dan tidak dapat review bukti sendiri | `ReviewerController`, `EvidencePolicy::review` |
| FR-12 | Kontrol penuh pengguna atas keluaran AI (`Terima`, `Edit`, `Tolak`, dan toggle `ai_consent`) | `AiSupportService`, `GeminiAiProvider`, `DeterministicFallbackProvider` |

## 8. Non-Functional Requirements

- **Usability:** Aksi berikutnya terlihat jelas pada setiap layar inti (*Next Best Action* di dashboard).
- **Explainability:** Setiap skor memaparkan rincian `asesmen + bonus terverifikasi + bonus provisi` dan versi aturan (`Rule v1.1`).
- **Security:** Otorisasi ditegakkan di server (`middleware` + `Policies`), CSRF aktif, rate limit di login/AI/support, berkas bukti disimpan di disk privat.
- **Privacy:** Data pribadi (nama, email, bio) tidak dikirim ke provider AI; transmisi konteks anonim dikendalikan melalui `users.ai_consent`.
- **Reliability:** Penulisan snapshot dan verifikasi bukti menggunakan transaksi basis data atomik (`DB::transaction`).
- **Accessibility:** HTML semantik, navigasi keyboard + `:focus-visible`, kontras WCAG AA terverifikasi (`>= 4.5:1` pada Light dan Obsidian), indikator status teks + ikon, dukungan `prefers-reduced-motion`, dan reflow mobile `375px` tanpa overflow.

## 9. Success Metrics (Diisi Hanya Setelah Uji Pengguna Nyata)

Nilai target dan hasil hanya diisi setelah sesi uji kegunaan bersama peserta nyata; tidak ada angka fiktif yang disisipkan sebelum pengujian lapangan.

| Metrik | Definisi | Target / Hasil Uji |
| :--- | :--- | :--- |
| Core task success | Persentase mahasiswa menyelesaikan alur dari login sampai reassessment | `[TO FILL AFTER USABILITY TEST]` |
| Skill-gap comprehension | Persentase mahasiswa mampu menjelaskan gap prioritas pertamanya | `[TO FILL AFTER USABILITY TEST]` |
| Reassessment completion | Persentase mahasiswa menghasilkan snapshot kedua setelah bukti baru | `[TO FILL AFTER USABILITY TEST]` |
| Usability score (SUS) | Skor System Usability Scale dari sesi pengujian | `[TO FILL AFTER USABILITY TEST]` |
| Automated test pass rate | PHPUnit passed / total tests pada CI | `78 / 78 (100%, 313 assertions)` |

## 10. Open Operational Decisions (Pra-Finalisasi GEMASTIK)

- Validasi akhir daftar profil karier prodi bersama dosen pembimbing: `[TO VALIDATE WITH FACULTY]`.
- Pengisian daftar nama resmi anggota tim pada halaman `/about` jika diperlukan untuk proposal final.
- Penetapan domain produksi final dan aktivasi `GEMINI_API_KEY` pada environment deployment Railway.
