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
        return $this->belongsToMany(Category::class,'category_book','book_id','category_id');
    }

    public function carts()
    {
        return $this->belongsToMany(Cart::class);
    }
}
