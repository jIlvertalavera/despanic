<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DryingClosure extends Model
{
    use HasFactory;

    protected $table = 'drying_closures';

    protected $fillable = [
        'extended_date',
        'pickup_date',
        'weight_gold',
        'weight_damp',
        'weight_dry',
        'loss_humedity',
        'percentage_loss',
        'bales_total',
        'weight_remnant',
        'hours_total',
        'final_status',
        'date_cloused',
        'drying_reception_id',
    ];

    protected function casts(): array
    {
        return [
            'extended_date'   => 'date',
            'pickup_date'     => 'date',
            'weight_gold'     => 'decimal:2',
            'weight_damp'     => 'decimal:2',
            'weight_dry'      => 'decimal:2',
            'loss_humedity'   => 'decimal:2',
            'percentage_loss' => 'decimal:2',
            'bales_total'     => 'integer',
            'weight_remnant'  => 'decimal:2',
            'hours_total'     => 'decimal:2',
            'date_cloused'    => 'date',
        ];
    }

    public function dryingReception(): BelongsTo
    {
        return $this->belongsTo(DryingReception::class, 'drying_reception_id');
    }
}
