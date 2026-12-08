<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BaleDrying extends Model
{
    use HasFactory;

    protected $table = 'bale_dryings';

    protected $fillable = [
        'bale_code',
        'net_weight',
        'packaging_date',
        'tobacco_classes_id',
    ];

    protected function casts(): array
    {
        return [
            'net_weight'     => 'decimal:2',
            'packaging_date' => 'date',
        ];
    }

    public function tobaccoClass(): BelongsTo
    {
        return $this->belongsTo(TobaccoClass::class, 'tobacco_classes_id');
    }

    public function baleCompositions(): HasMany
    {
        return $this->hasMany(BaleComposition::class, 'bale_drying_id');
    }

    public function balePackagings(): HasMany
    {
        return $this->hasMany(BalePackaging::class, 'bale_drying_id');
    }
}
