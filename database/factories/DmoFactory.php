<?php

namespace Database\Factories;

use App\Models\Dmo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Dmo>
 */
class DmoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company(),
            'entity_type' => fake()->randomElement([
                'DMO',
                'Secretaria de Turismo',
                'Municipio',
                'Region turistica',
                'Autoridad territorial',
            ]),
            'contact_email' => fake()->companyEmail(),
            'contact_phone' => fake()->phoneNumber(),
            'website' => fake()->url(),
            'primary_color' => '#0A2E68',
            'secondary_color' => '#C98506',
            'title_color' => '#FFFFFF',
            'icon_path' => null,
            'description' => fake()->sentence(),
        ];
    }
}
