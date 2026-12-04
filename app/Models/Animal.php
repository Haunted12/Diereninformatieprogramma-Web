<?php

namespace App\Models;

use Database\Factories\AnimalFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Animal extends Model
{
    /** @use HasFactory<AnimalFactory> */
    use HasFactory;

    protected $table = 'animal';

    protected $fillable = [
        'group_id',
        'name',
        'photo_path',
        'number',
        'description',
        'mother_id',
        'end_date',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'number' => 'integer',
            'end_date' => 'date',
        ];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Groups::class, 'group_id');
    }

    public function mother(): BelongsTo
    {
        return $this->belongsTo(self::class, 'mother_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }
}
