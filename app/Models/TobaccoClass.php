<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TobaccoClass extends Model
{
    use HasFactory;

    protected $table = 'tobacco_classes';

    protected $fillable = [
        'code',
        'name',
        'type',
        'quality_status',
        'size',
    ];

    public function detailedDestemmings(): HasMany
    {
        return $this->hasMany(DetailedDestemming::class, 'tobacco_classes_id');
    }

    public function destemmingDrawers(): HasMany
    {
        return $this->hasMany(DestemmingDrawer::class, 'tobacco_classes_id');
    }

    public function drawersEntries(): HasMany
    {
        return $this->hasMany(DrawersEntry::class, 'tobacco_classes_id');
    }

    public function exitDryings(): HasMany
    {
        return $this->hasMany(ExitDrying::class, 'tobacco_classes_id');
    }

    public function baleDryings(): HasMany
    {
        return $this->hasMany(BaleDrying::class, 'tobacco_classes_id');
    }
}