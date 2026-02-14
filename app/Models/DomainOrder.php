<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DomainOrder extends Model
{
    protected $fillable = [
        'store_id', 'store_domain_id', 'domain', 'type', 'amount', 'status', 'expires_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expires_at' => 'datetime',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function storeDomain(): BelongsTo
    {
        return $this->belongsTo(StoreDomain::class);
    }
}
