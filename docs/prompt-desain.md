# Prompt Desain — Google Stitch (Portal LPPM)

## Prompt Utama (Iterasi 0 — Baseline)

Design a modern, authoritative academic web portal for LPPM (Lembaga Penelitian dan Pengabdian kepada Masyarakat) in Indonesian.
Color palette: deep navy primary (#0F2942), institutional teal/emerald accent (#0D9488), warm slate neutral background (#F8FAFC), crisp white cards, subtle borders.
Typography: clean sans-serif (Plus Jakarta Sans or Inter) with clear hierarchy and tabular numbers for budgets and dates.
Include these sections in order:

1. Sticky top navigation bar with LPPM logo, links (Beranda, Hibah, Berita, Pengumuman, Profil, Prodi, Fasilitas), and mobile drawer trigger.
2. Hero section with grant callout badge, headline, concise value proposition, primary CTA "Jelajahi Hibah", and secondary CTA "Panduan Pengajuan".
3. Sambutan Ketua LPPM card with portrait placeholder, quote, and 3 key metric pills.
4. Featured "Info Hibah Penelitian & Pengabdian" section with filter chips (Semua, Penelitian, Pengabdian, Kolaborasi), status filter (Buka, Review, Tutup), search input, and responsive 3-column grant cards showing scheme badge, budget cap, deadline, and "Lihat Detail".
5. Split section for Berita Terbaru (left) and Pengumuman Penting (right).
6. Visi & Misi section, followed by Program Studi & Fasilitas grid.
7. Comprehensive institutional footer with LPPM contact info and quick links.
   Ensure clean layout at both 1366px desktop and 360px mobile.

## Rencana Revisi Wajib (Minimal 2x di Stitch)

- **Revisi 1 (Fokus Keterbacaan Hibah & Mobile 360 px):** Perketat kepadatan kartu `grants` agar badge status, plafon dana, dan tanggal tutup tidak bertumpuk di lebar 360 px; ubah filter menjadi bar horizontal yang bisa di-scroll atau dropdown ringkas.
- **Revisi 2 (Konsistensi Admin & Detail Hibah):** Tambahkan desain halaman/drawer Detail Hibah (syarat kelayakan, dokumen panduan, timeline) serta wireframe tabel CRUD Admin `grants` agar transisi ke Blade/Alpine.js konsisten.
