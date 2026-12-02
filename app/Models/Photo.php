<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    protected $fillable = [
        'animal_id',
        'group_id',
        'photo_path',
    ];
}
