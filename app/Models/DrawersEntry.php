<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DrawersEntry extends Model
{
    use HasFactory;

    protected $table = 'drawers_entries';

    protected $fillable = [
        'number',
        'weight_humedity',
        'date_registration',
        'control_oven',
        'date_cycle',
        'start_time',
        'scheduled_hours',
        'average_temperature',
        'observations',
        'tobacco_classes_id',
        'drying_reception_id',
    ];

    protected function casts(): array
    {
        return [
            'weight_humedity'     => 'decimal:2',
            'date_registration'   => 'date',
            'date_cycle'          => 'date',
            'scheduled_hours'     => 'decimal:2',
            'average_temperature' => 'decimal:2',
        ];
    }

    public function tobaccoClass(): BelongsTo
    {
        return $this->belongsTo(TobaccoClass::class, 'tobacco_classes_id');
    }

    public function dryingReception(): BelongsTo
    {
        return $this->belongsTo(DryingReception::class, 'drying_reception_id');
    }
}
