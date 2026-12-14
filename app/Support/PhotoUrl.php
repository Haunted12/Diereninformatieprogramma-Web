<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class PhotoUrl
{
    public static function for(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (is_file(public_path($path))) {
            return url('/'.ltrim($path, '/'));
        }

        return Storage::disk('public')->url($path);
    }
}
