# Tugas 8 — Prompt Frontend Laravel 13 (Portal LPPM)

Buat halaman publik Portal LPPM di dalam `src/laravel/` menggunakan Laravel 13, Blade, Tailwind CSS, dan Alpine.js.
Acuan wajib:
- Baca `docs/PRD.md`, `AGENTS.md`, `design/tokens.json`, `design/beranda.html`, `design/detail-hibah.html`, dan adaptasi data/interaksi dari `src/html-prototype/`.
- Buat migrasi & seeder untuk tabel `grants`, `posts`, `announcements`, `study_programs`, dan `facilities` (kompatibel MySQL lokal & PostgreSQL Supabase).
- Halaman publik wajib memuat: hero, sambutan, daftar hibah `grants` dengan filter Alpine.js (jenis, sumber dana, status, periode, pencarian), halaman/detail hibah (`?slug=` atau route slug), berita, pengumuman, visi-misi, program studi, fasilitas, dan footer.
- Layout wajib rapi tanpa overflow horizontal pada lebar 360px dan 1366px.
- Jangan ubah `AGENTS.md` atau `docs/PRD.md`, jangan tulis kredensial/secret, dan jangan buat file ringkasan markdown tambahan.