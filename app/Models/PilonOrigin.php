<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PilonOrigin extends Model
{
    use HasFactory;

    protected $table = 'pilon_origins';

    protected $fillable = [
        'pounds_contributed',
        'lots_reception_id',
        'pilon_id',
    ];

    protected function casts(): array
    {
        return [
            'pounds_contributed' => 'decimal:2',
        ];
    }

    public function lotsReception(): BelongsTo
    {
        return $this->belongsTo(LotsReception::class, 'lots_reception_id');
    }

    public function pilon(): BelongsTo
    {
        return $this->belongsTo(Pilon::class, 'pilon_id');
    }
}
