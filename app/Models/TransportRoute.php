<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransportRoute extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id',
        'transport_vehicle_id',
        'transport_driver_id',
        'name',
        'departure_time',
        'return_time',
        'monthly_fee',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'monthly_fee' => 'decimal:2',
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(TransportVehicle::class, 'transport_vehicle_id');
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(TransportDriver::class, 'transport_driver_id');
    }

    public function destinations(): HasMany
    {
        return $this->hasMany(TransportDestination::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(TransportAllocation::class);
    }
}
