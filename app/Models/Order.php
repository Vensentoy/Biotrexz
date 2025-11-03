<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // app/Models/Order.php
protected $fillable = [
    'user_id',
    'total',
    'status',
    'payment_method',
    'payment_status',
    'payment_proof',
];


   public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}


    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public static function statuses()
    {
        return ['pending', 'to pay', 'to ship', 'to receive', 'to rate'];
    }
}

