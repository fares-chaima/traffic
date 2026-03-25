<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'vehicle_type',
        'plate_number',
        'device_gps_id',
        'device_obd_id',
        'brand',
        'model',
        'year',
        'status',
        'driver_id',
        'last_latitude',
        'last_longitude',
        'last_speed',
        'last_fuel',
        'last_temperature',
        'geofence_latitude',
        'geofence_longitude',
        'geofence_radius_km',
        'last_seen_at',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'last_latitude' => 'float',
            'last_longitude' => 'float',
            'last_speed' => 'float',
            'last_fuel' => 'float',
            'last_temperature' => 'float',
            'geofence_latitude' => 'float',
            'geofence_longitude' => 'float',
            'geofence_radius_km' => 'float',
            'last_seen_at' => 'datetime',
        ];
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function trackingData(): HasMany
    {
        return $this->hasMany(TrackingData::class);
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class);
    }

    public function maintenancePredictions(): HasMany
    {
        return $this->hasMany(MaintenancePrediction::class);
    }

    public function atsDevices(): HasMany
    {
        return $this->hasMany(AtsDevice::class);
    }
}
