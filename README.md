<div align="center">

# Olimfy

### Platform manajemen dan pendaftaran kompetisi berbasis Laravel 13 & PostgreSQL.

**Dirancang untuk peserta, penyelenggara (EO), dan admin dalam satu alur pendaftaran, verifikasi, pembayaran, hingga pengumpulan karya.**

[![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com/)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-16-4169E1?style=flat-square&logo=postgresql&logoColor=white)](https://www.postgresql.org/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)](https://tailwindcss.com/)

**[Fitur Utama](#fitur-utama) · [Tutorial & Cara Penggunaan](#tutorial--cara-penggunaan) · [Konfigurasi Environment](#konfigurasi-environment) · [Arsitektur & Stack](#arsitektur--stack) · [FAQ](#faq)**

<code>composer run setup && php artisan serve</code>

</div>

---

## Fitur Utama

| Peran | Kemampuan Utama |
| :--- | :--- |
| **Peserta** | Jelajah katalog lomba, bookmark, pendaftaran individu/tim, unggah dokumen persyaratan, pembayaran, dan pengumpulan karya (*submission*). |
| **Penyelenggara (EO)** | Kelola profil penyelenggara, buat & publikasikan kompetisi, verifikasi pendaftaran peserta, dan pantau status pembayaran. |
| **Admin** | Manajemen peran (*role*), kategori lomba, jenjang pendidikan, serta audit verifikasi dan pembatalan pendaftaran. |

---

## Tutorial & Cara Penggunaan

### 1. Instalasi Lokal (Tanpa Docker)

Pastikan **PHP 8.4+**, **Composer**, **Node.js**, dan **PostgreSQL** sudah terpasang.

1. **Clone repositori & masuk ke direktori proyek:**
   ```bash
   git clone https://github.com/MHikamB/Olimfy-framework.git
   cd Olimfy-framework
   ```

2. **Jalankan setup otomatis:**
   ```bash
   composer run setup
   ```
   Perintah ini akan menginstal dependensi Composer, menyalin `.env.example` ke `.env`, membuat `APP_KEY`, menjalankan migrasi, serta membangun aset Vite.

3. **Sesuaikan koneksi PostgreSQL di `.env`**, lalu isi data awal (akun demo, kategori, dan lomba):
   ```bash
   php artisan db:seed
   ```

4. **Jalankan server lokal:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di `http://127.0.0.1:8000`.

---

### 2. Menjalankan dengan Docker

Repositori ini sudah menyertakan [`Dockerfile`](Dockerfile) (PHP 8.4 FPM + `pdo_pgsql`) dan [`docker-compose.yml`](docker-compose.yml) (App, Nginx `1.27`, PostgreSQL `16`).

1. **Jalankan container:**
   ```bash
   docker compose up -d --build
   ```

2. **Instal dependensi & jalankan migrasi + seeder di dalam container:**
   ```bash
   docker compose exec app composer install
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate --seed
   ```

3. **Akses aplikasi:**
   Buka `http://localhost:8080` di browser. Database PostgreSQL dapat diakses dari host melalui port `5433`.

---

### 3. Deploy ke Vercel + Neon (PostgreSQL)

Konfigurasi serverless tersedia di [`vercel.json`](vercel.json) dan [`api/index.php`](api/index.php).

1. **Siapkan database di [Neon](https://neon.tech):**
   - Pilih region **Singapore (`ap-southeast-1`)**.
   - Jalankan migrasi & seeder dari lokal menggunakan **direct endpoint** (tanpa `-pooler`):
     ```bash
     php artisan migrate --force
     php artisan db:seed --force
     ```

2. **Deploy di Vercel:**
   - Import repositori `MHikamB/Olimfy-framework`.
   - Ubah **Settings → Functions → Function Region** ke **Singapore (`sin1`)** agar sejajar dengan Neon.
   - Masukkan Environment Variables (gunakan endpoint `-pooler` untuk `DB_HOST` saat runtime):
     - `APP_KEY`
     - `DB_CONNECTION=pgsql`
     - `DB_HOST=<endpoint-pooler-neon>`
     - `DB_PORT=5432`
     - `DB_DATABASE=neondb`
     - `DB_USERNAME=<user-neon>`
     - `DB_PASSWORD=<password-neon>`
     - `DB_SSLMODE=require`

---

## Konfigurasi Environment

| Variabel | Nilai Lokal / Docker | Nilai Produksi (Vercel + Neon) |
| :--- | :--- | :--- |
| `APP_ENV` | `local` | `production` |
| `APP_DEBUG` | `true` | `false` |
| `DB_CONNECTION` | `pgsql` | `pgsql` |
| `DB_HOST` | `127.0.0.1` / `db` | `*-pooler.*.aws.neon.tech` |
| `DB_PORT` | `5432` | `5432` |
| `SESSION_DRIVER` | `database` | `cookie` |
| `CACHE_STORE` | `database` | `array` |

---

## Arsitektur & Stack

- **Backend:** Laravel 13 (`php: ^8.4`) dengan arsitektur MVC, Eloquent ORM, dan migration/seeder terstruktur.
- **Frontend:** Blade Templates + Tailwind CSS v4 (`@tailwindcss/vite`) yang dikompilasi menggunakan Vite 8.
- **Database:** PostgreSQL 16 (lokal/Docker) atau Neon Serverless Postgres.
- **Serverless Runtime:** `vercel-php@0.7.3` dengan cache view/config diarahkan ke `/tmp` dan session berbasis `cookie` untuk meminimalkan *round-trip* ke database.

---

## FAQ

**Kenapa `php artisan migrate` gagal dengan error `SQLSTATE[25P02]` di Neon?**
Endpoint `-pooler` Neon menggunakan PgBouncer dalam mode *transaction pooling* yang tidak selalu kompatibel dengan DDL migrasi Laravel. Gunakan endpoint **direct** (tanpa `-pooler`) saat menjalankan `migrate`, lalu gunakan endpoint `-pooler` untuk runtime aplikasi.

**Kenapa file upload tidak tersimpan permanen di Vercel?**
Filesystem Vercel bersifat *read-only* (kecuali `/tmp` yang sementara). Untuk produksi di Vercel, arahkan `FILESYSTEM_DISK` ke object storage eksternal (seperti S3, Cloudflare R2, atau Supabase Storage).

---

<p align="center"><em>Dibangun dengan struktur kode yang bersih, migrasi terverifikasi, dan siap dijalankan di lokal maupun cloud.</em></p>
<hr>

## License

MIT: [LICENSE](LICENSE)
