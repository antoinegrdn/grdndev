<?php

namespace Database\Factories;

use App\Models\Household;
use Illuminate\Database\Eloquent\Factories\Factory;

class HealthDoctorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'household_id'    => Household::factory(),
            'name'            => 'Dr ' . fake()->lastName(),
            'specialty'       => fake()->randomElement(['Médecin généraliste', 'Cardiologue', 'Dentiste', 'Pédiatre']),
            'phone'           => fake()->phoneNumber(),
            'is_family_doctor'=> false,
        ];
    }
}
