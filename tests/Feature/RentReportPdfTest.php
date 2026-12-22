<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\RentReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentReportPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_laporan_bisa_diunduh_sebagai_pdf(): void // AC-07.1
    {
        $report = RentReport::factory()->for(Property::factory()->state(['name' => 'Griya Bintaro']))->create(['period_month' => '2026-12']);

        $this->get("/reports/{$report->id}/pdf")->assertRedirect('/login');

        $response = $this->actingAs(User::factory()->manager()->create())->get("/reports/{$report->id}/pdf")
            ->assertOk()
            ->assertDownload('laporan-sewa-griya-bintaro-2026-12.pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_isi_pdf_dan_keterangan_draft(): void // AC-07.1, AC-07.2
    {
        $final = RentReport::factory()->create();
        $draft = RentReport::factory()->draft()->create();

        $this->view('reports.pdf', ['report' => $final])
            ->assertSee(['Rp 60.000.000', 'Rp 4.000.000', '75%'])
            ->assertDontSee('belum final');
        $this->view('reports.pdf', ['report' => $draft])->assertSee('belum final');
    }
}
