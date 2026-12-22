Bangun fitur autentikasi admin sederhana dan CRUD lengkap untuk modul `grants` di `src/laravel/` (Laravel 13, Blade, Tailwind CSS, Alpine.js).
Acuan:
- Baca `docs/PRD.md`, `AGENTS.md`, dan `design/admin-tabel-hibah.html`.
- Lindungi `/admin` dan `/admin/grants` dengan auth + pengecekan admin; biarkan rute publik `/` dan `/hibah/{slug}` tanpa login.
- Buat Form Request dengan validasi `close_date >= open_date`, enum `scheme_type`/`funding_source`/`status`, dan `slug` unik (kompatibel MySQL & PostgreSQL).
- Sediakan halaman index (filter + search), create, edit, delete, serta ringkasan statistik di `/admin`.
- Tambah seeder akun admin (via env/config aman, tanpa hardcode secret sensitif di luar seeder standar) dan Feature Test di `tests/Feature/AdminGrantsTest.php`.
- Jaga tampilan rapi tanpa overflow horizontal di 360px dan 1366px. Jangan ubah `AGENTS.md` atau `docs/PRD.md`, dan jangan buat file markdown ringkasan tambahan.