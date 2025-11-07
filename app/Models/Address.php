<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'street',
        'city',
        'state',
        'country',
        'postal_code',
        'is_billing',
        'is_shipping'
    ];

    // Polymorphic: this address belongs to either a User or an OrderItem
    public function addressable(): MorphTo
    {
        return $this->morphTo();
    }
    public function scopeBilling($query)
    {
        return $query->where('is_billing', 1);
    }
}
