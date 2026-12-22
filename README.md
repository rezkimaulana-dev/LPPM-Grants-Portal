# Portal LPPM — Info Hibah Penelitian & Pengabdian

Portal resmi **Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM)** (Project 21) yang menyediakan informasi institusi, berita, pengumuman, program studi, fasilitas, serta katalog **Info Hibah Penelitian & Pengabdian (`grants`)** lengkap dengan panel admin terautentikasi.

> **Mata Kuliah:** Praktik IMK / Web — Semester III (TI 3B)  
> **Mahasiswa:** Rezki Maulana (NIM: C030325098, Absen: 21)  
> **Dosen Pengampu:** Arifin Noor Asyikin

---

## Teknologi

| Lapisan | Teknologi |
| --- | --- |
| Backend | **Laravel 13** (`^13.17`), PHP `^8.3` |
| Frontend | Blade, **Tailwind CSS v4**, **Alpine.js** (`^3.17.6`), Vite 8 |
| Database | MySQL / SQLite (lokal), **PostgreSQL (Supabase)** (produksi) |
| Deployment | **Vercel** Serverless (`vercel-php@0.8.0`) |
| Desain & Prototipe | Google Stitch (ekspor via MCP) & prototipe HTML statis |

---

## Struktur Repositori

```text
LPPM-Grants-Portal/
├── design/                  # Hasil ekspor desain dari MCP Google Stitch
│   ├── beranda.html
│   ├── detail-hibah.html
│   ├── admin-tabel-hibah.html
│   ├── tokens.json          # Token warna, tipografi, spacing, dan radius
│   ├── project-thumbnail.png
│   └── components/          # Potongan komponen HTML (button, card, chip, input, typography)
├── docs/
│   ├── PRD.md               # Product Requirements Document
│   ├── prompt-desain.md     # Prompt desain awal
│   ├── prompts/             # Riwayat prompt revisi Stitch & tugas 06–09
│   └── screenshots/         # Dokumentasi tangkapan layar Stitch, prototipe, Laravel, dan admin
├── src/
│   ├── html-prototype/      # Prototipe statis HTML + Tailwind CSS
│   └── laravel/             # Aplikasi utama Laravel 13
│       ├── api/index.php    # Entry point serverless Vercel
│       ├── app/             # Controller, Model, Form Request, Middleware
│       ├── database/        # Migrasi & Seeder
│       ├── resources/       # View Blade, CSS, dan JS
│       ├── routes/web.php   # Rute publik & admin
│       ├── tests/           # Feature & Unit test (PortalTest, AdminGrantsTest)
│       └── vercel.json      # Konfigurasi deployment Vercel
└── AGENTS.md                # Panduan kerja agen pengembangan
```

---

## Fitur Utama

### Portal Publik (Tanpa Login)
- **Beranda (`/`):** Hero section, sambutan Ketua LPPM, visi & misi, program studi, fasilitas, ringkasan berita & pengumuman, serta katalog hibah.
- **Katalog & Filter Hibah (`grants`):** Pencarian dan filter berdasarkan jenis skema (`penelitian`, `pengabdian`, `kolaborasi`), sumber dana (`internal`, `kemdiktisaintek`, `mitra`), serta status (`open`, `review`, `closed`).
- **Detail Hibah (`/hibah/{slug}`):** Informasi plafon dana (`budget_max`), jadwal buka/tutup, syarat kelayakan, ringkasan, dan tautan dokumen panduan. (Juga mendukung rute kompatibilitas `/detail-hibah`.)
- **Berita & Pengumuman:** Daftar dan halaman detail terpisah di `/berita`, `/berita/{slug}`, `/pengumuman`, dan `/pengumuman/{id}`.

### Panel Admin (Autentikasi & RBAC)
- **Autentikasi:** Login melalui `/login` atau `/admin/login`, logout melalui `/admin/logout`. Seluruh rute `/admin/*` dilindungi middleware `auth` dan `admin` (`role = admin`).
- **Dashboard (`/admin`):** Ringkasan metrik portal dan hibah.
- **CRUD Hibah (`/admin/grants`):** Tambah, ubah, hapus, dan atur status skema hibah dengan validasi ketat melalui `StoreGrantRequest` / `UpdateGrantRequest`.

> Catatan: Sesuai PRD, model data `posts`, `announcements`, `study_programs`, dan `facilities` beserta migrasi dan seeder-nya sudah tersedia; saat ini modul CRUD admin yang aktif pada rute `/admin` adalah **`grants`**.

---

## Menjalankan Secara Lokal

Seluruh perintah aplikasi Laravel dijalankan dari folder `src/laravel`.

```bash
cd src/laravel

# 1. Instal dependensi PHP & Node.js
composer install
npm install

# 2. Siapkan file environment & application key
cp .env.example .env
php artisan key:generate
```

Atur konfigurasi database di `.env` (default `.env.example` menggunakan SQLite; ubah ke MySQL atau PostgreSQL sesuai kebutuhan lokal):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lppm_portal
DB_USERNAME=root
DB_PASSWORD=

ADMIN_NAME="Administrator LPPM"
ADMIN_EMAIL=admin@lppm.local
ADMIN_PASSWORD=ganti-dengan-password-lokal-anda
```

> Jika `ADMIN_PASSWORD` dikosongkan saat seeding pertama, `AdminUserSeeder` akan membuat akun admin dengan kata sandi acak dan menampilkan peringatan di terminal. Jangan pernah melakukan commit file `.env` atau kredensial ke Git.

Lanjutkan migrasi, seeder, build aset, dan jalankan server:

```bash
# 3. Migrasi & seed data awal
php artisan migrate --seed

# 4. Build aset frontend
npm run build

# 5. Jalankan server pengembangan
php artisan serve
```

Untuk pengembangan dengan hot-reload aset, jalankan `npm run dev` pada terminal terpisah.

---

## Pengujian

```bash
cd src/laravel
php artisan test
```

Suite pengujian mencakup `tests/Feature/PortalTest.php` (halaman publik & filter hibah) dan `tests/Feature/AdminGrantsTest.php` (autentikasi, otorisasi role admin, dan CRUD `grants`).

---

## Prototipe HTML Statis

Prototipe awal tersedia di `src/html-prototype/`:
- `index.html` — Beranda & katalog hibah
- `detail-hibah.html` — Halaman detail hibah
- `admin-hibah.html` — Wireframe tabel CRUD admin

---

## Deployment ke Vercel

Aplikasi Laravel di `src/laravel` telah dilengkapi konfigurasi serverless Vercel (`vercel.json` dan `api/index.php`):
- **Root Directory di Vercel:** `src/laravel`
- **Output Directory:** `public`
- **Runtime:** `vercel-php@0.8.0`
- **Storage & Views sementara:** `LARAVEL_STORAGE_PATH=/tmp/storage`, `VIEW_COMPILED_PATH=/tmp/views`
- **Environment variables produksi:** Atur `APP_KEY`, `APP_URL`, koneksi PostgreSQL Supabase (`DB_*`), serta `ADMIN_EMAIL` / `ADMIN_PASSWORD` langsung melalui dashboard Vercel.

---

## Dokumentasi & Tangkapan Layar

- [PRD Proyek](docs/PRD.md)
- [Prompt Desain](docs/prompt-desain.md)
- [Riwayat Prompt Revisi & Implementasi](docs/prompts/)
- [Bukti & Tangkapan Layar](docs/screenshots/)
