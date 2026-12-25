# Contributing to ICL ITATS

Terima kasih telah berkontribusi pada pengembangan **ICL ITATS**. Dokumen ini menjaga konsistensi kode, arsitektur, kualitas UI, dan standar pengujian di seluruh repositori.

## 1. Alur Kerja Branch & Commit

1. Buat branch baru dari `main` dengan penamaan deskriptif:
   - `feat/<ringkasan-fitur>`
   - `fix/<ringkasan-bug>`
   - `docs/<ringkasan-dokumen>`
   - `refactor/<ringkasan-refactor>`
2. Jaga agar setiap commit fokus pada satu perubahan logis dan tidak menyertakan file `.env`, credential, atau artefak sementara.

## 2. Standar Backend & Basis Data

- Ikuti standar kode Laravel/PSR-12; jalankan `./vendor/bin/pint` sebelum commit.
- Tempatkan validasi input pada `FormRequest` atau validasi eksplisit di controller, otorisasi pada `app/Policies/*`, dan logika domain multi-langkah pada `app/Services/*`.
- Bungkus mutasi multi-tabel (seperti submit asesmen, verifikasi bukti, dan sinkronisasi matriks karier) dalam `DB::transaction(...)`.
- Setiap perubahan pada `ScoringService` atau `ReassessmentService` wajib menyinkronkan read-model projections (`app/Projections/*`) dan disertai pengujian PHPUnit.
- Jangan pernah memanggil API AI eksternal secara live di dalam suite PHPUnit; gunakan `Http::fake()` atau `DeterministicFallbackProvider`.

## 3. Standar Frontend, Desain & Aksesibilitas

- Ikuti token warna dan tipografi pada [DESIGN.md](./DESIGN.md) dan [Design Systems.md](./Design%20Systems.md) untuk **Light** dan **Obsidian Dark**.
- Letakkan kelas komponen kustom di dalam `@layer components` pada `resources/css/app.css` agar utility Tailwind v4 tetap dapat menimpanya.
- Gunakan komponen reusable di `resources/views/components/ui/*` (`icon`, `status-badge`, `competency-bar`, `page-header`, `empty-state`, `modal`).
- Verifikasi rasio kontras minimal `4.5:1` untuk teks normal dan `3:1` untuk batas kontrol.
- Hindari: karakter em dash (`U+2014`), emoji dekoratif di heading/tombol, raw markdown (`*...*`) di Blade, tautan navigasi mati, dan data/statistik fiktif.

## 4. Pemeriksaan Wajib Sebelum Membuka Pull Request

```bash
./vendor/bin/pint --test
npm run build
php artisan migrate:fresh --seed
php artisan icl:rebuild-projections
php artisan test --compact
```

Pastikan seluruh perintah di atas keluar dengan exit code `0`, lalu lengkapi checklist pada template Pull Request.
