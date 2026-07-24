<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransportVehicle extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id',
        'name',
        'plate_number',
        'model',
        'capacity',
        'status',
    ];

    public function drivers(): HasMany
    {
        return $this->hasMany(TransportDriver::class);
    }

    public function routes(): HasMany
    {
        return $this->hasMany(TransportRoute::class);
    }
}
