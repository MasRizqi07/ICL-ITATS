# Security Policy (ICL ITATS)

Keamanan data akademik, isolasi bukti portofolio mahasiswa, dan keandalan otorisasi server adalah prioritas utama pada **ICL ITATS**.

## 1. Ringkasan Kontrol Keamanan Aktif

- **Server-Side Authorization:** Pembatasan akses peran (`student`, `reviewer`, `admin`) ditegakkan melalui middleware `EnsureUserHasRole` serta Laravel Policies (`CareerPolicy`, `EvidencePolicy`, `DevelopmentActivityPolicy`, `AiGenerationPolicy`).
- **Private Evidence Storage:** Berkas unggahan mahasiswa (PDF/JPG/PNG/ZIP, maks 10MB) disimpan di disk `local` (`storage/app/private/evidence`) di luar direktori publik dan hanya dapat diunduh melalui `GET /evidence/{id}/download` oleh pemilik berkas, reviewer, atau administrator.
- **Anti Self-Review & Draft Isolation:** Reviewer dilarang meninjau bukti miliknya sendiri (`403`). Mahasiswa hanya dapat melihat dan memilih profil karier berstatus `published` melalui permintaan `POST` berproteksi CSRF.
- **Rate Limiting:** Endpoint autentikasi (`POST /login`), saran AI (`POST /development-plans/ai-suggest`), dan pengiriman tiket dukungan (`POST /support`) dilindungi middleware `throttle`.
- **AI Privacy Boundary:** Data identitas pribadi mahasiswa (nama, email, bio) tidak dikirim ke provider AI eksternal; pengguna dapat menonaktifkan transmisi konteks AI melalui `/settings/privacy`.
- **Demo Route Guard:** Rute `/login/quick/{role}` otomatis menolak akses (`403`) ketika `APP_ENV=production` dan `APP_DEBUG=false`.

## 2. Pelaporan Kerentanan

Jika Anda menemukan celah keamanan (misalnya IDOR, XSS, CSRF, bypass otorisasi, atau kebocoran berkas privat):

1. **Jangan** membuka Issue publik yang memaparkan langkah eksploitasi secara terbuka.
2. Laporkan secara privat kepada pengelola repositori (maintainer) dengan menyertakan:
   - Deskripsi kerentanan dan potensi dampaknya.
   - Rute, file, atau komponen yang terdampak.
   - Langkah reproduksi minimal agar tim dapat memverifikasi dan menambal dengan cepat.

Tim pengelola akan meninjau laporan, menyiapkan perbaikan beserta pengujian regresi negatif (`403`/`422`), dan mendokumentasikan perbaikan tersebut pada `CHANGELOG.md`.
