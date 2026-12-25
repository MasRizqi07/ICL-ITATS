# ICL ITATS Design System

## 1. Tujuan

Dokumen ini menetapkan panduan sistem desain, pola komponen, tata bahasa antarmuka, dan checklist QA desain untuk **ICL ITATS**. Antarmuka dirancang agar jelas, tenang, objektif, dan memudahkan mahasiswa, dosen reviewer, serta admin mengambil keputusan utama di setiap layar.

Untuk nilai token warna terukur dan hasil rasio kontras WCAG AA, rujuk dokumen spesifikasi kanonis [DESIGN.md](./DESIGN.md).

## 2. Kepribadian Produk

- **Jelas:** Menjelaskan istilah kompetensi dalam Bahasa Indonesia yang lugas.
- **Berbasis Bukti:** Selalu menyertakan sumber skor, jumlah bukti, dan versi aturan (`Rule v1.1`) di sebelah angka.
- **Mendorong Kemajuan:** Memakai label *Perlu ditingkatkan* dan *Belum dinilai*, bukan label menghakimi seperti *Lemah* atau *Gagal*.
- **Terarah:** Setiap layar dibangun di sekitar satu keputusan utama dan satu aksi berikutnya yang jelas.
- **Bertanggung Jawab atas AI:** Setiap keluaran AI diberi label *Dibantu AI*, menampilkan nama provider/model secara jujur, dan menyediakan kontrol `Terima`, `Edit`, serta `Tolak`.

## 3. Fondasi Visual (Evolved Light + Obsidian)

### 3.1 Dual Theme & Token Semantik
Aplikasi menyediakan tombol pengganti tema terang (**Light**) dan gelap (**Obsidian**) yang tersimpan di `localStorage` tanpa FOUC:
- **Light Canvas & Surface:** `#F8FAFC` / `#FFFFFF` / `#F1F5F9` dengan teks utama `#0B1C30` dan border `#D9E0E8`.
- **Obsidian Canvas & Surface:** `#0B1326` / `#0F172A` / `#1E293B` dengan teks utama `#F8FAFC` dan border `rgba(148, 163, 184, 0.2)`.
- **Aksen Fungsional:** Blue (`#1D4ED8` / `#60A5FA`), Teal (`#0F766E` / `#2DD4BF`), Amber (`#B45309` / `#FBBF24`), Red (`#B42318` / `#F87171`), dan Violet khusus AI (`#6D28D9` / `#C4B5FD`).

Status **tidak boleh** disampaikan hanya dengan warna; setiap badge wajib menyertakan ikon SVG dan teks status.

### 3.2 Tipografi & Radius
- **Heading:** `Plus Jakarta Sans` (`clamp()` fluid pada judul hero dan halaman).
- **Body:** `DM Sans` (`14px` sampai `16px`, `line-height: 1.6`).
- **Angka & Kode:** `JetBrains Mono` dengan kelas `.num-tabular` (`font-variant-numeric: tabular-nums`).
- **Skala Radius:** Kartu/panel `12px` (`rounded-xl`), tombol dan input `8px` (`rounded-lg`), badge status `6px` (`rounded-md`), lintasan progress bar `9999px`.

## 4. Struktur Shell & Navigasi

```text
+-------------------------------------------------------------------+
| Sticky Header: Menu(mobile) | Brand | Target Career | Theme | Bell|
+--------------------+----------------------------------------------+
| Collapsible        | Page Header (konteks, H1, aksi utama)        |
| Role-Scoped Rail   |----------------------------------------------|
| (Student /         | Konten Utama (terstruktur sesuai keputusan)  |
|  Reviewer / Admin) |                                              |
+--------------------+----------------------------------------------+
```

- Navigasi desktop dan mobile drawer **dipisah ketat per peran** sehingga tidak pernah menampilkan tautan yang mengembalikan `403 Forbidden`.
- Di ponsel (`< 768px`), baik layout aplikasi maupun layout publik menyediakan tombol `Menu` berlabel yang membuka drawer aksesibel dengan dukungan tombol `Escape`.

## 5. Inventaris Komponen Reusable (`resources/views/components/ui/`)

| Komponen | Kegunaan & Kontrak |
| :--- | :--- |
| `<x-ui.icon />` | Peta ikon inline SVG (`24x24`, stroke `1.8px`, `aria-hidden="true"`). Menggantikan emoji dan font ikon eksternal. |
| `<x-ui.status-badge />` | Status standar: `Terverifikasi`, `Memenuhi`, `Perlu ditingkatkan`, `Belum dinilai`, `Menunggu review`, `Perlu revisi`, `Berjalan`, `Selesai`, `Terhambat`, `Draft`, `Published`, `Diarsipkan`, `Dibantu AI`. |
| `<x-ui.competency-bar />` | Menampilkan skor terverifikasi (solid), skor provisional (lapisan terang), garis pin target minimum, dan chip selisih tabular. |
| `<x-ui.page-header />` | Header konsisten berisi baris konteks singkat, satu `<h1>`, subjudul, dan slot tombol aksi. |
| `<x-ui.empty-state />` | Menyatakan penyebab kosongnya data secara spesifik serta satu tombol aksi untuk mengisinya. |
| `<x-ui.modal />` | Dialog aksesibel dengan `role="dialog"`, `aria-modal="true"`, tutup via `Escape`/backdrop, dan pengembalian fokus ke pemicu. |

## 6. Standar Bahasa Antarmuka & Copywriting

Gunakan Bahasa Indonesia yang lugas, alami, dan konsisten:
- Istilah domain utama: `Target karier`, `Peta kompetensi`, `Bukti kemampuan (evidence)`, `Analisis skill gap`, `Rencana pengembangan`, `Penilaian ulang (reassessment)`.
- **Larangan copy:** Nol karakter em dash (`U+2014`), nol tanda asterisk markdown mentah (`*...*`), nol emoji dekoratif pada judul/tombol, nol buzzword pemasaran tanpa bukti, dan nol nama/statistik fiktif.

## 7. Checklist QA Desain

- [ ] Konteks target karier aktif terlihat di header atau deskripsi layar mahasiswa.
- [ ] Setiap skor menampilkan rincian sumber skor (`asesmen + terverifikasi + provisi`) dan versi aturan (`Rule v1.1`).
- [ ] Perbedaan status bukti (`Menunggu review` / `Perlu revisi` / `Terverifikasi`) dan status kompetensi mudah dibedakan.
- [ ] Panel AI menampilkan label `Dibantu AI`, nama provider/model aktual, dan aksi `Terima`, `Edit`, `Tolak`.
- [ ] Seluruh kontrol interaktif memiliki `cursor: pointer`, `:focus-visible`, dan ukuran tap `>= 44x44px` pada mobile.
- [ ] Layar bebas horizontal overflow pada `375px`, `768px`, dan `1440px` di mode Light maupun Obsidian Dark.
