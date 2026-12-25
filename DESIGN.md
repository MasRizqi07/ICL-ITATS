# ICL ITATS Design Direction (Evolved Light + Obsidian)

Dokumen ini menjadi sumber kebenaran visual untuk seluruh antarmuka web ICL ITATS pada mode terang (**Evolved Light**) dan mode gelap (**Obsidian Dark**).

## 1. Identitas Visual & Dials

- **Nama Gaya:** Academic Precision Command Surface
- **Audiens:** Mahasiswa, dosen reviewer karier, dan administrator kurikulum di Institut Teknologi Adhi Tama Surabaya (ITATS).
- **Dial Ruang Aplikasi (Student / Reviewer / Admin):** `ENERGY 2 / RHYTHM 2 / MOTION 1`
- **Dial Halaman Publik (Landing / Flow / About / Help / Support):** `ENERGY 2 / RHYTHM 3 / MOTION 2`
- **Motif Identitas Khas:**
  1. **Dual-Target Competency Matrix Bar:** Bilah progres horizontal yang menampilkan capaian terverifikasi (solid), capaian provisional (berlapis), pin vertikal target minimum server, dan angka delta monospace tabular.
  2. **Append-Only Snapshot Diff Timeline:** Tabel perbandingan Before/After/Delta lintas snapshot dengan grafik tren SVG longitudinal.

## 2. Sistem Warna Semantik (Terverifikasi WCAG AA)

Palet aktif dibatasi pada 2 hue inti (**Blue** untuk aksi/navigasi, **Teal** untuk bukti terverifikasi), 2 status semantik (**Amber** untuk perhatian/gap, **Red** untuk revisi/galat), dan 1 hue terisolasi (**Violet**) khusus lapisan AI. Seluruh 19 pasangan teks dan latar berikut diukur menggunakan `antislop-human/contrast-check.py` (minimal `4.5:1` teks normal).

| Token Semantik | Light (`:root`) | Rasio Light | Obsidian (`.dark`) | Rasio Dark | Status AA |
| :--- | :--- | :---: | :--- | :---: | :---: |
| `--text-primary` pada `--bg-canvas` | `#0B1C30` / `#F8FAFC` | `16.41:1` | `#F8FAFC` / `#0B1326` | `17.68:1` | PASS |
| `--text-secondary` pada `--bg-canvas` | `#334155` / `#F8FAFC` | `> 10:1` | `#CBD5E1` / `#0B1326` | `12.46:1` | PASS |
| `--text-muted` pada `--bg-surface` | `#475569` / `#FFFFFF` | `7.58:1` | `#94A3B8` / `#0F172A` | `6.96:1` | PASS |
| `--text-muted` pada `--bg-elevated` | `#475569` / `#F1F5F9` | `> 6.5:1` | `#94A3B8` / `#1E293B` | `5.71:1` | PASS |
| `--accent-on-primary` pada `--accent-primary` | `#FFFFFF` / `#1D4ED8` | `6.70:1` | `#0B1326` / `#60A5FA` | `7.28:1` | PASS |
| Tautan `--accent-primary` pada `--bg-surface` | `#1D4ED8` / `#FFFFFF` | `6.70:1` | `#60A5FA` / `#0F172A` | `7.02:1` | PASS |
| `--accent-teal` pada `--bg-surface` | `#0F766E` / `#FFFFFF` | `5.47:1` | `#2DD4BF` / `#0F172A` | `9.59:1` | PASS |
| `--accent-amber` pada `--bg-surface` | `#B45309` / `#FFFFFF` | `5.02:1` | `#FBBF24` / `#0F172A` | `10.69:1` | PASS |
| `--accent-red` pada `--bg-surface` | `#B42318` / `#FFFFFF` | `6.57:1` | `#F87171` / `#0F172A` | `6.45:1` | PASS |
| `--accent-ai` pada permukaan AI/kartu | `#6D28D9` / `#FFFFFF` | `7.10:1` | `#C4B5FD` / `#1E293B` | `7.92:1` | PASS |

## 3. Tipografi & Skala

| Peran | Font Family | Bobot | Tujuan Fungsional |
| :--- | :--- | :--- | :--- |
| **Display & Heading** | `Plus Jakarta Sans` | 600, 700, 800 | Hierarki judul tajam dengan `clamp()` fluid dan tracking `-0.025em` |
| **Body & Antarmuka** | `DM Sans` | 400, 500, 600 | Keterbacaan tinggi untuk deskripsi kompetensi dan umpan balik Bahasa Indonesia |
| **Angka Tabular & Kode** | `JetBrains Mono` | 500, 600 | Menjajarkan skor (`4.5 / 5.0`), delta (`+0.5`), versi aturan (`v1.1`), dan slug secara vertikal |

## 4. Arsitektur CSS, Komponen & Pagar Anti-Slop

- **Tailwind v4 Cascade:** Seluruh kelas komponen (`.surface-card`, `.ai-surface`, `.btn-primary`, `.btn-secondary`, `.btn-danger`, `.form-input`, `.num-tabular`) wajib berada di dalam `@layer components` pada [resources/css/app.css](./resources/css/app.css) agar utility Tailwind (`hidden`, `px-*`, `min-h-*`) selalu menang tanpa konflik spesifisitas.
- **Blade UI Component Kit (`resources/views/components/ui/`):**
  - `icon.blade.php` (inline SVG stroke `1.8px`, tanpa font ikon eksternal dan tanpa emoji dekoratif)
  - `status-badge.blade.php` (ikon + teks, tidak pernah warna saja)
  - `competency-bar.blade.php` (Dual-Target Competency Matrix Bar)
  - `page-header.blade.php` (header arsitektural bersih)
  - `empty-state.blade.php` (penyebab + satu aksi utama berikutnya)
  - `modal.blade.php` (dialog aksesibel `role="dialog"`, `aria-modal="true"`, tutup via `Escape`, pengembalian fokus)
- **Batas Efek Visual:**
  - `backdrop-filter: blur` dibatasi maksimal 1 elemen (sticky header).
  - Nol orb gradien blur (`blur-3xl`), nol pola dot-grid (`bg-dots-pattern`), nol animasi loop (`animate-float`, `animate-ping`, `pulse-glow`).
  - Mendukung penuh `@media (prefers-reduced-motion: reduce)` dan `@media print` untuk ekspor ringkasan progres.
- **Aksesibilitas & Mobile Reflow:**
  - Viewport bebas `user-scalable=no` (mendukung zoom 200%).
  - Target sentuh minimal `44x44px` (`min-h-11` / `w-11 h-11`) dengan jarak aman antar tombol.
  - Teruji bersih tanpa horizontal overflow pada `375px` (ponsel), `768px` (tablet), dan `1440px` (desktop) di mode Light dan Obsidian Dark.
