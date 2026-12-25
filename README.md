<div align="center">
  <img src="public/images/logo.png" alt="ICL ITATS Logo" width="220" />
  <h1>ICL ITATS: Career Intelligence Platform for University</h1>
  <p>
    Platform pemetaan kompetensi karier berbasis bukti, analisis skill gap server-authoritative,
    rencana pengembangan berbantuan AI non-otoritatif, dan reassessment snapshot permanen
    untuk mahasiswa Institut Teknologi Adhi Tama Surabaya (ITATS).
  </p>

  <p>
    <a href="https://github.com/MasRizqi07/ICL-ITATS/actions/workflows/ci.yml">
      <img src="https://github.com/MasRizqi07/ICL-ITATS/actions/workflows/ci.yml/badge.svg" alt="CI Pipeline" />
    </a>
    <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat&logo=php&logoColor=white" alt="PHP 8.3+" />
    <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat&logo=laravel&logoColor=white" alt="Laravel 13" />
    <img src="https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=flat&logo=tailwindcss&logoColor=white" alt="Tailwind CSS v4" />
    <img src="https://img.shields.io/badge/Tests-78%20Passed%20(313%20Assertions)-0F766E?style=flat" alt="Tests 78 Passed" />
    <img src="https://img.shields.io/badge/GEMASTIK_XIX-2026-1D4ED8?style=flat" alt="GEMASTIK XIX 2026" />
  </p>
</div>

---

> [!NOTE]
> **Status Data Demo:** Seluruh akun pengguna, profil karier, instrumen asesmen, bukti portofolio, dan snapshot pada seeder repositori ini merupakan **data demo berlabel** untuk evaluasi purwarupa GEMASTIK XIX 2026 dan tidak merepresentasikan hasil survei lapangan.

## Ringkasan Produk

Mahasiswa perguruan tinggi umumnya memiliki proyek mata kuliah, sertifikat kursus, portofolio kode, dan aktivitas pembelajaran yang tersebar tanpa peta keterkaitan terhadap target profesi tertentu. **ICL ITATS** menghubungkan seluruh artefak tersebut dalam satu siklus evaluasi tertutup yang dapat diaudit:

```mermaid
flowchart LR
  A["1. Target Karier"] --> B["2. Peta Kompetensi"]
  B --> C["3. Asesmen & Bukti"]
  C --> D["4. Analisis Skill Gap (Rule v1.1)"]
  D --> E["5. Rencana Pengembangan"]
  E --> F["6. Verifikasi Dosen & Reassessment"]
  F -->|Append-Only Snapshot| D
```

### Prinsip Inti Sistem
- **Server-Authoritative Scoring (`Rule v1.1`):** Seluruh skor kompetensi, bonus bukti berbobot relevansi, dan urutan prioritas kesenjangan dihitung secara deterministik di server dengan versi aturan tercatat di setiap snapshot.
- **Verifikasi Otoritatif Dosen:** Sistem membedakan secara eksplisit antara bukti *Terverifikasi* (disetujui dosen reviewer), *Menunggu Review* (nilai provisional sementara), dan *Perlu Revisi* (wajib diperbaiki mahasiswa).
- **Human-in-the-Loop AI:** Lapisan AI hanya menyusun draf saran aktivitas belajar dari konteks kompetensi anonim. Mahasiswa memegang kendali penuh (`Terima`, `Edit`, `Tolak`), izin transmisi AI dapat dimatikan kapan saja, dan sistem otomatis memakai *deterministic fallback* jika kunci API tidak tersedia atau terjadi galat jaringan.
- **Append-Only History:** Setiap bukti baru atau penilaian ulang menciptakan baris snapshot baru yang terhubung ke snapshot sebelumnya (`previous_id`), sehingga grafik perkembangan *before/after* selalu dapat ditelusuri.

---

## Fitur Utama

