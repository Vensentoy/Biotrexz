<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'category',
        'color',
        'size',
        'image',
    ];
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
