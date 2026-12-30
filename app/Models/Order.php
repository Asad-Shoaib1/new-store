<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'order_number', 'customer_name', 'email', 'phone', 'address', 'city',
    'payment_method', 'payment_status', 'stripe_session_id', 'status', 'total', 'purchase_popup_consent',
])]
class Order extends Model
{
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
