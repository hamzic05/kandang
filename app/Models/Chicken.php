<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Chicken extends Model
{
    public const STATUS = ['aktif', 'mati', 'dijual', 'afkir'];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'tag_code',
        'flock_id',
        'current_zone_id',
        'birth_date',
        'arrival_date',
        'exit_date',
        'status',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'arrival_date' => 'date',
            'exit_date' => 'date',
        ];
    }

    public function flock(): BelongsTo
    {
        return $this->belongsTo(Flock::class);
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(ZoneChicken::class, 'current_zone_id');
    }
}