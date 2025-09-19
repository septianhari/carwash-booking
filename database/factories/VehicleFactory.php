<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vehicle>
 */
class VehicleFactory extends Factory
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
            'user_id' => \App\Models\User::factory(),
            'brand'   => fake()->randomElement(['Toyota','Honda','Daihatsu','Suzuki']),
            'model'   => fake()->randomElement(['Avanza','Brio','Xenia','Ertiga']),
            'plate_no'=> 'B '.fake()->numberBetween(1000,9999).' '.fake()->randomElement(['AA','CD','EF']),
            'color'   => fake()->safeColorName(),
        ];
    }
}
