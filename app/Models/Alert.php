<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alert extends Model
{
    use HasFactory;


    protected $fillable = [
        'vehicle_id',
        'device_id',
        'tracking_data_id',
        'code',
        'label',
        'category',
        'severity',
        'description',
        'data',
        'detected_at',
        'type',
        'message',
        'is_resolved',
        'triggered_at',
    ];


    protected function casts(): array
    {
        return [
            'is_resolved' => 'boolean',
            'triggered_at' => 'datetime',
            'detected_at' => 'datetime',
            'data' => 'array',
        ];
    }


    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(AtsDevice::class, 'device_id');
    }

    public function trackingData(): BelongsTo
    {
        return $this->belongsTo(TrackingData::class);
    }
}
