(function () {
  'use strict';

  var MONTHS_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
  var MONTHS_LONG = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

  var STATUS_LABELS = { open: 'Buka', review: 'Review', closed: 'Tutup' };
  var SCHEME_LABELS = { penelitian: 'Penelitian', pengabdian: 'Pengabdian', kolaborasi: 'Kolaborasi' };
  var FUNDING_LABELS = { internal: 'Internal LPPM', kemdiktisaintek: 'Kemdiktisaintek', mitra: 'Mitra Industri' };

  function formatDate(iso, options) {
    var long = options && options.long;
    var parts = String(iso || '').split('-');
    if (parts.length !== 3) return iso || '-';
    var year = parseInt(parts[0], 10);
    var month = parseInt(parts[1], 10);
    var day = parseInt(parts[2], 10);
    if (!year || !month || !day || month < 1 || month > 12) return iso || '-';
    var names = long ? MONTHS_LONG : MONTHS_SHORT;
    return day + ' ' + names[month - 1] + ' ' + year;
  }

  function formatRupiah(value) {
    var number = Number(value);
    if (!isFinite(number)) return 'Rp 0';
    var sign = number < 0 ? '-' : '';
    var digits = String(Math.round(Math.abs(number))).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    return sign + 'Rp ' + digits;
  }

  function formatNumber(value) {
    var number = Number(value);
    if (!isFinite(number)) return '0';
    return String(Math.round(number)).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }

  function slugify(value) {
    return String(value || '')
      .toLowerCase()
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/^-+|-+$/g, '');
  }

  function escapeHtml(value) {
    return String(value == null ? '' : value)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function statusLabel(status) {
    return STATUS_LABELS[status] || status || '-';
  }

  function schemeLabel(scheme) {
    return SCHEME_LABELS[scheme] || scheme || '-';
  }

  function fundingLabel(funding) {
    return FUNDING_LABELS[funding] || funding || '-';
  }

  var grants = [
    {
      slug: 'hibah-riset-unggulan-perguruan-tinggi',
      code: 'HIB-RUPT-2027',
      title: 'Hibah Riset Unggulan Perguruan Tinggi',
      scheme_type: 'penelitian',
      funding_source: 'kemdiktisaintek',
      budget_max: 150000000,
      open_date: '2027-01-15',
      close_date: '2027-02-28',
      status: 'open',
      duration_months: 12,
      quota: '25 Judul',
      summary: 'Pendanaan riset kompetitif multidisiplin yang diarahkan untuk menghasilkan publikasi ilmiah bereputasi internasional (Scopus Q1/Q2), kekayaan intelektual terdaftar, dan purwarupa berpotensi hilirisasi industri.',
      card_summary: 'Pendanaan riset multidisiplin berorientasi publikasi Q1/Q2 dan pendaftaran paten nasional.',
      eligibility: [
        {
          title: 'Status Kepegawaian & Jabatan Fungsional',
          description: 'Ketua pengusul merupakan dosen tetap ber-NIDN/NIDK aktif dengan jabatan fungsional minimal Lektor dan berpendidikan doktor (S3) atau magister dengan rekam jejak riset setara.',
        },
        {
          title: 'Rekam Jejak Publikasi',
          description: 'Memiliki minimal 2 artikel terindeks Scopus/WoS atau jurnal nasional terakreditasi SINTA 2 dalam 3 tahun terakhir sebagai penulis pertama atau korespondensi.',
        },
        {
          title: 'Komposisi Tim & Keterlibatan Mahasiswa',
          description: 'Tim terdiri dari 2–4 dosen lintas program studi dan wajib melibatkan minimal 2 mahasiswa aktif program sarjana atau pascasarjana untuk tugas akhir.',
        },
        {
          title: 'Target Luaran Wajib',
          description: 'Menghasilkan minimal 1 artikel berstatus accepted/published pada jurnal Q1/Q2 serta 1 pendaftaran Hak Kekayaan Intelektual (Paten Sederhana atau Hak Cipta).',
        },
        {
          title: 'Bebas Tanggungan Laporan Hibah',
          description: 'Tidak memiliki tunggakan laporan akhir maupun luaran wajib dari skema pendanaan LPPM periode sebelumnya.',
        },
      ],
      documents: [
        { name: 'Buku Panduan Hibah Penelitian & Abdimas 2027', meta: 'PDF • 2,4 MB • Pembaruan 10 Des 2026', icon: 'picture_as_pdf' },
        { name: 'Template Proposal Riset Unggulan (RUPT)', meta: 'DOCX • 480 KB • Versi 2.1', icon: 'description' },
        { name: 'Format RAB & Justifikasi Anggaran SBM 2027', meta: 'XLSX • 315 KB • Sesuai PMK', icon: 'table_chart' },
        { name: 'Surat Pernyataan Ketua Pengusul & Mitra', meta: 'DOCX • 210 KB • Wajib Bermeterai', icon: 'assignment_turned_in' },
      ],
      timeline: [
        { title: 'Penerimaan Proposal', date: '15 Januari – 28 Februari 2027', state: 'Berlangsung', description: 'Pengunggahan berkas proposal dan persetujuan Dekan Fakultas melalui SIM-LPPM.' },
        { title: 'Seleksi Administrasi & Desk Evaluation', date: '03 – 14 Maret 2027', state: '', description: 'Penilaian substansi oleh dua reviewer independen sesuai klaster keilmuan.' },
        { title: 'Seminar Paparan Proposal', date: '17 – 22 Maret 2027', state: '', description: 'Presentasi kelayakan metodologi dan rasionalisasi RAB bagi kandidat lolos desk.' },
        { title: 'Penetapan Penerima & Kontrak', date: '02 April 2027', state: '', description: 'Penandatanganan kontrak penelitian dan pencairan dana termin pertama (70%).' },
        { title: 'Monev & Laporan Akhir', date: 'Agustus & Desember 2027', state: '', description: 'Monitoring kemajuan, seminar hasil, dan validasi luaran untuk pencairan termin kedua (30%).' },
      ],
      document_url: '#dokumen-panduan',
    },
    {
      slug: 'program-kemitraan-masyarakat-umkm',
      code: 'HIB-PKM-2027',
      title: 'Program Kemitraan Masyarakat & UMKM',
      scheme_type: 'pengabdian',
      funding_source: 'internal',
      budget_max: 65000000,
      open_date: '2027-01-20',
      close_date: '2027-03-15',
      status: 'open',
      duration_months: 10,
      quota: '20 Judul',
      summary: 'Program pengabdian masyarakat berbasis kemitraan yang mendorong penerapan teknologi tepat guna, pendampingan digitalisasi, dan penguatan kelembagaan desa binaan serta pelaku UMKM.',
      card_summary: 'Transfer teknologi tepat guna dan pendampingan digitalisasi bagi desa binaan serta pelaku UMKM.',
      eligibility: [
        {
          title: 'Status Pengusul',
          description: 'Dosen tetap ber-NIDN/NIDK aktif dari seluruh program studi di lingkungan universitas.',
        },
        {
          title: 'Mitra Sasaran',
          description: 'Melibatkan minimal 1 mitra UMKM atau kelompok masyarakat desa binaan yang dibuktikan dengan surat kesediaan mitra bermeterai.',
        },
        {
          title: 'Keterlibatan Mahasiswa',
          description: 'Melibatkan minimal 2 mahasiswa aktif sebagai bagian dari tim pelaksana lapangan.',
        },
        {
          title: 'Luaran Wajib',
          description: 'Menghasilkan teknologi tepat guna yang terpasang di lokasi mitra serta publikasi pada jurnal pengabdian terakreditasi atau prosiding bereputasi.',
        },
      ],
      documents: [
        { name: 'Panduan Program Kemitraan Masyarakat 2027', meta: 'PDF • 1,8 MB • Pembaruan 08 Des 2026', icon: 'picture_as_pdf' },
        { name: 'Template Proposal Pengabdian Masyarakat', meta: 'DOCX • 420 KB • Versi 1.4', icon: 'description' },
        { name: 'Surat Kesediaan Mitra UMKM / Desa', meta: 'DOCX • 180 KB • Wajib Bermeterai', icon: 'assignment_turned_in' },
      ],
      timeline: [
        { title: 'Penerimaan Proposal', date: '20 Januari – 15 Maret 2027', state: 'Berlangsung', description: 'Pengunggahan proposal dan surat kesediaan mitra melalui SIM-LPPM.' },
        { title: 'Verifikasi Mitra & Desk Evaluation', date: '22 – 31 Maret 2027', state: '', description: 'Validasi kelayakan mitra dan penilaian substansi oleh tim reviewer pengabdian.' },
        { title: 'Penetapan Penerima & Kontrak', date: '15 April 2027', state: '', description: 'Penetapan penerima dana dan penandatanganan kontrak pelaksanaan.' },
        { title: 'Monev & Laporan Akhir', date: 'November 2027 – Januari 2028', state: '', description: 'Monitoring lapangan, verifikasi luaran, dan laporan pertanggungjawaban.' },
      ],
      document_url: '#dokumen-panduan',
    },
    {
      slug: 'hibah-konsorsium-riset-industri-nasional',
      code: 'HIB-KRIN-2027',
      title: 'Hibah Konsorsium Riset Industri Nasional',
      scheme_type: 'kolaborasi',
      funding_source: 'mitra',
      budget_max: 250000000,
      open_date: '2027-02-10',
      close_date: '2027-03-31',
      status: 'open',
      duration_months: 18,
      quota: '10 Konsorsium',
      summary: 'Skema matching fund bersama mitra industri strategis untuk pengembangan purwarupa siap komersialisasi pada kesiapan teknologi (TKT) 5–7, disertai perjanjian lisensi dan rencana hilirisasi.',
      card_summary: 'Skema matching fund bersama mitra industri strategis untuk pengembangan purwarupa siap komersialisasi.',
      eligibility: [
        {
          title: 'Kualifikasi Ketua Konsorsium',
          description: 'Ketua tim merupakan dosen bergelar doktor (S3) dengan rekam jejak kolaborasi industri atau hak kekayaan intelektual.',
        },
        {
          title: 'Kemitraan Industri',
          description: 'Memiliki MoU atau Letter of Intent aktif dengan mitra industri yang mencantumkan hak dan kewajiban kedua belah pihak.',
        },
        {
          title: 'Kontribusi Pendamping',
          description: 'Mitra industri memberikan kontribusi in-cash atau in-kind minimal 20% dari total nilai usulan.',
        },
        {
          title: 'Kesiapan Teknologi',
          description: 'Usulan berada pada rentang TKT 5–7 dan memiliki rencana pengujian purwarupa serta strategi komersialisasi yang jelas.',
        },
        {
          title: 'Luaran Wajib',
          description: 'Menghasilkan purwarupa teruji, minimal 1 paten terdaftar, dan perjanjian lisensi atau rencana adopsi industri.',
        },
      ],
      documents: [
        { name: 'Panduan Hibah Konsorsium Riset Industri 2027', meta: 'PDF • 2,1 MB • Pembaruan 12 Des 2026', icon: 'picture_as_pdf' },
        { name: 'Template Proposal Konsorsium & Rencana Hilirisasi', meta: 'DOCX • 510 KB • Versi 1.2', icon: 'description' },
        { name: 'Format Perjanjian Kerja Sama Mitra Industri', meta: 'DOCX • 240 KB • Draf Standar', icon: 'assignment_turned_in' },
      ],
      timeline: [
        { title: 'Penerimaan Proposal Konsorsium', date: '10 Februari – 31 Maret 2027', state: 'Berlangsung', description: 'Unggah proposal bersama dokumen kemitraan dan kontribusi mitra.' },
        { title: 'Validasi Kemampuan Mitra', date: '05 – 16 April 2027', state: '', description: 'Verifikasi legalitas mitra dan kesiapan pendampingan dana.' },
        { title: 'Panel Review & Presentasi', date: '26 April – 07 Mei 2027', state: '', description: 'Presentasi kesiapan teknologi dan model bisnis di hadapan panel industri.' },
        { title: 'Kontrak & Pencairan Tahap I', date: 'Juni 2027', state: '', description: 'Penandatanganan kontrak konsorsium dan pencairan dana tahap pertama.' },
        { title: 'Evaluasi Tengah & Hilirisasi', date: 'Januari & Desember 2028', state: '', description: 'Evaluasi purwarupa, verifikasi paten, dan rencana adopsi industri.' },
      ],
      document_url: '#dokumen-panduan',
    },
    {
      slug: 'riset-dasar-dosen-pemula',
      code: 'HIB-RDP-2027',
      title: 'Riset Dasar Dosen Pemula (RDP)',
      scheme_type: 'penelitian',
      funding_source: 'internal',
      budget_max: 35000000,
      open_date: '2026-12-05',
      close_date: '2027-01-10',
      status: 'review',
      duration_months: 8,
      quota: '30 Judul',
      summary: 'Insentif penelitian awal bagi dosen muda untuk membangun rekam jejak publikasi terindeks SINTA 2. Proposal batch pertama sedang dalam tahap penilaian desk oleh panel reviewer internal.',
      card_summary: 'Insentif penelitian awal bagi dosen muda untuk membangun rekam jejak publikasi terindeks SINTA 2.',
      eligibility: [
        {
          title: 'Usia Karier',
          description: 'Dosen tetap dengan masa kerja maksimal 6 tahun sejak penempatan pertama dan belum pernah menerima hibah RDP sebelumnya.',
        },
        {
          title: 'Kualifikasi Akademik',
          description: 'Minimal berpendidikan magister (S2) dengan NIDN/NIDK aktif.',
        },
        {
          title: 'Rencana Penelitian',
          description: 'Menyertakan roadmap penelitian 3 tahun yang selaras dengan agenda riset program studi.',
        },
        {
          title: 'Luaran Wajib',
          description: 'Minimal 1 artikel pada jurnal nasional terakreditasi SINTA 2 atau prosiding internasional terindeks.',
        },
      ],
      documents: [
        { name: 'Panduan Riset Dasar Dosen Pemula 2027', meta: 'PDF • 1,5 MB • Pembaruan 01 Des 2026', icon: 'picture_as_pdf' },
        { name: 'Template Proposal RDP', meta: 'DOCX • 360 KB • Versi 1.0', icon: 'description' },
        { name: 'Format Rencana Anggaran Biaya RDP', meta: 'XLSX • 280 KB • Sesuai SBM', icon: 'table_chart' },
      ],
      timeline: [
        { title: 'Penerimaan Proposal Batch I', date: '05 Desember 2026 – 10 Januari 2027', state: 'Selesai', description: 'Pengunggahan proposal melalui SIM-LPPM telah ditutup.' },
        { title: 'Penilaian Desk Reviewer Internal', date: '12 – 31 Januari 2027', state: 'Berlangsung', description: 'Evaluasi kesesuaian roadmap dan kelayakan anggaran oleh panel reviewer internal.' },
        { title: 'Pengumuman Hasil Seleksi', date: '20 Maret 2027', state: 'Terjadwal', description: 'Pengumuman penerima melalui kanal Pengumuman Resmi LPPM dan surel pengusul.' },
        { title: 'Kontrak & Pelaksanaan Riset', date: 'April – November 2027', state: '', description: 'Penandatanganan kontrak, pelaksanaan riset, dan pelaporan luaran.' },
      ],
      document_url: '#dokumen-panduan',
    },
    {
      slug: 'kolaborasi-riset-internasional-asean',
      code: 'HIB-ASEAN-2027',
      title: 'Kolaborasi Riset Internasional ASEAN',
      scheme_type: 'kolaborasi',
      funding_source: 'kemdiktisaintek',
      budget_max: 180000000,
      open_date: '2026-12-01',
      close_date: '2027-01-05',
      status: 'review',
      duration_months: 12,
      quota: '12 Tim',
      summary: 'Pendanaan mobilitas peneliti dan riset bersama universitas mitra di kawasan Asia Tenggara. Proposal sedang memasuki tahap verifikasi MoU dan surat dukungan peneliti mitra luar negeri.',
      card_summary: 'Pendanaan mobilitas peneliti dan riset bersama universitas mitra di kawasan Asia Tenggara.',
      eligibility: [
        {
          title: 'Mitra Internasional',
          description: 'Memiliki minimal 1 mitra peneliti dari perguruan tinggi atau lembaga riset di kawasan ASEAN dengan dokumen MoU aktif.',
        },
        {
          title: 'Komposisi Tim',
          description: 'Tim nasional terdiri dari 2–4 dosen dengan keterlibatan minimal 2 mahasiswa pascasarjana atau sarjana.',
        },
        {
          title: 'Rencana Mobilitas',
          description: 'Menyertakan jadwal mobilitas peneliti, pembagian peran, dan rencana publikasi bersama yang terukur.',
        },
        {
          title: 'Luaran Wajib',
          description: 'Minimal 1 publikasi bersama pada jurnal internasional bereputasi dan 1 laporan kerja sama internasional.',
        },
      ],
      documents: [
        { name: 'Panduan Kolaborasi Riset Internasional ASEAN 2027', meta: 'PDF • 1,9 MB • Pembaruan 28 Nov 2026', icon: 'picture_as_pdf' },
        { name: 'Template Proposal & Rencana Mobilitas', meta: 'DOCX • 460 KB • Versi 1.3', icon: 'description' },
        { name: 'Format Surat Dukungan Mitra Luar Negeri', meta: 'DOCX • 200 KB • Wajib Tanda Tangan', icon: 'assignment_turned_in' },
      ],
      timeline: [
        { title: 'Penerimaan Proposal', date: '01 Desember 2026 – 05 Januari 2027', state: 'Selesai', description: 'Periode pengunggahan proposal dan dokumen kemitraan telah berakhir.' },
        { title: 'Verifikasi MoU & Dukungan Mitra', date: '06 – 20 Januari 2027', state: 'Berlangsung', description: 'Pemeriksaan keabsahan MoU dan surat dukungan peneliti mitra luar negeri.' },
        { title: 'Panel Review Eksternal', date: '25 Januari – 10 Februari 2027', state: 'Terjadwal', description: 'Penilaian bersama reviewer nasional dan reviewer mitra internasional.' },
        { title: 'Penetapan & Kontrak', date: '01 Maret 2027', state: '', description: 'Penetapan tim penerima dan penandatanganan kontrak kerja sama.' },
        { title: 'Mobilitas & Laporan Akhir', date: 'April 2027 – Februari 2028', state: '', description: 'Pelaksanaan mobilitas peneliti, publikasi bersama, dan laporan akhir.' },
      ],
      document_url: '#dokumen-panduan',
    },
    {
      slug: 'kkn-tematik-ketahanan-pangan-lingkungan',
      code: 'HIB-KKN-2026',
      title: 'KKN Tematik Ketahanan Pangan & Lingkungan',
      scheme_type: 'pengabdian',
      funding_source: 'internal',
      budget_max: 45000000,
      open_date: '2026-09-01',
      close_date: '2026-11-20',
      status: 'closed',
      duration_months: 6,
      quota: '15 Desa',
      summary: 'Pendampingan mahasiswa dan dosen pembimbing lapangan untuk pengelolaan sampah dan hidroponik desa. Periode pengajuan tahun anggaran 2026 telah ditutup; pembukaan gelombang berikutnya akan diumumkan melalui kanal Pengumuman Resmi LPPM.',
      card_summary: 'Pendampingan mahasiswa dan dosen pembimbing lapangan untuk pengelolaan sampah dan hidroponik desa.',
      eligibility: [
        {
          title: 'Dosen Pembimbing Lapangan',
          description: 'Dosen tetap ber-NIDN/NIDK aktif yang bersedia mendampingi minimal 1 kelompok KKN selama periode pelaksanaan.',
        },
        {
          title: 'Lokasi & Mitra Desa',
          description: 'Memiliki mitra pemerintah desa atau kelompok masyarakat dengan surat kesediaan lokasi kegiatan.',
        },
        {
          title: 'Rencana Program',
          description: 'Menyertakan rencana kegiatan tematik ketahanan pangan atau pengelolaan lingkungan yang partisipatif.',
        },
        {
          title: 'Luaran Wajib',
          description: 'Laporan pelaksanaan KKN, dokumentasi program, dan minimal 1 publikasi pengabdian.',
        },
      ],
      documents: [
        { name: 'Panduan KKN Tematik 2026', meta: 'PDF • 1,6 MB • Arsip Tahun Anggaran 2026', icon: 'picture_as_pdf' },
        { name: 'Template Laporan Akhir KKN Tematik', meta: 'DOCX • 390 KB • Versi 1.1', icon: 'description' },
        { name: 'Format Surat Kesediaan Lokasi Desa', meta: 'DOCX • 170 KB • Wajib Bermeterai', icon: 'assignment_turned_in' },
      ],
      timeline: [
        { title: 'Penerimaan Proposal', date: '01 September – 20 November 2026', state: 'Ditutup', description: 'Periode pengajuan tahun anggaran 2026 telah berakhir.' },
        { title: 'Seleksi & Penetapan Lokasi', date: '23 – 30 November 2026', state: 'Selesai', description: 'Verifikasi lokasi dan penetapan tim pelaksana KKN tematik.' },
        { title: 'Pembekalan & Pelaksanaan', date: 'Januari – Juni 2027', state: 'Selesai', description: 'Pembekalan mahasiswa, pendampingan lapangan, dan monitoring berkala.' },
        { title: 'Laporan Akhir & Luaran', date: 'Juli 2027', state: 'Selesai', description: 'Pengumpulan laporan akhir, dokumentasi, dan verifikasi luaran.' },
      ],
      document_url: '#dokumen-panduan',
    },
  ];

  var posts = [
    {
      slug: 'tim-riset-energi-bersih-raih-paten-nasional',
      title: 'Tim Riset Energi Bersih Raih Paten Nasional Sistem Mikrogrid Surya',
      excerpt: 'Inovasi pengendali beban pintar hasil hibah unggulan siap diimplementasikan di wilayah pesisir.',
      category: 'Riset Energi',
      published_at: '2026-12-18',
      image: 'assets/img/berita-energi-bersih.jpg',
    },
    {
      slug: 'pendampingan-34-umkm-kerajinan-tembus-pasar-ekspor-digital',
      title: 'Pendampingan 34 UMKM Kerajinan Tembus Pasar Ekspor Digital',
      excerpt: 'Program pengabdian terpadu meningkatkan omzet mitra binaan melalui standardisasi kemasan ramah lingkungan.',
      category: 'Pengabdian',
      published_at: '2026-12-12',
      image: 'assets/img/berita-umkm.jpg',
    },
  ];

  var announcements = [
    {
      number: 'NO. 412/LPPM/XII/2026',
      title: 'Jadwal Klinik Penyusunan Proposal Hibah Kompetitif 2027',
      body: 'Pendaftaran sesi pendampingan reviewer dibuka hingga 5 Januari 2027.',
      published_at: '2026-12-20',
      is_pinned: true,
      expires_at: '2027-01-05',
    },
    {
      number: 'NO. 408/LPPM/XII/2026',
      title: 'Batas Akhir Unggah Laporan Kemajuan & Luaran Tahun 2026',
      body: 'Seluruh ketua pelaksana wajib melengkapi logbook dan bukti luaran di sistem.',
      published_at: '2026-12-16',
      is_pinned: false,
      expires_at: '2026-12-31',
    },
    {
      number: 'NO. 399/LPPM/XII/2026',
      title: 'Pembukaan Pengajuan Insentif Publikasi Jurnal Bereputasi Q1/Q2',
      body: 'Klaim insentif artikel terbit semester genap dapat diajukan secara daring.',
      published_at: '2026-12-09',
      is_pinned: false,
      expires_at: '2027-01-31',
    },
    {
      number: 'NO. 391/LPPM/XI/2026',
      title: 'Pembaruan Pedoman Etik Penelitian Subjek Manusia & Hewan',
      body: 'Protokol pengajuan ethical clearance kini terintegrasi dengan modul proposal.',
      published_at: '2026-11-28',
      is_pinned: false,
      expires_at: '2027-06-30',
    },
  ];

  var studyPrograms = [
    {
      code: 'TI',
      name: 'Teknik Informatika & AI',
      degree: 'S1',
      description: 'Fokus pada kecerdasan buatan terapan, keamanan siber, dan sistem informasi desa.',
      metric: '38 Publikasi/Tahun',
    },
    {
      code: 'TE',
      name: 'Teknik Elektro & Energi',
      degree: 'S1',
      description: 'Pengembangan energi surya, jaringan mikrogrid, dan instrumentasi otomasi industri.',
      metric: '24 Paten & Purwarupa',
    },
    {
      code: 'AG',
      name: 'Agroteknologi Berkelanjutan',
      degree: 'S1',
      description: 'Riset ketahanan pangan, pemuliaan varietas unggul, dan pertanian presisi.',
      metric: '19 Desa Binaan',
    },
    {
      code: 'MJ',
      name: 'Manajemen & Ekonomi Lokal',
      degree: 'S1',
      description: 'Pemberdayaan UMKM, tata kelola koperasi modern, dan analisis kebijakan publik.',
      metric: '34 Mitra UMKM',
    },
  ];

  var facilities = [
    {
      name: 'Lab Sentral Pengujian',
      location: 'Gedung Riset Terpadu Lt. 1',
      capacity: '40 orang',
      description: 'Peralatan karakterisasi material, spektroskopi, dan uji mutu pangan terakreditasi.',
    },
    {
      name: 'Sentra HKI & Paten',
      location: 'Gedung Riset Terpadu Lt. 2',
      capacity: '12 konsultasi/hari',
      description: 'Layanan pendampingan drafting paten, hak cipta, dan fasilitasi pendaftaran DJKI.',
    },
    {
      name: 'Klaster Komputasi Riset',
      location: 'Gedung Riset Terpadu Lt. 3',
      capacity: '8 node GPU',
      description: 'Server GPU bersama dan repositori data terbuka bagi seluruh peneliti internal.',
    },
    {
      name: 'Klinik Publikasi Ilmiah',
      location: 'Gedung Riset Terpadu Lt. 2',
      capacity: '16 sesi/minggu',
      description: 'Bimbingan penyuntingan manuskrip berbahasa Inggris dan pendampingan submit jurnal.',
    },
  ];

  window.LPPM_DATA = {
    grants: grants,
    posts: posts,
    announcements: announcements,
    studyPrograms: studyPrograms,
    facilities: facilities,
  };

  window.LPPM = {
    formatDate: formatDate,
    formatRupiah: formatRupiah,
    formatNumber: formatNumber,
    slugify: slugify,
    escapeHtml: escapeHtml,
    statusLabel: statusLabel,
    schemeLabel: schemeLabel,
    fundingLabel: fundingLabel,
    STATUS_LABELS: STATUS_LABELS,
    SCHEME_LABELS: SCHEME_LABELS,
    FUNDING_LABELS: FUNDING_LABELS,
  };
})();
