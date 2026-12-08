<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailedDestemming extends Model
{
    use HasFactory;

    protected $table = 'detailed_destemmings';

    protected $fillable = [
        'detailed_week',
        'days',
        'pounds_tripe',
        'pounds_sting',
        'registration_date',
        'destemming_delivery_id',
        'tobacco_classes_id',
    ];

    protected function casts(): array
    {
        return [
            'days'              => 'integer',
            'pounds_tripe'      => 'decimal:2',
            'pounds_sting'      => 'decimal:2',
            'registration_date' => 'date',
        ];
    }

    public function destemmingDelivery(): BelongsTo
    {
        return $this->belongsTo(DestemmingDelivery::class, 'destemming_delivery_id');
    }

    public function tobaccoClass(): BelongsTo
    {
        return $this->belongsTo(TobaccoClass::class, 'tobacco_classes_id');
    }
}
