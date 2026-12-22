<?php

namespace Tests\Feature;

use App\Models\Grant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminGrantsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'admin.name' => 'Admin Pengujian',
            'admin.email' => 'admin-test@lppm.local',
            'admin.password' => 'sandi-uji-admin-123',
        ]);

        $this->seed();

        $this->admin = User::query()->where('email', 'admin-test@lppm.local')->firstOrFail();
    }

    public function test_public_routes_remain_accessible_without_login(): void
    {
        $this->get('/')->assertOk();
        $this->get('/hibah/hibah-riset-unggulan-perguruan-tinggi')->assertOk();
    }

    public function test_seeder_creates_admin_account_from_config(): void
    {
        $this->assertTrue($this->admin->isAdmin());
        $this->assertSame('Admin Pengujian', $this->admin->name);
    }

    public function test_guests_are_redirected_from_admin_routes_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/admin/grants')->assertRedirect(route('login'));
        $this->get('/admin/grants/create')->assertRedirect(route('login'));
    }

    public function test_non_admin_users_are_forbidden_from_admin_routes(): void
    {
        $regularUser = User::factory()->create(['role' => User::ROLE_USER]);

        $this->actingAs($regularUser)->get('/admin')->assertForbidden();
        $this->actingAs($regularUser)->get('/admin/grants')->assertForbidden();
    }

    public function test_admin_can_login_and_logout(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Masuk Admin LPPM');

        $this->post('/admin/login', [
            'email' => 'admin-test@lppm.local',
            'password' => 'sandi-uji-admin-123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($this->admin);

        $this->post('/admin/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_non_admin_and_invalid_credentials_cannot_login(): void
    {
        User::factory()->create([
            'email' => 'biasa@lppm.local',
            'password' => 'sandi-biasa-123',
            'role' => User::ROLE_USER,
        ]);

        $this->post('/admin/login', [
            'email' => 'biasa@lppm.local',
            'password' => 'sandi-biasa-123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post('/admin/login', [
            'email' => 'admin-test@lppm.local',
            'password' => 'salah-total',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_dashboard_shows_statistics(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin');

        $response->assertOk();
        $response->assertSee('Dashboard Admin');
        $response->assertSee('Total Skema');
        $response->assertSee('Status Buka');
        $response->assertSee('Dalam Review');
        $response->assertSee('Ditutup');
        $response->assertSee('Berita');
        $response->assertSee('Pengumuman');

        $response->assertViewHas('stats', function (array $stats) {
            return $stats['total'] === 6
                && $stats['open'] === 3
                && $stats['review'] === 2
                && $stats['closed'] === 1
                && $stats['posts'] === 2
                && $stats['announcements'] === 4;
        });
    }

    public function test_admin_grants_index_lists_grants(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/grants');

        $response->assertOk();
        $response->assertSee('Daftar Skema Hibah');
        $response->assertSee('Hibah Riset Unggulan Perguruan Tinggi');
        $response->assertSee('Program Kemitraan Masyarakat &amp; UMKM', false);
        $response->assertSee('KKN Tematik Ketahanan Pangan &amp; Lingkungan', false);
        $response->assertSee('adminGrantsFilter', false);
    }

    public function test_admin_grants_index_filters_and_searches(): void
    {
        $byScheme = $this->actingAs($this->admin)->get('/admin/grants?scheme_type=kolaborasi');
        $byScheme->assertOk();
        $byScheme->assertSee('Hibah Konsorsium Riset Industri Nasional');
        $byScheme->assertSee('Kolaborasi Riset Internasional ASEAN');
        $byScheme->assertDontSee('Hibah Riset Unggulan Perguruan Tinggi');

        $byFunding = $this->actingAs($this->admin)->get('/admin/grants?funding_source=mitra');
        $byFunding->assertOk();
        $byFunding->assertSee('Hibah Konsorsium Riset Industri Nasional');
        $byFunding->assertDontSee('Program Kemitraan Masyarakat &amp; UMKM', false);

        $byStatus = $this->actingAs($this->admin)->get('/admin/grants?status=closed');
        $byStatus->assertOk();
        $byStatus->assertSee('KKN Tematik Ketahanan Pangan &amp; Lingkungan', false);
        $byStatus->assertDontSee('Hibah Riset Unggulan Perguruan Tinggi');

        $bySearch = $this->actingAs($this->admin)->get('/admin/grants?search=HIB-KRIN-2027');
        $bySearch->assertOk();
        $bySearch->assertSee('Hibah Konsorsium Riset Industri Nasional');
        $bySearch->assertDontSee('Riset Dasar Dosen Pemula');
    }

    public function test_admin_can_create_a_grant(): void
    {
        $this->actingAs($this->admin)->get('/admin/grants/create')
            ->assertOk()
            ->assertSee('Tambah Skema Hibah');

        $response = $this->actingAs($this->admin)->post('/admin/grants', $this->validPayload([
            'slug' => 'hibah-baru-2027',
            'code' => 'HIB-BARU-2027',
            'title' => 'Hibah Baru Tahun 2027',
        ]));

        $response->assertRedirect(route('admin.grants.index'));
        $response->assertSessionHas('success');

        $grant = Grant::query()->where('slug', 'hibah-baru-2027')->firstOrFail();
        $this->assertSame('Hibah Baru Tahun 2027', $grant->title);
        $this->assertSame('penelitian', $grant->scheme_type);
        $this->assertSame('internal', $grant->funding_source);
        $this->assertSame('open', $grant->status);
        $this->assertSame(50000000, $grant->budget_max);
        $this->assertCount(2, $grant->eligibility);
        $this->assertSame('Syarat pertama', $grant->eligibility[0]['title']);
    }

    public function test_store_grant_validation_rejects_invalid_input(): void
    {
        $payload = $this->validPayload();

        $this->actingAs($this->admin)->post('/admin/grants', array_merge($payload, [
            'open_date' => '2027-03-10',
            'close_date' => '2027-03-09',
        ]))->assertSessionHasErrors('close_date');

        $this->actingAs($this->admin)->post('/admin/grants', array_merge($payload, [
            'scheme_type' => 'tidak-valid',
            'funding_source' => 'tidak-valid',
            'status' => 'tidak-valid',
        ]))->assertSessionHasErrors(['scheme_type', 'funding_source', 'status']);

        $this->actingAs($this->admin)->post('/admin/grants', array_merge($payload, [
            'slug' => 'hibah-riset-unggulan-perguruan-tinggi',
        ]))->assertSessionHasErrors('slug');

        $this->assertDatabaseMissing('grants', ['slug' => 'slug-uji-baru']);
    }

    public function test_admin_can_update_a_grant_and_reuse_its_own_slug(): void
    {
        $grant = Grant::query()->where('slug', 'riset-dasar-dosen-pemula')->firstOrFail();

        $this->actingAs($this->admin)->get("/admin/grants/{$grant->id}/edit")
            ->assertOk()
            ->assertSee('Edit Skema Hibah');

        $response = $this->actingAs($this->admin)->put("/admin/grants/{$grant->id}", $this->validPayload([
            'slug' => $grant->slug,
            'code' => $grant->code,
            'title' => 'Riset Dasar Dosen Pemula (Diperbarui)',
            'status' => 'open',
        ]));

        $response->assertRedirect(route('admin.grants.index'));
        $response->assertSessionHas('success');

        $grant->refresh();

        $this->assertSame('Riset Dasar Dosen Pemula (Diperbarui)', $grant->title);
        $this->assertSame('open', $grant->status);
    }

    public function test_update_rejects_duplicate_slug_from_another_grant(): void
    {
        $grant = Grant::query()->where('slug', 'riset-dasar-dosen-pemula')->firstOrFail();

        $this->actingAs($this->admin)
            ->put("/admin/grants/{$grant->id}", $this->validPayload([
                'slug' => 'hibah-riset-unggulan-perguruan-tinggi',
            ]))
            ->assertSessionHasErrors('slug');

        $this->assertSame('riset-dasar-dosen-pemula', $grant->fresh()->slug);
    }

    public function test_admin_can_delete_a_grant(): void
    {
        $grant = Grant::query()->where('slug', 'riset-dasar-dosen-pemula')->firstOrFail();

        $response = $this->actingAs($this->admin)->delete("/admin/grants/{$grant->id}");

        $response->assertRedirect(route('admin.grants.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('grants', ['id' => $grant->id]);
        $this->assertSame(5, Grant::query()->count());
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'slug' => 'slug-uji-baru',
            'code' => 'HIB-UJI-2027',
            'title' => 'Hibah Pengujian',
            'scheme_type' => 'penelitian',
            'funding_source' => 'internal',
            'budget_max' => 50000000,
            'open_date' => '2027-03-01',
            'close_date' => '2027-03-31',
            'status' => 'open',
            'summary' => 'Ringkasan hibah pengujian.',
            'card_summary' => 'Ringkasan kartu pengujian.',
            'eligibility_text' => "Syarat pertama | Deskripsi syarat pertama.\nSyarat kedua | Deskripsi syarat kedua.",
            'document_url' => '#dokumen-panduan',
            'duration_months' => 12,
            'quota' => '10 Judul',
        ], $overrides);
    }
}
