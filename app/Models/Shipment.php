<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    public const ALLOWED_STATUSES = ['unassigned', 'started', 'completed', 'problem'];

    protected $fillable = [
        'title', 'from_city', 'from_country', 'to_city', 'to_country',
        'price', 'status', 'details',
    ];

    public function documents(): HasMany
    {
        return $this->hasMany(ShipmentDocument::class);
    }
}
