<?php

namespace Database\Factories;

use App\Enums\ReportStatus;
use App\Models\Property;
use App\Models\RentReport;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RentReport>
 */
class RentReportFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'property_id' => Property::factory(),
            'user_id' => User::factory(),
            'period_month' => now()->format('Y-m'),
            'occupied_units' => 15,
            'rent_collected' => 60_000_000,
            'rent_outstanding' => 4_000_000,
            'status' => ReportStatus::Final,
            'notes' => null,
        ];
    }

    public function draft(): static
    {
        return $this->state(['status' => ReportStatus::Draft]);
    }
}
