<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrackingData extends Model
{
    use HasFactory;

    protected $table = 'tracking_data';

    protected $fillable = [
        'vehicle_id',
        'device_id',
        'latitude',
        'longitude',
        'speed',
        'heading',
        'fuel_level',
        'engine_temperature',
        'rpm',
        'mileage',
        'gps_speed',
        'error_codes',
        'recorded_at',
        'predictive_failure_score',
        'connectivity_type',
        'connectivity_quality',
        'latency_ms',
        'event_type',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'speed' => 'float',
            'heading' => 'float',
            'fuel_level' => 'float',
            'engine_temperature' => 'float',
            'rpm' => 'float',
            'mileage' => 'float',
            'gps_speed' => 'float',
            'error_codes' => 'array',
            'recorded_at' => 'datetime',
            'predictive_failure_score' => 'float',
            'latency_ms' => 'integer',
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(AtsDevice::class);
    }
}
