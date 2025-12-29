<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder {
    /**
    * Run the database seeds.
    */

    public function run(): void {
        $cat = Category::create( [ 'name' => 'عطور', 'slug' => 'perfumes' ] );
        Blog::create( [
            'title' => 'أفضل 5 عطور لعام 2025',
            'slug' => Str::slug( 'أفضل 5 عطور لعام 2025' ),
            'excerpt' => 'تعرف على أحدث وأفخم العطور التي تصدرت السوق في 2025.',
            'content' => '<p>هذا النص التجريبي لمقال العطور...</p>',
            'category_id' => $cat->id,
            'image' => 'uploads/blog1.jpg',
            'is_published' => true,
            'published_at' => now(),
        ] );
    }
}