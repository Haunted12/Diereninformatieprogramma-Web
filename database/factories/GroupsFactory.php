<?php

namespace Database\Factories;

use App\Models\Groups;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Groups>
 */
class GroupsFactory extends Factory
{
    protected $model = Groups::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'photo_path' => null,
            'intro' => fake()->sentence(),
            'food' => fake()->words(2, true),
            'origin' => fake()->country(),
            'litter_size' => fake()->numberBetween(1, 8),
            'child_friendly' => fake()->numberBetween(0, 100),
            'endangered' => fake()->numberBetween(0, 100),
            'adult_from' => fake()->numberBetween(1, 5),
            'life_expectancy' => fake()->numberBetween(5, 30),
            'feeding' => false,
            'entrance' => false,
            'petting' => false,
        ];
    }
}
