<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BalePackaging extends Model
{
    use HasFactory;

    protected $table = 'bale_packagings';

    protected $fillable = [
        'bale_number',
        'packing_date',
        'class_name',
        'provenance',
        'pylon_origin',
        'net_weight',
        'status_bale',
        'registration_date',
        'bale_drying_id',
    ];

    protected function casts(): array
    {
        return [
            'packing_date'      => 'date',
            'net_weight'        => 'decimal:2',
            'registration_date' => 'date',
        ];
    }

    public function baleDrying(): BelongsTo
    {
        return $this->belongsTo(BaleDrying::class, 'bale_drying_id');
    }
}
