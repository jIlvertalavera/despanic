<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DestemmingDelivery extends Model
{
    use HasFactory;

    protected $table = 'destemming_deliveries';

    protected $fillable = [
        'delivery_date',
        'bags_delivered',
        'destemming_preparation_id',
        'pilon_id',
    ];

    protected function casts(): array
    {
        return [
            'delivery_date'  => 'date',
            'bags_delivered' => 'integer',
        ];
    }

    public function destemmingPreparation(): BelongsTo
    {
        return $this->belongsTo(DestemmingPreparation::class, 'destemming_preparation_id');
    }

    public function pilon(): BelongsTo
    {
        return $this->belongsTo(Pilon::class, 'pilon_id');
    }

    public function detailedDestemmings(): HasMany
    {
        return $this->hasMany(DetailedDestemming::class, 'destemming_delivery_id');
    }
}
