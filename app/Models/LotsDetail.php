<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LotsDetail extends Model
{
    use HasFactory;

    protected $table = 'lots_details';

    protected $fillable = [
        'cut_number',
        'pounds',
        'quality',
        'lots_reception_id',
    ];

    protected function casts(): array
    {
        return [
            'pounds' => 'decimal:2',
        ];
    }

    public function lotsReception(): BelongsTo
    {
        return $this->belongsTo(LotsReception::class, 'lots_reception_id');
    }
}
