<?php

namespace App\Models\Order;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'provider',
        'payment_intent_id',
        'status',
        'amount',
        'currency',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
