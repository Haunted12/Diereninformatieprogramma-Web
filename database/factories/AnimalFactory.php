<?php

namespace Database\Factories;

use App\Models\Animal;
use App\Models\Groups;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Animal>
 */
class AnimalFactory extends Factory
{
    protected $model = Animal::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'group_id' => Groups::factory(),
            'name' => fake()->firstName(),
            'photo_path' => null,
            'number' => fake()->numberBetween(1, 9999),
            'description' => fake()->sentence(),
            'mother_id' => null,
            'end_date' => null,
        ];
    }

    public function deceased(): static
    {
        return $this->state(fn (): array => [
            'end_date' => now()->subDay()->toDateString(),
        ]);
    }
}