### Ruang Mahasiswa (`student`)
- **Dashboard Keputusan & Indeks Kesiapan:** Menampilkan *Next Best Action* dinamis berdasarkan kondisi riil mahasiswa (asesmen awal, revisi bukti, gap prioritas, atau reassessment) serta gauge kesiapan berbobot.
- **Katalog Karier & Pemilihan Eksplisit:** Pencarian profil karier terpublikasi (Fullstack Web Developer, DevOps & Cloud Engineer, Data & AI Systems Engineer) dengan pemilihan eksplisit melalui `POST /careers/{slug}/select`. Karier berstatus `draft` dan `archived` terisolasi dari mahasiswa.
- **Peta Kompetensi & Dual-Target Matrix Bar:** Filter domain, indikator skor terverifikasi vs provisional, garis target minimum industri, dan tautan rincian per kompetensi.
- **Asesmen Mandiri:** Skala rubrik 1.0 sampai 5.0 dengan indikator progres langsung, pemeliharaan input validasi, dan pencegahan submit ganda.
- **Portofolio Bukti & Alur Revisi:** Unggah tautan URL (`http/https`) atau berkas privat (PDF/JPG/PNG/ZIP, maks 10MB) di `storage/app/private/evidence`, filter status, unduhan terotorisasi, serta edit/pengajuan ulang untuk bukti berstatus `needs_revision`.
- **Rencana Pengembangan & AI Advisor:** Pembuatan aktivitas otomatis dari gap terbuka, panel saran AI dengan alur `Terima / Edit / Tolak`, serta syarat penyelesaian aktivitas (wajib menautkan bukti atau menuliskan refleksi/alasan eksplisit).
- **Reassessment Diff & Ekspor Ringkasan:** Pembanding dua snapshot sembarang (*Before / After / Delta*), grafik tren longitudinal SVG, dan laporan siap cetak/PDF di `/reassessments/export`.
- **Kontrol Privasi & Portofolio Publik:** Pengaturan kata sandi, visibilitas reviewer, persetujuan AI (`ai_consent`), serta tautan portofolio baca-saja `/p/{slug}` yang hanya menampilkan bukti terverifikasi.

### Portal Reviewer / Dosen (`reviewer`)
- **Antrean & Riwayat Verifikasi:** Pemisahan tab *Menunggu Review* dan *Riwayat Verifikasi* lengkap dengan pencarian, filter keputusan, dan paginasi.
- **Penilaian Atomik & Inspektor Mahasiswa:** Tinjau artefak beserta konteks gap karier mahasiswa, simpan keputusan (`verified` / `needs_revision`) + umpan balik + snapshot baru dalam satu transaksi basis data, serta proteksi anti *self-review*.

### Portal Administrator (`admin`)
- **Manajemen Kurikulum Karier & Versi:** Tambah, sunting, publikasikan, arsipkan, dan naikkan versi profil karier.
- **Matriks Pemetaan Kompetensi & Instrumen Asesmen:** Pengaturan `required_level`, `priority`, `weight`, dan butir pertanyaan asesmen per karier.
- **Analitik Kesiapan Institusi:** Read-model agregasi kesiapan per program studi dan jalur karier beserta identifikasi kompetensi *bottleneck* utama.
- **Manajemen Tiket Bantuan:** Tindak lanjut pesan dukungan yang dikirim pengguna melalui `/support`.

---

## Arsitektur & Teknologi

| Lapisan | Teknologi & Implementasi |
| :--- | :--- |
| **Backend & Framework** | PHP `^8.3`, Laravel `^13.17`, Modular Monolith (`Controllers`, `Policies`, `Requests`, `Services`, `Projections`) |
| **Basis Data** | PostgreSQL (produksi) / SQLite (pengembangan lokal & pengujian otomatis), UUID Primary Keys |
| **Read-Model Projections** | Synchronous CQRS-lite tables (`student_readiness_projections`, `reassessment_diff_projections`, `institution_analytics_projections`) + `php artisan icl:rebuild-projections` |
| **AI Adapter** | `AiProviderInterface` (`GeminiAiProvider` via HTTP JSON terstruktur + `DeterministicFallbackProvider`), rate-limited & consent-gated |
| **Frontend & UI** | Blade Components (`resources/views/components/ui/*`), Tailwind CSS `^4.0` (`@layer components`), Vite `^8.0`, Vanilla JS |
| **Design System** | **Evolved Light + Obsidian** (`Plus Jakarta Sans`, `DM Sans`, `JetBrains Mono`), 19/19 pasangan warna terverifikasi WCAG AA (`>= 4.5:1`) |
| **Quality & CI** | PHPUnit `^12.5`, Laravel Pint `^1.27`, GitHub Actions (PHP 8.3 & 8.4 matrix) |

---

## Akun Demo Pengujian

Tersedia otomatis setelah menjalankan `php artisan migrate:fresh --seed` (rute quick-login `/login/quick/{role}` hanya aktif pada environment `local`, `testing`, `demo`, atau saat `APP_DEBUG=true`):

| Peran | Email | Kata Sandi | Cakupan Utama |
| :--- | :--- | :--- | :--- |
| **Mahasiswa 1** | `student@itats.ac.id` | `password` | Jalur Fullstack Web Developer (memiliki bukti verified, pending, needs_revision, dan 2 snapshot) |
| **Mahasiswa 2** | `student2@itats.ac.id` | `password` | Jalur Data & AI Systems Engineer (untuk simulasi cohort analitik & reviewer) |
| **Reviewer / Dosen** | `reviewer@itats.ac.id` | `password` | Antrean verifikasi bukti, riwayat keputusan, dan inspektor progres mahasiswa |
| **Administrator** | `admin@itats.ac.id` | `password` | CRUD karier, pemetaan bobot kompetensi, butir asesmen, analitik institusi, tiket bantuan |

