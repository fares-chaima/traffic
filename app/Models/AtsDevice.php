<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AtsDevice extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'imei',
        'device_id',
        'secret_key',
        'vehicle_id',
        'user_id',
        'status',
        'is_approved',
        'paired_at',
        'network_type',
        'plan_name',
        'last_seen_at',
    ];

    protected function casts(): array
    {
        return [
            'last_seen_at' => 'datetime',
            'paired_at'    => 'datetime',
            'is_approved'  => 'boolean',
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function usageEvents(): HasMany
    {
        return $this->hasMany(AtsUsageEvent::class);
    }

    public function trackingData(): HasMany
    {
        return $this->hasMany(TrackingData::class);
    }
}
