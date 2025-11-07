<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_orders',
        'total',
        'status',
    ];

    // An order belongs to a user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // An order has many order items
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
    // Polymorphic: an order can have multiple addresses
    public function addresses(): MorphMany
    {
        return $this->morphMany(Address::class, 'addressable');
    }

    public function shippingAddress()
    {
        return $this->morphOne(Address::class, 'addressable')->where('is_shipping', 1);
    }

    public function billingAddress()
    {
        return $this->morphOne(Address::class, 'addressable')->where('is_billing', 1);
    }
}
