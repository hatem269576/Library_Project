<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'description',
        'image',
        'price',
        'quantity',
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function carts()
    {
        return $this->belongsToMany(Cart::class, 'cart_items', 'book_id', 'cart_id')
            ->withPivot('quantity', 'return_date');
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items', 'book_id', 'order_id')
            ->withPivot('quantity', 'return_date', 'price');
    }
}
