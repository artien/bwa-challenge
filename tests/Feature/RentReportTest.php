<?php

namespace Tests\Feature;

use App\Enums\ReportStatus;
use App\Models\Property;
use App\Models\RentReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RentReportTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Property $property;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->travelTo('2026-12-22 10:00:00');

        $this->admin = User::factory()->create();
        $this->property = Property::factory()->create(['total_units' => 20]);
    }

    /**
     * @param  array<string, mixed>  $changes
     * @return array<string, mixed>
     */
    private function payload(array $changes = []): array
    {
        return [
            'property_id' => $this->property->id,
            'period_month' => '2026-12',
            'occupied_units' => 18,
            'rent_collected' => 72_000_000,
            'rent_outstanding' => 0,
            'status' => 'draft',
            'notes' => 'Contoh catatan',
            ...$changes,
        ];
    }

    public function test_tamu_tidak_bisa_membuka_atau_mengubah_laporan(): void // AC-01.1
    {
        $report = RentReport::factory()->create();

        $this->get('/reports')->assertRedirect('/login');
        $this->get('/reports/create')->assertRedirect('/login');
        $this->get("/reports/{$report->id}")->assertRedirect('/login');
        $this->post('/reports', $this->payload())->assertRedirect('/login');
        $this->delete("/reports/{$report->id}")->assertRedirect('/login');

        $this->assertModelExists($report);
    }

    public function test_admin_bisa_menambah_laporan(): void // AC-02.1
    {
        $response = $this->actingAs($this->admin)->post('/reports', $this->payload());

        $report = RentReport::sole();
        $response->assertRedirect("/reports/{$report->id}")->assertSessionHas('success');
        $this->assertSame($this->admin->id, $report->user_id);
        $this->assertSame(72_000_000, $report->rent_collected);
        $this->assertSame(ReportStatus::Draft, $report->status);
    }

    public function test_form_tambah_memilih_draft_sebagai_awal(): void // AC-04.2
    {
        $this->actingAs($this->admin)->get('/reports/create')
            ->assertOk()
            ->assertSeeInOrder(['value="draft"', 'checked', 'value="final"'], false);
    }

    public function test_nominal_dengan_titik_ribuan_diterima(): void
    {
        $this->actingAs($this->admin)
            ->post('/reports', $this->payload(['rent_collected' => '72.500.000']))
            ->assertSessionHasNoErrors();

        $this->assertSame(72_500_000, RentReport::sole()->rent_collected);
    }

    /**
     * @return array<string, array{string, mixed}>
     */
    public static function invalidValues(): array
    {
        return [
            'properti kosong' => ['property_id', ''], // AC-02.2
            'properti tidak ada' => ['property_id', 9999],
            'bulan kosong' => ['period_month', ''], // AC-02.2
            'format bulan salah' => ['period_month', '2026-13'],
            'bulan depan' => ['period_month', '2027-01'], // AC-02.2
            'bulan berupa array' => ['period_month', ['2026-12']],
            'unit melebihi total' => ['occupied_units', 21], // AC-02.3
            'unit negatif' => ['occupied_units', -1], // AC-02.4
            'unit desimal' => ['occupied_units', '1.5'],
            'sewa negatif' => ['rent_collected', -1], // AC-02.4
            'sewa negatif bertitik' => ['rent_collected', '-1.000.000'],
            'sewa terlalu besar' => ['rent_collected', '99999999999999999999'],
            'tunggakan negatif' => ['rent_outstanding', -1], // AC-02.4
            'tunggakan bukan angka' => ['rent_outstanding', 'banyak'],
            'status tidak dikenal' => ['status', 'disetujui'], // AC-04.1
        ];
    }

    #[DataProvider('invalidValues')]
    public function test_isian_yang_salah_ditolak_saat_tambah_dan_ubah(string $field, mixed $value): void // AC-02.x, AC-03.3
    {
        $this->actingAs($this->admin);

        $this->post('/reports', $this->payload([$field => $value]))->assertSessionHasErrors($field);
        $this->assertDatabaseCount('rent_reports', 0);

        $report = RentReport::factory()->for($this->property)->create();
        $this->put("/reports/{$report->id}", $this->payload([$field => $value]))->assertSessionHasErrors($field);
        $this->assertSame(60_000_000, $report->fresh()->rent_collected);
    }

    public function test_semua_unit_terisi_diterima(): void // AC-02.3
    {
        $this->actingAs($this->admin)
            ->post('/reports', $this->payload(['occupied_units' => 20]))
            ->assertSessionHasNoErrors();
    }

    public function test_properti_dan_bulan_yang_sama_ditolak(): void // AC-02.5
    {
        RentReport::factory()->for($this->property)->create(['period_month' => '2026-12']);
        $this->actingAs($this->admin);

        $this->post('/reports', $this->payload())->assertSessionHasErrors('period_month');
        $this->post('/reports', $this->payload(['period_month' => '2026-11']))->assertSessionHasNoErrors();
    }

    public function test_isian_dan_pesan_tetap_tampil_setelah_ditolak(): void // AC-02.6
    {
        $this->actingAs($this->admin)
            ->from('/reports/create')
            ->followingRedirects()
            ->post('/reports', $this->payload(['occupied_units' => 25]))
            ->assertSee('Unit terisi melebihi total unit')
            ->assertSee('value="72000000"', false)
            ->assertSee('Contoh catatan');
    }

    public function test_daftar_dan_detail_menampilkan_isi_laporan(): void // AC-03.1, AC-03.2, AC-04.3
    {
        RentReport::factory()->for($this->property)->create(['period_month' => '2026-10']);
        $report = RentReport::factory()->for($this->property)->for($this->admin)->draft()
            ->create(['period_month' => '2026-11', 'notes' => 'Tiga kamar belum bayar']);
        $this->actingAs($this->admin);

        $this->get('/reports')->assertOk()
            ->assertSeeInOrder(['November 2026', '15/20', 'Rp 60.000.000', 'Rp 4.000.000', 'Draft', 'Oktober 2026', 'Final']);

        $this->get("/reports/{$report->id}")->assertOk()
            ->assertSee(['November 2026', 'Tiga kamar belum bayar', $this->admin->name, 'Terakhir diubah']);
    }

    public function test_admin_bisa_mengubah_laporan(): void // US-03
    {
        $report = RentReport::factory()->for($this->property)->draft()->create();
        $this->actingAs($this->admin)->get("/reports/{$report->id}/edit")->assertOk();

        $this->put("/reports/{$report->id}", $this->payload(['status' => 'final', 'rent_outstanding' => 500_000]))
            ->assertRedirect("/reports/{$report->id}");

        $report->refresh();
        $this->assertSame(ReportStatus::Final, $report->status);
        $this->assertSame(500_000, $report->rent_outstanding);
    }

    public function test_admin_bisa_menghapus_laporan(): void // AC-03.4
    {
        $report = RentReport::factory()->create();

        $this->actingAs($this->admin)->get("/reports/{$report->id}")->assertSee('Hapus laporan ini?');
        $this->delete("/reports/{$report->id}")->assertRedirect('/reports');

        $this->assertModelMissing($report);
    }

    public function test_manajer_hanya_bisa_melihat(): void // AC-03.5
    {
        $report = RentReport::factory()->for($this->property)->create();
        $this->actingAs(User::factory()->manager()->create());

        $this->get('/reports')->assertOk()->assertDontSee('Tambah laporan');
        $this->get("/reports/{$report->id}")->assertOk()->assertDontSee('Hapus laporan');
        $this->get('/reports/create')->assertForbidden();
        $this->post('/reports', $this->payload(['period_month' => '2026-11']))->assertForbidden();
        $this->get("/reports/{$report->id}/edit")->assertForbidden();
        $this->put("/reports/{$report->id}", $this->payload())->assertForbidden();
        $this->delete("/reports/{$report->id}")->assertForbidden();

        $this->assertModelExists($report);
    }

    public function test_daftar_bisa_disaring(): void // AC-06.1, AC-06.2
    {
        $other = Property::factory()->create();
        $match = RentReport::factory()->for($this->property)->draft()->create(['period_month' => '2026-12']);
        RentReport::factory()->for($this->property)->create(['period_month' => '2026-11']);
        RentReport::factory()->for($other)->create(['period_month' => '2026-12']);
        $this->actingAs($this->admin);

        $ids = fn (string $query) => $this->get("/reports?$query")->assertOk()->viewData('reports')->pluck('id')->all();

        $this->assertCount(2, $ids("property={$this->property->id}"));
        $this->assertCount(2, $ids('month=2026-12'));
        $this->assertSame([$match->id], $ids('status=draft'));
        $this->assertSame([$match->id], $ids("property={$this->property->id}&month=2026-12&status=draft"));
        $this->assertCount(3, $ids('month[]=2026-12&status=ngawur'));

        $this->get('/reports?month=2020-01')->assertSee('Tidak ada laporan yang cocok')->assertSee('hapus filter');
    }
}
