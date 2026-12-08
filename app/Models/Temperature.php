<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Temperature extends Model
{
    use HasFactory;

    protected $table = 'temperatures';

    protected $fillable = [
        'date_time',
        'temperature_fahrenheit',
        'pilon_id',
    ];

    protected function casts(): array
    {
        return [
            'date_time'              => 'datetime',
            'temperature_fahrenheit' => 'decimal:2',
        ];
    }

    public function pilon(): BelongsTo
    {
        return $this->belongsTo(Pilon::class, 'pilon_id');
    }
}
