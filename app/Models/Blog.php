<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\User;

class Blog extends Model {
    use HasFactory;
    protected $fillable = [
        'title', 'slug', 'excerpt', 'content', 'image', 'category_id', 'author_id', 'published_at'
    ];

    public function category() {
        return $this->belongsTo( Category::class );
    }

    public function author() {
        return $this->belongsTo( User::class, 'author_id' );
    }
}