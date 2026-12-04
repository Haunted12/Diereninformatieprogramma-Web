<?php

namespace Database\Factories;

use App\Models\Groups;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Groups>
 */
class GroupsFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'photo_path' => 'photos/'.fake()->uuid().'.png',
            'intro' => fake()->sentence(),
            'food' => fake()->word(),
            'origin' => fake()->country(),
            'litter_size' => fake()->numberBetween(1, 8),
            'child_friendly' => fake()->numberBetween(0, 100),
            'endangered' => fake()->numberBetween(0, 100),
            'adult_from' => fake()->numberBetween(1, 10),
            'life_expectancy' => fake()->numberBetween(5, 40),
            'feeding' => false,
            'entrance' => false,
            'petting' => false,
        ];
    }
}
