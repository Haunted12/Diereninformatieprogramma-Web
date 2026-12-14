<?php

namespace App\Models;

use Database\Factories\GroupsFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Groups extends Model
{
    /** @use HasFactory<GroupsFactory> */
    use HasFactory;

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

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'litter_size' => 'integer',
            'child_friendly' => 'integer',
            'endangered' => 'integer',
            'adult_from' => 'integer',
            'life_expectancy' => 'integer',
            'feeding' => 'boolean',
            'entrance' => 'boolean',
            'petting' => 'boolean',
        ];
    }

    /**
     * The model is named Groups, so the foreign key must be set explicitly.
     */
    public function animals(): HasMany
    {
        return $this->hasMany(Animal::class, 'group_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class, 'group_id');
    }
}
