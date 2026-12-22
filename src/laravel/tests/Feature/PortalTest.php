<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Grant;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Support\Format;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_seeders_populate_all_public_tables(): void
    {
        $this->assertSame(6, Grant::count());
        $this->assertSame(2, Post::count());
        $this->assertSame(4, Announcement::count());
        $this->assertSame(4, StudyProgram::count());
        $this->assertSame(4, Facility::count());

        $grant = Grant::where('slug', 'hibah-riset-unggulan-perguruan-tinggi')->firstOrFail();
        $this->assertSame(150000000, $grant->budget_max);
        $this->assertSame('2027', $grant->periodYear());
        $this->assertIsArray($grant->eligibility);
        $this->assertIsArray($grant->documents);
        $this->assertIsArray($grant->timeline);
        $this->assertCount(5, $grant->eligibility);
    }

    public function test_home_page_renders_all_public_sections_and_grant_data(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Mendorong Riset Berdampak dan Pengabdian Berkelanjutan');
        $response->assertSee('Sambutan Ketua LPPM');
        $response->assertSee('Info Hibah Penelitian &amp; Pengabdian', false);
        $response->assertSee('Hibah Riset Unggulan Perguruan Tinggi');
        $response->assertSee('Program Kemitraan Masyarakat &amp; UMKM', false);
        $response->assertSee('Berita Terbaru');
        $response->assertSee('Pengumuman Penting');
        $response->assertSee('Visi &amp; Misi LPPM', false);
        $response->assertSee('Program Studi &amp; Pusat Riset', false);
        $response->assertSee('Fasilitas Riset &amp; Layanan LPPM', false);
        $response->assertSee('grantFilter');
        $response->assertSee('hibah-riset-unggulan-perguruan-tinggi');
    }

    public function test_home_page_filter_payload_contains_expected_values(): void
    {
        $response = $this->get('/');
        $response->assertOk();

        $response->assertSee('\u0022scheme\u0022:\u0022penelitian\u0022', false);
        $response->assertSee('\u0022funding\u0022:\u0022kemdiktisaintek\u0022', false);
        $response->assertSee('\u0022status\u0022:\u0022closed\u0022', false);
        $response->assertSee('\u0022period\u0022:\u00222027\u0022', false);
        $response->assertSee('\u0022period\u0022:\u00222026\u0022', false);

        $response->assertSee('Menampilkan 6 dari 6 skema');
        $response->assertSee('value="2027"', false);
        $response->assertSee('value="2026"', false);
    }

    public function test_grant_detail_renders_for_known_slug(): void
    {
        $response = $this->get('/hibah/hibah-riset-unggulan-perguruan-tinggi');

        $response->assertOk();
        $response->assertSee('Hibah Riset Unggulan Perguruan Tinggi');
        $response->assertSee('HIB-RUPT-2027');
        $response->assertSee('Rp 150.000.000');
        $response->assertSee('28 Feb 2027');
        $response->assertSee('12 Bulan');
        $response->assertSee('25 Judul');
        $response->assertSee('Syarat Kelayakan Pengusul');
        $response->assertSee('Dokumen Panduan &amp; Template', false);
        $response->assertSee('Timeline Pelaksanaan');
        $response->assertSee('Ajukan Proposal');
        $response->assertDontSee('Periode Ditutup');
    }

    public function test_closed_and_review_grant_detail_disables_apply_cta(): void
    {
        $closed = $this->get('/hibah/kkn-tematik-ketahanan-pangan-lingkungan');
        $closed->assertOk();
        $closed->assertSee('Periode Ditutup');
        $closed->assertSee('disabled', false);

        $review = $this->get('/hibah/riset-dasar-dosen-pemula');
        $review->assertOk();
        $review->assertSee('Sedang Dalam Review');
        $review->assertSee('disabled', false);
    }

    public function test_unknown_grant_slug_returns_friendly_404_view(): void
    {
        $response = $this->get('/hibah/tidak-ada');

        $response->assertNotFound();
        $response->assertSee('Skema hibah tidak ditemukan');
        $response->assertSee('Lihat Semua Hibah');
    }

    public function test_legacy_detail_hibah_query_redirects_to_slug_route(): void
    {
        $response = $this->get('/detail-hibah?slug=program-kemitraan-masyarakat-umkm');

        $response->assertRedirect('/hibah/program-kemitraan-masyarakat-umkm');

        $fallback = $this->get('/detail-hibah');
        $fallback->assertRedirect('/hibah/hibah-riset-unggulan-perguruan-tinggi');
    }

    public function test_berita_index_and_detail_pages(): void
    {
        $index = $this->get('/berita');
        $index->assertOk();
        $index->assertSee('Berita Terbaru LPPM');
        $index->assertSee('Tim Riset Energi Bersih Raih Paten Nasional Sistem Mikrogrid Surya');

        $detail = $this->get('/berita/tim-riset-energi-bersih-raih-paten-nasional');
        $detail->assertOk();
        $detail->assertSee('Tim Riset Energi Bersih Raih Paten Nasional Sistem Mikrogrid Surya');
        $detail->assertSee('Berita Lainnya');
        $detail->assertSee('Pendampingan 34 UMKM Kerajinan Tembus Pasar Ekspor Digital');

        $missing = $this->get('/berita/tidak-ada');
        $missing->assertNotFound();
        $missing->assertSee('Berita tidak ditemukan');
    }

    public function test_pengumuman_index_and_detail_pages(): void
    {
        $index = $this->get('/pengumuman');
        $index->assertOk();
        $index->assertSee('Pengumuman LPPM');
        $index->assertSee('Jadwal Klinik Penyusunan Proposal Hibah Kompetitif 2027');

        $announcement = Announcement::where('is_pinned', true)->firstOrFail();
        $detail = $this->get('/pengumuman/'.$announcement->id);
        $detail->assertOk();
        $detail->assertSee('Jadwal Klinik Penyusunan Proposal Hibah Kompetitif 2027');
        $detail->assertSee('Pengumuman Lainnya');
        $detail->assertSee('NO. 412/LPPM/XII/2026');

        $missing = $this->get('/pengumuman/99999');
        $missing->assertNotFound();
        $missing->assertSee('Pengumuman tidak ditemukan');
    }

    public function test_format_helper_formats_rupiah_and_indonesian_dates(): void
    {
        $this->assertSame('Rp 150.000.000', Format::rupiah(150000000));
        $this->assertSame('Rp 0', Format::rupiah(null));
        $this->assertSame('28 Feb 2027', Format::tanggal('2027-02-28'));
        $this->assertSame('5 Januari 2027', Format::tanggal('2027-01-05', true));
        $this->assertSame('-', Format::tanggal(null));
    }
}
