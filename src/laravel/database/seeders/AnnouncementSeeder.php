<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $announcements = [
            [
                'number' => 'NO. 412/LPPM/XII/2026',
                'title' => 'Jadwal Klinik Penyusunan Proposal Hibah Kompetitif 2027',
                'body' => 'Pendaftaran sesi pendampingan reviewer dibuka hingga 5 Januari 2027. Setiap pengusul dapat memilih satu sesi klinik proposal sesuai klaster keilmuan dan skema hibah yang dituju. Peserta wajib membawa draf proposal serta ringkasan anggaran.',
                'is_pinned' => true,
                'published_at' => '2026-12-20',
                'expires_at' => '2027-01-05',
            ],
            [
                'number' => 'NO. 408/LPPM/XII/2026',
                'title' => 'Batas Akhir Unggah Laporan Kemajuan & Luaran Tahun 2026',
                'body' => 'Seluruh ketua pelaksana wajib melengkapi logbook dan bukti luaran di sistem paling lambat 31 Desember 2026 pukul 23.59 WIB. Keterlambatan pengunggahan dapat memengaruhi jadwal pencairan termin berikutnya.',
                'is_pinned' => false,
                'published_at' => '2026-12-16',
                'expires_at' => '2026-12-31',
            ],
            [
                'number' => 'NO. 399/LPPM/XII/2026',
                'title' => 'Pembukaan Pengajuan Insentif Publikasi Jurnal Bereputasi Q1/Q2',
                'body' => 'Klaim insentif artikel terbit semester genap dapat diajukan secara daring. Pemohon melampirkan bukti publikasi, tautan DOI, dan keterangan kepakaran jurnal. Verifikasi dilakukan oleh tim publikasi LPPM.',
                'is_pinned' => false,
                'published_at' => '2026-12-09',
                'expires_at' => '2027-01-31',
            ],
            [
                'number' => 'NO. 391/LPPM/XI/2026',
                'title' => 'Pembaruan Pedoman Etik Penelitian Subjek Manusia & Hewan',
                'body' => 'Protokol pengajuan ethical clearance kini terintegrasi dengan modul proposal. Peneliti wajib mengunggah persetujuan etik sebelum pelaksanaan pengambilan data di lapangan.',
                'is_pinned' => false,
                'published_at' => '2026-11-28',
                'expires_at' => '2027-06-30',
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::updateOrCreate(
                ['title' => $announcement['title']],
                $announcement
            );
        }
    }
}
