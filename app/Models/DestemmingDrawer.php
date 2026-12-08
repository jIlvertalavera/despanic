<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DestemmingDrawer extends Model
{
    use HasFactory;

    protected $table = 'destemming_drawers';

    protected $fillable = [
        'number',
        'pounds_tripe',
        'collection_date',
        'pilon_id',
        'tobacco_classes_id',
    ];

    protected function casts(): array
    {
        return [
            'pounds_tripe'    => 'decimal:2',
            'collection_date' => 'date',
        ];
    }

    public function pilon(): BelongsTo
    {
        return $this->belongsTo(Pilon::class, 'pilon_id');
    }

    public function tobaccoClass(): BelongsTo
    {
        return $this->belongsTo(TobaccoClass::class, 'tobacco_classes_id');
    }
}
