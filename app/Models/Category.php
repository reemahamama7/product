<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Blog;

class Category extends Model {
    protected $fillable = [ 'name', 'slug', 'parent_id' ];

    public function products() {
        return $this->hasMany( Product::class );
    }

    public function blogs() {
        return $this->hasMany( Blog::class );
    }
}