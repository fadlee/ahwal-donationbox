<?php

namespace App\Models;

use App\Models\Traits\HasMetaColumn;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasMetaColumn;

    protected $fillable = [
        'name',
        'address',
        'contact_name',
        'contact_number',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function boxes(): HasMany
    {
        return $this->hasMany(Box::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }
}
