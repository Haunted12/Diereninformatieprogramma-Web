<?php

namespace App\Http\Resources;

use App\Models\Animal;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Animal
 */
class AnimalResource extends JsonResource
{
    use ResolvesPhotoUrl;

    /**
     * @return array{
     *     id: int,
     *     group_id: int,
     *     name: string,
     *     number: int,
     *     photo_url: string|null,
     *     description: string,
     *     mother_id: int|null,
     *     end_date: string|null,
     *     updated_at: string|null,
     *     photos: mixed
     * }
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'group_id' => $this->group_id,
            'name' => $this->name,
            'number' => $this->number,
            'photo_url' => $this->photoUrl($this->photo_path),
            'description' => $this->description,
            'mother_id' => $this->mother_id,
            'end_date' => $this->end_date?->toDateString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'photos' => PhotoResource::collection($this->whenLoaded('photos')),
        ];
    }
}
