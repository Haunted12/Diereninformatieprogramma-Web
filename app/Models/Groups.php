<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Groups extends Model
{
    protected $fillable = [
        'name',
        'photo_path',
        'intro',
        'food',
        'origin',
        'litter_size',
        'child_friendly',
        'endangered',
        'adult_from',
        'life_expectancy',
        'feeding',
        'entrance',
        'petting',
        ];
}
