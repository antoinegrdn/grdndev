<?php

namespace Database\Factories;

use App\Models\HealthRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

class HealthVaccinationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'health_record_id' => HealthRecord::factory(),
            'name'             => fake()->randomElement(['COVID-19', 'Grippe', 'Tétanos', 'Hépatite B', 'ROR']),
            'date'             => fake()->dateTimeBetween('-5 years', 'now')->format('Y-m-d'),
        ];
    }
}
