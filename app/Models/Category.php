<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];

    // Category memiliki banyak Product (Many-to-Many)
    public function products()
    {
        return $this->belongsToMany(Product::class, 'category_products');
    }
}
