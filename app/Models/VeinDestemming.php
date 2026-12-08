<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VeinDestemming extends Model
{
    use HasFactory;

    protected $table = 'vein_destemmings';

    protected $fillable = [
        'amount_bags',
        'total_pounds',
        'date_weighing',
        'vein_destemming',
        'pilon_id',
    ];

    protected function casts(): array
    {
        return [
            'amount_bags'   => 'integer',
            'total_pounds'  => 'decimal:2',
            'date_weighing' => 'date',
        ];
    }

    public function pilon(): BelongsTo
    {
        return $this->belongsTo(Pilon::class, 'pilon_id');
    }
}
