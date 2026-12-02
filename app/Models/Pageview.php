<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pageview extends Model
{
    protected $fillable = [
        'page',
        'group_id',
        'animal_id',
        'viewed_at',
    ];
}
