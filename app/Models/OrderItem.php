<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'user_id',
        'quantity',
        'session_id',
        'price',
    ];

    // Each order item belongs to an order
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Each order item belongs to a product
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Each order item belongs to a user (who placed it)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
