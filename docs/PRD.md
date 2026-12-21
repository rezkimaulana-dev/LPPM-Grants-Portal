# PRD — Portal LPPM (Project 21)

- **Mahasiswa:** Rezki Maulana (NIM: C030325098, Absen: 21)
- **Mata Kuliah:** Praktik IMK / Web — Semester III (TI 3B)
- **Dosen Pengampu:** Arifin Noor Asyikin
- **Stack Wajib:** Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL (Supabase), Vercel
- **Target Lebar Viewport:** 360 px (mobile) dan 1366 px (desktop)

## 1. Tujuan Produk

Membangun portal resmi Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM) yang informatif, cepat, dan mudah dikelola, dengan fokus pembeda pada **Info Hibah Penelitian dan Pengabdian** (`grants`) serta manajemen konten institusi.

## 2. Pengguna & Hak Akses (RBAC)

- **Publik (Tanpa Login):** Mengakses beranda, profil/visi-misi, program studi, fasilitas, berita, pengumuman, katalog & filter hibah (`grants`), detail skema hibah, dan tautan/panduan pengajuan.
- **Admin LPPM (Terautentikasi):** CRUD penuh `grants`, berita (`posts`), pengumuman (`announcements`), program studi (`study_programs`), fasilitas (`facilities`), serta ubah status hibah (`open`, `review`, `closed`).

## 3. Fitur Publik

1. **Hero Section:** Headline LPPM, ringkasan fokus riset/pengabdian, CTA ke katalog hibah dan panduan pengajuan.
2. **Sambutan Ketua LPPM:** Foto, nama/jabatan, kutipan sambutan, ringkasan capaian.
3. **Modul Khusus — Info Hibah (`grants`):**
   - Pencarian kata kunci + filter Alpine.js/query berdasarkan jenis (`penelitian`, `pengabdian`, `kolaborasi`), sumber dana (`internal`, `kemdiktisaintek`, `mitra`), tahun/periode, dan status (`open`, `review`, `closed`).
   - Halaman/modal detail hibah: plafon dana (`budget_max`), tanggal buka/tutup, syarat kelayakan, ringkasan, dan tautan dokumen panduan.
4. **Berita & Pengumuman:** Daftar terpisah dengan tanggal, kategori, dan halaman detail.
5. **Visi & Misi:** Kartu terstruktur yang mudah dibaca di mobile dan desktop.
6. **Program Studi & Fasilitas:** Direktori singkat prodi terkait dan fasilitas laboratorium/pendukung riset.
7. **Footer:** Kontak sekretariat LPPM, jam layanan, tautan cepat, dan informasi hak cipta.

## 4. Fitur Admin (CRUD)

- Dashboard ringkas: total hibah aktif, hibah tutup, jumlah berita, jumlah pengumuman.
- Manajemen `grants`: tambah, edit, hapus, ubah status, validasi tanggal (`close_date >= open_date`).
- Manajemen konten dasar: CRUD `posts`, `announcements`, `study_programs`, `facilities`.

## 5. Model Data Inti

- **`grants`:** `id`, `slug` (unique), `title`, `scheme_type`, `funding_source`, `budget_max`, `open_date`, `close_date`, `status`, `eligibility`, `summary`, `document_url`, `created_at`, `updated_at`.
- **`posts`:** `id`, `slug`, `title`, `excerpt`, `body`, `published_at`, `timestamps`.
- **`announcements`:** `id`, `title`, `body`, `is_pinned`, `expires_at`, `timestamps`.
- **`study_programs`:** `id`, `code`, `name`, `degree`, `description`, `timestamps`.
- **`facilities`:** `id`, `name`, `location`, `capacity`, `description`, `timestamps`.
- **`users`:** `id`, `name`, `email`, `password`, `role` (`admin`), `timestamps`.

## 6. Kriteria Selesai (Definition of Done)

- Seluruh fitur dasar portal + modul `grants` tampil dan berfungsi di halaman publik maupun admin.
- Tidak ada overflow horizontal atau elemen terpotong pada lebar **360 px** dan **1366 px**.
- Migrasi dan seed berjalan bersih di MySQL lokal dan PostgreSQL Supabase.
- Aplikasi online dapat dibuka tanpa login, `.env` dan kredensial tidak ada di Git.
- Seluruh prompt Stitch, Antigravity, dan OpenCode tersimpan di repositori.
