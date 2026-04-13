<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['user_id', 'name', 'description', 'price', 'image'];

    // Product dimiliki oleh satu User (Many-to-One)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Product memiliki banyak Category (Many-to-Many)
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_products');
    }
}
