<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoreDomain extends Model
{
    protected $fillable = [
        'store_id', 'domain', 'type', 'status',
        'verified_at', 'ssl_issued_at', 'expires_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'ssl_issued_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public const TYPE_TRIAL_SUBDOMAIN = 'trial_subdomain';
    public const TYPE_CUSTOM_DOMAIN = 'custom_domain';

    public const STATUS_PENDING = 'pending_verification';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_FAILED = 'failed';

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }
}
