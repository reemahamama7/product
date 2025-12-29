<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model {
    protected $fillable = [ 'category_id', 'name', 'slug', 'description', 'price', 'stock', 'is_active', 'images' ];
    protected $casts = [ 'images' => 'array', 'is_active' => 'boolean', 'price' => 'decimal:2' ];

    public function category() {
        return $this->belongsTo( Category::class );
    }
}