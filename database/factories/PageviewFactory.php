<?php

namespace Database\Factories;

use App\Models\Animal;
use App\Models\Pageview;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pageview>
 */
class PageviewFactory extends Factory
{
    protected $model = Pageview::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'page' => Pageview::PageAnimal,
            'animal_id' => Animal::factory(),
            'group_id' => function (array $attributes): int {
                return (int) Animal::query()->findOrFail($attributes['animal_id'])->group_id;
            },
            'viewed_at' => now(),
        ];
    }
}
