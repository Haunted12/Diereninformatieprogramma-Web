<?php

namespace Database\Factories;

use App\Models\Groups;
use App\Models\Photo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Photo>
 */
class PhotoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'animal_id' => null,
            'group_id' => Groups::factory(),
            'photo_path' => 'photos/'.fake()->uuid().'.jpg',
        ];
    }
}
