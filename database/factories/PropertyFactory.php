<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Properti '.fake()->unique()->numberBetween(1, 99999),
            'city' => fake()->city(),
            'total_units' => 20,
        ];
    }
}
