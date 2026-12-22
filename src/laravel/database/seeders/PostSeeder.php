<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'slug' => 'tim-riset-energi-bersih-raih-paten-nasional',
                'title' => 'Tim Riset Energi Bersih Raih Paten Nasional Sistem Mikrogrid Surya',
                'excerpt' => 'Inovasi pengendali beban pintar hasil hibah unggulan siap diimplementasikan di wilayah pesisir.',
                'category' => 'Riset Energi',
                'cover_image' => 'images/berita-energi-bersih.jpg',
                'published_at' => '2026-12-18',
                'body' => "Tim peneliti energi bersih LPPM berhasil memperoleh paten nasional untuk sistem mikrogrid surya dengan pengendali beban pintar. Inovasi ini merupakan luaran dari Hibah Riset Unggulan Perguruan Tinggi yang dikembangkan bersama mitra laboratorium instrumentasi.\n\nPurwarupa yang diuji di kawasan pesisir mampu menstabilkan pasokan listrik dari panel surya dan baterai penyimpan secara otomatis. Pada kondisi beban puncak, pengendali pintar mendistribusikan energi ke perangkat prioritas sehingga mengurangi pemadaman bergilir.\n\nTahap berikutnya adalah uji lapangan diperluas bersama pemerintah daerah dan koperasi energi desa. LPPM membuka peluang kolaborasi bagi dosen dan mahasiswa yang ingin terlibat dalam diseminasi teknologi ini.",
            ],
            [
                'slug' => 'pendampingan-34-umkm-kerajinan-tembus-pasar-ekspor-digital',
                'title' => 'Pendampingan 34 UMKM Kerajinan Tembus Pasar Ekspor Digital',
                'excerpt' => 'Program pengabdian terpadu meningkatkan omzet mitra binaan melalui standardisasi kemasan ramah lingkungan.',
                'category' => 'Pengabdian',
                'cover_image' => 'images/berita-umkm.jpg',
                'published_at' => '2026-12-12',
                'body' => "Program pengabdian terpadu LPPM mendampingi 34 pelaku UMKM kerajinan untuk menembus pasar ekspor digital. Pendampingan mencakup standardisasi kemasan ramah lingkungan, penguatan merek, dan pengelolaan katalog daring.\n\nSelama enam bulan, tim pengabdian bersama mahasiswa membantu mitra menyusun standar produk, menghitung harga pokok penjualan, serta menyiapkan dokumentasi produk untuk platform perdagangan internasional. Pendekatan ini meningkatkan kesiapan mitra dalam memenuhi permintaan pembeli luar negeri.\n\nHasil pendampingan menunjukkan peningkatan omzet rata-rata mitra binaan dan terbentuknya kelompok usaha bersama yang saling memasok bahan baku. Program serupa akan diperluas ke kabupaten lain pada tahun anggaran berikutnya.",
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(['slug' => $post['slug']], $post);
        }
    }
}
