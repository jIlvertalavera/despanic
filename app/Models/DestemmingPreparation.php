<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DestemmingPreparation extends Model
{
    use HasFactory;

    protected $table = 'destemming_preparations';

    protected $fillable = [
        'wet_date',
        'bag_quantity',
        'pound_entry',
        'pilon_id',
    ];

    protected function casts(): array
    {
        return [
            'wet_date'     => 'date',
            'bag_quantity' => 'integer',
            'pound_entry'  => 'decimal:2',
        ];
    }

    public function pilon(): BelongsTo
    {
        return $this->belongsTo(Pilon::class, 'pilon_id');
    }

    public function destemmingDeliveries(): HasMany
    {
        return $this->hasMany(DestemmingDelivery::class, 'destemming_preparation_id');
    }
}
