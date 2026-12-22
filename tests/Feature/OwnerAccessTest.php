<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\RentReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnerAccessTest extends TestCase
{
    use RefreshDatabase;

    private RentReport $own;

    private RentReport $ownDraft;

    private RentReport $other;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->travelTo('2026-12-22 10:00:00');

        $owner = User::factory()->owner()->create();
        $property = Property::factory()->create(['name' => 'Griya Milik Saya', 'owner_id' => $owner->id]);

        $this->own = RentReport::factory()->for($property)->create(['period_month' => '2026-11', 'rent_collected' => 11_000_000]);
        $this->ownDraft = RentReport::factory()->for($property)->draft()->create(['period_month' => '2026-12']);
        $this->other = RentReport::factory()
            ->for(Property::factory()->state(['name' => 'Kos Orang Lain']))
            ->create(['period_month' => '2026-11']);

        $this->actingAs($owner);
    }

    public function test_daftar_dan_dashboard_hanya_berisi_laporan_final_miliknya(): void // AC-08.1
    {
        $reports = $this->get('/reports')->assertOk()->assertDontSee('Kos Orang Lain')->viewData('reports');
        $this->assertSame([$this->own->id], $reports->pluck('id')->all());

        $this->get('/dashboard')->assertOk()
            ->assertSee('Griya Milik Saya')
            ->assertDontSee('Kos Orang Lain')
            ->assertViewHas('rentCollected', 11_000_000);
    }

    public function test_url_langsung_ke_laporan_lain_atau_draft_ditolak(): void // AC-08.2
    {
        $this->get("/reports/{$this->own->id}")->assertOk();
        $this->get("/reports/{$this->own->id}/pdf")->assertOk();

        foreach ([$this->other, $this->ownDraft] as $report) {
            $this->get("/reports/{$report->id}")->assertForbidden();
            $this->get("/reports/{$report->id}/pdf")->assertForbidden();
        }
    }

    public function test_pemilik_tidak_bisa_mengubah_data(): void // AC-08.3
    {
        $this->get('/reports/create')->assertForbidden();
        $this->post('/reports', [])->assertForbidden();
        $this->put("/reports/{$this->own->id}", [])->assertForbidden();
        $this->delete("/reports/{$this->own->id}")->assertForbidden();

        $this->assertDatabaseCount('rent_reports', 3);
    }
}
