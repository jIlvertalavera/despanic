<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pilon extends Model
{
    use HasFactory;

    protected $table = 'pilons';

    protected $fillable = [
        'number',
        'weight',
        'assembly_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'weight'        => 'decimal:2',
            'assembly_date' => 'date',
        ];
    }

    public function pilonOrigins(): HasMany
    {
        return $this->hasMany(PilonOrigin::class, 'pilon_id');
    }

    public function temperatures(): HasMany
    {
        return $this->hasMany(Temperature::class, 'pilon_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'pilon_id');
    }

    public function destemmingPreparations(): HasMany
    {
        return $this->hasMany(DestemmingPreparation::class, 'pilon_id');
    }

    public function veinDestemmings(): HasMany
    {
        return $this->hasMany(VeinDestemming::class, 'pilon_id');
    }

    public function destemmingDeliveries(): HasMany
    {
        return $this->hasMany(DestemmingDelivery::class, 'pilon_id');
    }

    public function destemmingDrawers(): HasMany
    {
        return $this->hasMany(DestemmingDrawer::class, 'pilon_id');
    }

    public function destemmingClousures(): HasMany
    {
        return $this->hasMany(DestemmingClousure::class, 'pilon_id');
    }
}
