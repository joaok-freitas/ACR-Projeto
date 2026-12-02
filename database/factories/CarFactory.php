<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\Vclass;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'make' => fake()->company(),
            'model' => fake()->word(),
            'year' => fake()->numberBetween(2005, 2026),
            'color' => fake()->safeColorName(),
            'image' => fake()->imageUrl(),
            'license_plate' => strtoupper(fake()->unique()->bothify('??##??')),
            'price_per_day' => fake()->randomFloat(2, 30, 250),
            'vclass_id' => Vclass::factory(),
        ];
    }
}
