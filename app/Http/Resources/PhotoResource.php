<?php

namespace App\Http\Resources;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Photo
 */
class PhotoResource extends JsonResource
{
    use ResolvesPhotoUrl;

    /**
     * @return array{
     *     id: int,
     *     photo_url: string,
     *     animal_id: int|null,
     *     group_id: int|null
     * }
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'photo_url' => $this->photoUrl($this->photo_path),
            'animal_id' => $this->animal_id,
            'group_id' => $this->group_id,
        ];
    }
}
