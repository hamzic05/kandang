<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Flock extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'breed',
        'start_date',
        'initial_population',
        'source',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'initial_population' => 'integer',
        ];
    }

    public function chickens(): HasMany
    {
        return $this->hasMany(Chicken::class);
    }

    public function activeChickens(): HasMany
    {
        return $this->chickens()->where('status', 'aktif');
    }
}