---

## Instalasi & Menjalankan Secara Lokal

### Prasyarat
- PHP `8.3+` dengan ekstensi `mbstring`, `dom`, `fileinfo`, `pdo_sqlite` / `pdo_pgsql`
- Composer `2.x`
- Node.js `20+` / `22+` dan npm `10+`

### Langkah Cepat

```bash
# 1. Clone repositori
git clone https://github.com/MasRizqi07/ICL-ITATS.git
cd ICL-ITATS

# 2. Instal dependensi backend dan frontend
composer install
npm ci

# 3. Siapkan konfigurasi environment
cp .env.example .env
php artisan key:generate

# 4. Migrasi basis data, muat data demo, dan bangun read-model proyeksi
php artisan migrate:fresh --seed
php artisan icl:rebuild-projections

# 5. Kompilasi aset produksi Vite
npm run build

# 6. Jalankan server pengembangan lokal
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser.

### Konfigurasi Opsional Gemini AI
Secara default tanpa `GEMINI_API_KEY`, sistem berjalan penuh menggunakan `DeterministicFallbackProvider`. Untuk mengaktifkan penyusunan draf lewat Gemini API, atur variabel berikut di `.env` (jangan pernah commit `.env`):

```env
GEMINI_API_KEY=your_api_key_here
GEMINI_MODEL=gemini-2.5-flash
```

---

## Pengujian & Verifikasi Kualitas

```bash
# Format & cek gaya kode (Laravel Pint / PSR-12)
./vendor/bin/pint --test

# Bangun aset frontend produksi
npm run build

# Jalankan seluruh suite pengujian PHPUnit
php artisan test --compact
```

Hasil verifikasi terakhir pada branch utama:
- **PHPUnit:** `78 passed, 0 failed` (`313 assertions`) mencakup unit test Scoring Engine v1.1, integrasi alur penuh mahasiswa sampai reviewer, `Http::fake()` untuk `GeminiAiProvider` + fallback 503 + `ai_consent`, proteksi IDOR lintas pengguna (403), validasi berkas privat, completion gate aktivitas, read-model projections, dan CRUD admin.
- **Laravel Pint:** `passed`.
- **Vite Build:** `passed` (`app.css` ~82 kB / 14.4 kB gzip; `app.js` ~5.4 kB / 1.6 kB gzip).

---

## Peta Dokumentasi Proyek

| Dokumen | Fokus & Isi |
| :--- | :--- |
| [PRD.md](./PRD.md) | Spesifikasi kebutuhan produk, ruang lingkup, persyaratan fungsional (FR-01 sampai FR-12), dan matriks status implementasi |
| [Architecture.md](./Architecture.md) | Arsitektur Modular Monolith, batas modul, read-model projections, staged AI pipeline, keamanan, dan ADR |
| [Database Architecture.md](./Database%20Architecture.md) | Diagram ERD, spesifikasi 21 tabel inti & proyeksi, indeks, dan batas transaksi atomik |
| [DESIGN.md](./DESIGN.md) | Spesifikasi visual kanonis Evolved Light + Obsidian, rasio kontras WCAG AA, dan pagar Anti-Slop |
| [Design Systems.md](./Design%20Systems.md) | Panduan komponen UI, status semantik, gaya bahasa antarmuka Indonesia, dan checklist QA desain |
| [Implementation Plan.md](./Implementation%20Plan.md) | Roadmap fase pembangunan, definisi selesai (DoD), dan ledger status fitur terkini |
| [walkthrough.md](./walkthrough.md) | Catatan teknis lengkap overhaul dan bukti perubahan |
| [docs/DEPLOYMENT.md](./docs/DEPLOYMENT.md) | Panduan deployment produksi Railway/Nixpacks, migrasi, backup/restore, dan rollback |
| [docs/LICENSES.md](./docs/LICENSES.md) | Inventaris dependensi pihak ketiga dan lisensinya |
| [CONTRIBUTING.md](./CONTRIBUTING.md) | Standar kontribusi, konvensi kode, dan checklist Pull Request |
| [SECURITY.md](./SECURITY.md) | Arsitektur keamanan dan prosedur pelaporan kerentanan |
| [CHANGELOG.md](./CHANGELOG.md) | Riwayat rilis proyek |

---

Hak Cipta 2026 Tim Pengembang ICL ITATS. Disusun untuk GEMASTIK XIX 2026 Kategori Pengembangan Perangkat Lunak (Institut Teknologi Adhi Tama Surabaya). Lisensi kode sumber mengikuti ketentuan proyek pada [docs/LICENSES.md](./docs/LICENSES.md).
