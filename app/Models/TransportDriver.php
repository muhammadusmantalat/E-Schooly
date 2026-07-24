<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransportDriver extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id',
        'transport_vehicle_id',
        'name',
        'phone',
        'license_number',
        'status',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(TransportVehicle::class, 'transport_vehicle_id');
    }

    public function routes(): HasMany
    {
        return $this->hasMany(TransportRoute::class, 'transport_driver_id');
    }
}
