<?php

namespace App\Models;

use App\Models\Traits\HasMetaColumn;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    use HasMetaColumn;

    protected $fillable = [
        'location_id',
        'box_id',
        'collected_by',
        'amount',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function collectedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'collected_by');
    }

    public function collector(): BelongsTo
    {
        return $this->collectedBy();
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function box(): BelongsTo
    {
        return $this->belongsTo(Box::class);
    }
}
