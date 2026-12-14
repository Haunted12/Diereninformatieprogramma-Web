<?php

namespace Database\Factories;

use App\Models\Animal;
use App\Models\Photo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Photo>
 */
class PhotoFactory extends Factory
{
    protected $model = Photo::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'animal_id' => Animal::factory(),
            'group_id' => null,
            'photo_path' => 'photos/'.fake()->uuid().'.jpg',
        ];
    }
}
