<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    protected $fillable = [
        'group_id',
        'name',
        'photo_path',
        'number',
        'description',
        'mother_id',
        'end_date',
    ];
}
