<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BaleComposition extends Model
{
    use HasFactory;

    protected $table = 'bale_compositions';

    protected $fillable = [
        'pounds_contributed',
        'remant',
        'drying_reception_id',
        'bale_drying_id',
    ];

    protected function casts(): array
    {
        return [
            'pounds_contributed' => 'decimal:2',
            'remant'             => 'decimal:2',
        ];
    }

    public function dryingReception(): BelongsTo
    {
        return $this->belongsTo(DryingReception::class, 'drying_reception_id');
    }

    public function baleDrying(): BelongsTo
    {
        return $this->belongsTo(BaleDrying::class, 'bale_drying_id');
    }
}
