<?php

namespace App\Http\Resources;

use App\Support\PhotoUrl;

trait ResolvesPhotoUrl
{
    protected function photoUrl(?string $path): ?string
    {
        return PhotoUrl::for($path);
    }
}
