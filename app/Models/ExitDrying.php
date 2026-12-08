<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExitDrying extends Model
{
    use HasFactory;

    protected $table = 'exit_dryings';

    protected $fillable = [
        'weight_dry_exit',
        'humedity_weight_entry',
        'quantity_bale',
        'remnat_weight',
        'pickup_date',
        'drying_reception_id',
        'tobacco_classes_id',
    ];

    protected function casts(): array
    {
        return [
            'weight_dry_exit'       => 'decimal:2',
            'humedity_weight_entry' => 'decimal:2',
            'quantity_bale'         => 'integer',
            'remnat_weight'         => 'decimal:2',
            'pickup_date'           => 'date',
        ];
    }

    public function dryingReception(): BelongsTo
    {
        return $this->belongsTo(DryingReception::class, 'drying_reception_id');
    }

    public function tobaccoClass(): BelongsTo
    {
        return $this->belongsTo(TobaccoClass::class, 'tobacco_classes_id');
    }

    public function getMermaPorcentajeAttribute(): float
    {
        $entrada = (float) ($this->humedity_weight_entry ?? 0);
        $salida  = (float) ($this->weight_dry_exit ?? 0);

        if ($entrada <= 0) {
            return 0.0;
        }

        return round((($entrada - $salida) / $entrada) * 100, 1);
    }
}
