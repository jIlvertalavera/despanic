<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DestemmingClousure extends Model
{
    use HasFactory;

    protected $table = 'destemming_clousures';

    protected $fillable = [
        'peso_gold',
        'total_sting',
        'total_vein',
        'date_clousure',
        'pilon_id',
    ];

    protected function casts(): array
    {
        return [
            'peso_gold'     => 'decimal:2',
            'total_sting'   => 'decimal:2',
            'total_vein'    => 'decimal:2',
            'date_clousure' => 'date',
        ];
    }

    public function pilon(): BelongsTo
    {
        return $this->belongsTo(Pilon::class, 'pilon_id');
    }

    public function dryingReceptions(): HasMany
    {
        return $this->hasMany(DryingReception::class, 'destemming_clousure_id');
    }
}
