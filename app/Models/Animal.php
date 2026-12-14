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

    public function offspring(): HasMany
    {
        return $this->hasMany(self::class, 'mother_id');
    }

    public function isAlive(): bool
    {
        return $this->end_date === null;
    }

    /**
     * Message shown when the chosen mother is the animal itself, belongs to
     * another group, or would loop the family tree.
     */
    public static function motherAssignmentMessage(?int $motherId, int $groupId, ?int $animalId): ?string
    {
        if ($motherId === null) {
            return null;
        }

        if ($animalId !== null && $motherId === $animalId) {
            return 'Een dier kan niet zijn eigen moeder zijn.';
        }

        $mother = self::query()->find($motherId);

        if ($mother === null || $mother->group_id !== $groupId) {
            return 'Deze koppeling maakt een cirkel in de stamboom.';
        }

        if ($animalId !== null && self::motherCreatesCycle($motherId, $animalId)) {
            return 'Deze koppeling maakt een cirkel in de stamboom.';
        }

        return null;
    }

    private static function motherCreatesCycle(int $motherId, int $animalId): bool
    {
        $current = $motherId;
        $seen = [];

        while (true) {
            if ($current === $animalId || isset($seen[$current])) {
                return true;
            }

            $seen[$current] = true;

            $next = self::query()->whereKey($current)->value('mother_id');

            if ($next === null) {
                return false;
            }

            $current = (int) $next;
        }
    }
}
