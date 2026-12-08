<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OvenHorno extends Model
{
    use HasFactory;

    protected $table = 'oven_hornos';

    protected $fillable = [
        'start_time',
        'end_time',
        'scheduled_hours',
        'average_temperature',
        'observations',
        'drying_reception_id',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_hours'     => 'decimal:2',
            'average_temperature' => 'decimal:2',
        ];
    }

    public function dryingReception(): BelongsTo
    {
        return $this->belongsTo(DryingReception::class, 'drying_reception_id');
    }
}
