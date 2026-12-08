<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LotsReception extends Model
{
    use HasFactory;

    protected $table = 'lots_receptions';

    protected $fillable = [
        'producer',
        'origin',
        'date',
        'pounds_received',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'date'            => 'date',
            'pounds_received' => 'decimal:2',
        ];
    }

    public function lotsDetails(): HasMany
    {
        return $this->hasMany(LotsDetail::class, 'lots_reception_id');
    }

    public function pilonOrigins(): HasMany
    {
        return $this->hasMany(PilonOrigin::class, 'lots_reception_id');
    }
}
