<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrafficHubToken extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'token',
        'is_active',
        'last_used_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
