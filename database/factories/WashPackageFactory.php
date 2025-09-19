<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\WashPackage>
 */
class WashPackageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'name' => fake()->randomElement(['Express Wash','Premium Wash','Detailing']),
            'description' => fake()->sentence(),
            'price' => fake()->numberBetween(30000,150000),
            'duration_minutes' => fake()->randomElement([20,45,90]),
        ];
    }
}
