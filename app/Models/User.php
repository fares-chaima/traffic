<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    public const ROLES = ['admin', 'driver', 'user'];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'driver_id',
        'is_active',
        'is_approved',
        'approved_at',
        'approved_by',
        'last_login_at',
        'phone',
        'avatar_initials',
        'traffic_hub_access',
        'fleet_access',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at'     => 'datetime',
            'approved_at'       => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
            'is_approved'       => 'boolean',
            'traffic_hub_access' => 'boolean',
            'fleet_access'      => 'boolean',
        ];
    }

    // ── Role helpers ──────────────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function isOperator(): bool
    {
        return $this->role === 'operator';
    }

    public function hasRole(string|array $roles): bool
    {
        return in_array($this->role, (array) $roles, true);
    }

    public function canManageUsers(): bool
    {
        return $this->hasRole(['admin']);
    }

    // ── Relations ─────────────────────────────────────────────────────────

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function devices(): HasMany
    {
        return $this->hasMany(AtsDevice::class);
    }

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class, 'user_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function approvedUsers(): HasMany
    {
        return $this->hasMany(User::class, 'approved_by');
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function tokens(): HasMany
    {
        return $this->hasMany(TrafficHubToken::class);
    }

    // ── Helpers ───────────────────────────────────────────────────────────

    public function isApproved(): bool
    {
        return $this->is_approved;
    }
}
