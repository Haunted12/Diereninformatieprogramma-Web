<?php

namespace App\Models;

use Database\Factories\PageviewFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pageview extends Model
{
    public const PageGroup = 'Ras-pagina';

    public const PageAnimal = 'Dier-pagina';

    /** @use HasFactory<PageviewFactory> */
    use HasFactory;

    protected $fillable = [
        'page',
        'group_id',
        'animal_id',
        'viewed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'viewed_at' => 'datetime',
        ];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Groups::class, 'group_id');
    }

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }
}
