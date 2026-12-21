# AGENTS.md — Panduan Agen (Antigravity IDE & OpenCode)

## Konteks Proyek

- Portal LPPM (Project 21) menggunakan **Laravel 13, Blade, Tailwind CSS, Alpine.js**.
- Database: **MySQL** untuk pengembangan lokal, **PostgreSQL (Supabase)** untuk produksi, deploy **Vercel**.
- Desain acuan berada di folder `design/` (hasil ekspor MCP Google Stitch).

## Aturan Kerja Wajib

1. **Jangan buat file ringkasan/laporan markdown tambahan** setelah edit kode kecuali diminta eksplisit.
2. **Jangan pernah menulis atau menyalin `.env`, API key, token, atau password** ke dalam kode maupun dokumentasi.
3. **Jaga kompatibilitas MySQL & PostgreSQL:** gunakan tipe data standar Laravel migration, hindari raw SQL khusus satu dialek tanpa fallback.
4. **Utamakan modul `grants`:** pastikan filter jenis skema, sumber dana, status, dan pencarian bekerja tanpa reload penuh yang mengganggu UX.
5. **Responsivitas ketat:** setiap komponen Blade/Tailwind harus lulus pengecekan lebar **360 px** dan **1366 px**.
6. **Keamanan & akses:** rute admin wajib dilindungi middleware auth/role; validasi input ketat via Form Request.
7. **Keterlacakan:** jika memperbaiki bug hasil generasi agen, catat akar masalah dan perbaikannya secara singkat untuk bahan demo/QA.

## Perintah Umum

- Migrasi & seed: `php artisan migrate --seed`
- Tes: `php artisan test`
- Build aset: `npm run build`
