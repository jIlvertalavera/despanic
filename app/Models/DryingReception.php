<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DryingReception extends Model
{
    use HasFactory;

    protected $table = 'drying_receptions';

    protected $fillable = [
        'date_income',
        'weigth_gold',
        'weight_damp',
        'status',
        'destemming_clousure_id',
    ];

    protected function casts(): array
    {
        return [
            'date_income' => 'date',
            'weigth_gold' => 'decimal:2',
            'weight_damp' => 'decimal:2',
        ];
    }

    public function destemmingClousure(): BelongsTo
    {
        return $this->belongsTo(DestemmingClousure::class, 'destemming_clousure_id');
    }

    public function drawersEntries(): HasMany
    {
        return $this->hasMany(DrawersEntry::class, 'drying_reception_id');
    }

    public function ovenHornos(): HasMany
    {
        return $this->hasMany(OvenHorno::class, 'drying_reception_id');
    }

    public function exitDryings(): HasMany
    {
        return $this->hasMany(ExitDrying::class, 'drying_reception_id');
    }

    public function dryingClosures(): HasMany
    {
        return $this->hasMany(DryingClosure::class, 'drying_reception_id');
    }

    public function baleCompositions(): HasMany
    {
        return $this->hasMany(BaleComposition::class, 'drying_reception_id');
    }
}
