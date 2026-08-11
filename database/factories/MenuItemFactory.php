<?php

namespace Database\Factories;

use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MenuItem>
 */
class MenuItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->sentence(2),
            'description' => fake()->sentence(),
            'price' => fake()->randomFloat(2, 5, 50),
            'category' => fake()->randomElement(['Entradas', 'Platos Fuertes', 'Postres']),
            'is_available' => true,
        ];
    }
}
