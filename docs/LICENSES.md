# Third-Party Libraries & License Inventory

Daftar berikut merangkum seluruh dependensi langsung yang dideklarasikan pada [composer.json](../composer.json) dan [package.json](../package.json) beserta lisensinya untuk kepatuhan dokumentasi GEMASTIK XIX 2026.

## 1. Backend Dependencies (PHP / Composer)

### Runtime (`require`)

| Paket | Constraint | Lisensi | Peran |
| :--- | :--- | :--- | :--- |
| `php` | `^8.3` | PHP License 3.01 | Runtime bahasa PHP |
| `laravel/framework` | `^13.17` | MIT | Framework web full-stack (routing, ORM, auth, policies, HTTP client, Blade) |
| `laravel/tinker` | `^3.0` | MIT | REPL interaktif Artisan |

### Development & Testing (`require-dev`)

| Paket | Constraint | Lisensi | Peran |
| :--- | :--- | :--- | :--- |
| `fakerphp/faker` | `^1.23` | MIT | Generator data pengujian sintetis |
| `laravel/pail` | `^1.2.5` | MIT | Pemantauan log lokal |
| `laravel/pao` | `^1.0.6` | MIT | Utilitas tooling Laravel |
| `laravel/pint` | `^1.27` | MIT | Formatter & linter gaya kode PSR-12 / Laravel |
| `mockery/mockery` | `^1.6` | BSD-3-Clause | Library mocking untuk pengujian unit |
| `nunomaduro/collision` | `^8.6` | MIT | Pelaporan galat CLI/PHPUnit |
| `phpunit/phpunit` | `^12.5.12` | BSD-3-Clause | Framework pengujian unit dan fitur |

## 2. Frontend Dependencies (Node.js / npm)

### Build & Styling (`devDependencies` / `optionalDependencies`)

| Paket | Constraint | Lisensi | Peran |
| :--- | :--- | :--- | :--- |
| `tailwindcss` | `^4.0.0` | MIT | Framework CSS utility-first dengan `@layer components` dan semantic tokens |
| `@tailwindcss/vite` | `^4.0.0` | MIT | Plugin integrasi Tailwind CSS v4 untuk Vite |
| `vite` | `^8.0.0` | MIT | Frontend asset bundler & dev server |
| `laravel-vite-plugin` | `^3.1` | MIT | Integrasi manifest Vite dengan Blade `@vite()` |
| `concurrently` | `^10.0.3` | MIT | Menjalankan proses dev lokal secara paralel |
| `@laravel/multiplex` | `^0.4.1` | MIT | Utilitas dev opsional Laravel |

## 3. Tipografi & Aset Grafis

| Sumber | Lisensi | Penggunaan |
| :--- | :--- | :--- |
| **Plus Jakarta Sans** (Google Fonts) | SIL Open Font License 1.1 (OFL) | Font judul display dan heading |
| **DM Sans** (Google Fonts) | SIL Open Font License 1.1 (OFL) | Font teks isi dan label UI |
| **JetBrains Mono** (Google Fonts) | SIL Open Font License 1.1 (OFL) | Font angka tabular, skor, delta, dan kode slug |
| **Inline SVG Icons** (`components/ui/icon.blade.php`) | Karya proyek (MIT-compatible) | Ikon antarmuka 24x24 stroke `1.8px` tanpa ketergantungan font ikon eksternal |

Seluruh pustaka pihak ketiga yang digunakan berada di bawah lisensi sumber terbuka permisif (MIT, BSD-3-Clause, OFL 1.1, PHP License) yang aman untuk pengembangan akademik, kompetisi, maupun distribusi perangkat lunak.
