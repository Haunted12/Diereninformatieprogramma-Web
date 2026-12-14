<?php

namespace Database\Seeders;

use App\Models\Animal;
use App\Models\Groups;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    /**
     * Seed the animal groups and the animals that belong to them.
     */
    public function run(): void
    {
        foreach ($this->groups() as $groupData) {
            $animals = $groupData['animals'];
            unset($groupData['animals']);

            $group = Groups::query()->updateOrCreate(
                ['name' => $groupData['name']],
                $groupData,
            );

            foreach ($animals as $animalData) {
                Animal::query()->updateOrCreate(
                    [
                        'group_id' => $group->id,
                        'name' => $animalData['name'],
                    ],
                    $animalData,
                );
            }
        }
    }

    /**
     * @return array<int, array{
     *     name: string,
     *     photo_path: string,
     *     intro: string,
     *     food: string,
     *     origin: string,
     *     litter_size: int,
     *     child_friendly: int,
     *     endangered: int,
     *     adult_from: int,
     *     life_expectancy: int,
     *     feeding: bool,
     *     entrance: bool,
     *     petting: bool,
     *     animals: array<int, array{
     *         name: string,
     *         photo_path: string,
     *         number: int,
     *         description: string
     *     }>
     * }>
     */
    private function groups(): array
    {
        return [
            [
                'name' => 'Border Collie',
                'photo_path' => 'photos/Daggoe.png',
                'intro' => 'De Border Collie is een slimme herdershond uit de grensstreek van Schotland en Engeland. Het ras is energiek en heel goed in het hoeden van schapen. Deze hond heeft elke dag veel beweging en een taak nodig.',
                'food' => 'Brokken en vlees',
                'origin' => 'Schotland en Engeland',
                'litter_size' => 6,
                'child_friendly' => 80,
                'endangered' => 0,
                'adult_from' => 2,
                'life_expectancy' => 13,
                'feeding' => false,
                'entrance' => false,
                'petting' => true,
                'animals' => [
                    [
                        'name' => 'Max',
                        'photo_path' => 'photos/Max.png',
                        'number' => 1,
                        'description' => 'Dit is Max.',
                    ],
                ],
            ],
            [
                'name' => 'Katten',
                'photo_path' => 'photos/FinnieEnHolly.png',
                'intro' => 'De kat is een zelfstandig huisdier dat graag jaagt en veel slaapt. Katten verzorgen hun vacht zelf en zijn nieuwsgierig. Ze houden van een rustige plek en aandacht op hun eigen tempo.',
                'food' => 'Brokken en vlees',
                'origin' => 'Midden-Oosten',
                'litter_size' => 4,
                'child_friendly' => 70,
                'endangered' => 0,
                'adult_from' => 1,
                'life_expectancy' => 15,
                'feeding' => false,
                'entrance' => false,
                'petting' => true,
                'animals' => [
                    [
                        'name' => 'Finnie',
                        'photo_path' => 'photos/Finnie.png',
                        'number' => 1,
                        'description' => 'Dit is Finnie.',
                    ],
                    [
                        'name' => 'Holly',
                        'photo_path' => 'photos/Holly.png',
                        'number' => 2,
                        'description' => 'Dit is Holly.',
                    ],
                ],
            ],
        ];
    }
}
