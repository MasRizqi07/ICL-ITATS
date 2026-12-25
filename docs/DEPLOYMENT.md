# Deployment & Operations Runbook (ICL ITATS)

Panduan operasional untuk men-deploy, memverifikasi, mencadangkan, dan melakukan rollback aplikasi **ICL ITATS** pada Railway (Nixpacks) maupun server VPS Linux.

## 1. Konfigurasi Build & Deploy Bawaan

Repositori ini sudah menyertakan konfigurasi siap pakai:
- [nixpacks.toml](../nixpacks.toml): Menetapkan `NIXPACKS_PHP_ROOT_DIR = "public"` dan menjalankan `npm run build` saat fase build.
- [railway.json](../railway.json): Menjalankan `preDeployCommand`:
  ```bash
  php artisan migrate --force && php artisan config:cache && php artisan route:cache && php artisan view:cache
  ```

## 2. Variabel Environment Produksi Wajib

Atur variabel berikut pada Railway Variables (jangan pernah commit `.env` ke git):

| Variabel | Nilai yang Disarankan | Catatan |
| :--- | :--- | :--- |
| `APP_NAME` | `"ICL ITATS"` | Nama aplikasi |
| `APP_ENV` | `production` (atau `demo` jika ingin mengaktifkan quick-login evaluasi juri) | Pada `production` + `APP_DEBUG=false`, rute `/login/quick/{role}` otomatis ditolak (`403`) |
| `APP_DEBUG` | `false` | Wajib `false` di produksi |
| `APP_KEY` | Output `php artisan key:generate --show` | Kunci enkripsi aplikasi |
| `APP_URL` | `https://<domain-aplikasi-anda>` | Wajib HTTPS |
| `DB_CONNECTION` | `pgsql` (atau `mysql`) | Disarankan PostgreSQL |
| `DB_URL` | `${{Postgres.DATABASE_URL}}` | Referensi variabel layanan DB Railway |
| `SESSION_DRIVER` | `database` | Menggunakan tabel `sessions` |
| `CACHE_STORE` | `database` | Menggunakan tabel `cache` |
| `FILESYSTEM_DISK` | `local` | Penyimpanan berkas bukti privat di `storage/app/private/evidence` |
| `GEMINI_API_KEY` | *(opsional)* | Jika kosong, AI Advisor otomatis berjalan pada `DeterministicFallbackProvider` |
| `GEMINI_MODEL` | `gemini-2.5-flash` | Model Gemini opsional |

## 3. Langkah Deploy Pertama Kali (Railway)

1. Hubungkan repositori GitHub `ICL-ITATS` ke proyek Railway baru.
2. Tambahkan layanan database **PostgreSQL** ke proyek yang sama.
3. Isi variabel environment sesuai tabel di atas.
4. Trigger deploy; Nixpacks akan memasang dependensi PHP & Node serta membangun aset Vite (`npm run build`), lalu `preDeployCommand` menjalankan migrasi dan cache Laravel.
5. *(Opsional untuk lingkungan Demo Evaluasi)* Muat data demo idempoten dan bangun read-model proyeksi satu kali:
   ```bash
   php artisan db:seed --force
   php artisan icl:rebuild-projections
   ```
6. Verifikasi endpoint kesehatan bawaan Laravel (`GET /up` mengembalikan HTTP `200`) serta buka URL HTTPS utama di jendela incognito.

## 4. Penyimpanan Berkas Privat (Evidence Storage)

- Seluruh unggahan bukti mahasiswa disimpan di disk `local` (`storage/app/private/evidence`) dan **tidak** dipublikasikan langsung melalui `public/storage`.
- Untuk deployment Railway jangka panjang, pasang **Persistent Volume** pada `/app/storage/app/private` agar berkas unggahan tidak hilang antar restart container.
- Pastikan direktori `storage/` dan `bootstrap/cache/` dapat ditulisi oleh proses PHP-FPM/Nginx.

## 5. Backup, Restore & Rebuild Proyeksi

### Backup PostgreSQL
```bash
pg_dump "$DATABASE_URL" --format=custom --file="icl_itats_$(date +%Y%m%d_%H%M).dump"
```

### Restore PostgreSQL
```bash
pg_restore --clean --if-exists --dbname="$DATABASE_URL" icl_itats_YYYYMMDD_HHMM.dump
php artisan icl:rebuild-projections
```

## 6. Prosedur Rollback

1. Jika rilis baru menyebabkan galat runtime, gunakan fitur **Rollback Deployment** di dashboard Railway ke deployment hijau sebelumnya.
2. Jika migrasi skema perlu dibatalkan satu langkah:
   ```bash
   php artisan migrate:rollback --step=1 --force
   php artisan config:clear && php artisan route:clear && php artisan view:clear
   ```
3. Selalu lakukan backup database sebelum menjalankan rollback migrasi destruktif.

## 7. Checklist Verifikasi Pasca-Deploy

- [ ] `GET /up` mengembalikan status `200 OK`.
- [ ] Halaman `/`, `/flow`, `/about`, `/help`, `/support`, dan `/login` tampil dengan HTTPS dan aset Vite termuat tanpa 404.
- [ ] Uji login akun `student@itats.ac.id`, `reviewer@itats.ac.id`, dan `admin@itats.ac.id` (bila demo seed dimuat).
- [ ] Uji unggah dan unduh bukti privat (`GET /evidence/{id}/download`) dan pastikan akses lintas akun mengembalikan `403`.
- [ ] Pastikan `APP_DEBUG=false` dan log error tidak menampilkan stack trace ke pengguna.
