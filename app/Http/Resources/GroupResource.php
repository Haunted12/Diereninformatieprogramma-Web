<?php

namespace App\Http\Resources;

use App\Models\Groups;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Groups
 */
class GroupResource extends JsonResource
{
    use ResolvesPhotoUrl;

    /**
     * @return array{
     *     id: int,
     *     name: string,
     *     photo_url: string|null,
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
     *     updated_at: string|null,
     *     animals: mixed,
     *     photos: mixed
     * }
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'photo_url' => $this->photoUrl($this->photo_path),
            'intro' => $this->intro,
            'food' => $this->food,
            'origin' => $this->origin,
            'litter_size' => $this->litter_size,
            'child_friendly' => $this->child_friendly,
            'endangered' => $this->endangered,
            'adult_from' => $this->adult_from,
            'life_expectancy' => $this->life_expectancy,
            'feeding' => $this->feeding,
            'entrance' => $this->entrance,
            'petting' => $this->petting,
            'updated_at' => $this->updated_at?->toISOString(),
            'animals' => AnimalResource::collection($this->whenLoaded('animals')),
            'photos' => PhotoResource::collection($this->whenLoaded('photos')),
        ];
    }
}
