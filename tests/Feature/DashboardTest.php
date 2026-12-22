<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\RentReport;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->travelTo('2026-12-22 10:00:00');
    }

    private function report(Property $property, string $month, int $occupied, int $collected, int $outstanding, string $status = 'final'): RentReport
    {
        return RentReport::factory()->for($property)->create([
            'period_month' => $month,
            'occupied_units' => $occupied,
            'rent_collected' => $collected,
            'rent_outstanding' => $outstanding,
            'status' => $status,
        ]);
    }

    public function test_ringkasan_dihitung_untuk_satu_bulan(): void // AC-05.1 sampai AC-05.4
    {
        $griya = Property::factory()->create(['name' => 'Griya', 'total_units' => 20]);
        $kos = Property::factory()->create(['name' => 'Kos', 'total_units' => 36]);
        Property::factory()->create(['name' => 'Apartemen', 'total_units' => 16]);

        $this->report($griya, '2026-12', 18, 70_000_000, 4_000_000);
        $this->report($kos, '2026-12', 31, 40_000_000, 5_000_000, 'draft');
        $this->report($griya, '2026-11', 1, 1_000_000, 9_000_000);

        $this->actingAs(User::factory()->manager()->create())->get('/dashboard')
            ->assertOk()
            ->assertViewHas('rentCollected', 110_000_000)
            ->assertViewHas('rentOutstanding', 9_000_000)
            ->assertViewHas('draftCount', 1)
            ->assertViewHas('occupancyPercent', 88) // 49 dari 56 unit yang sudah dilaporkan
            ->assertSeeInOrder(['Ringkasan Desember 2026', '2 dari 3 properti', 'Rp 110.000.000', 'Griya', 'Kos', 'Apartemen', 'Belum ada laporan bulan ini']);

        $this->get('/dashboard?month=2026-11')->assertViewHas('rentOutstanding', 9_000_000)->assertViewHas('rentCollected', 1_000_000);
    }

    public function test_dashboard_kosong_dan_bulan_tidak_valid_tidak_error(): void // AC-05.5
    {
        $this->actingAs(User::factory()->create());

        $this->get('/dashboard')->assertOk()->assertViewHas('occupancyPercent', 0);
        $this->get('/dashboard?month=ngawur')->assertOk();
        $this->get('/dashboard?month[]=2026-12')->assertOk();
    }

    public function test_seeder_menyiapkan_data_demo_dan_aman_diulang(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame([20, 36, 16], Property::orderBy('id')->pluck('total_units')->all());
        $this->assertDatabaseCount('rent_reports', 8);
        $this->post('/login', ['email' => 'admin@teduh.test', 'password' => 'teduh-demo'])->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk()->assertSee('Griya Bintaro');
    }
}
