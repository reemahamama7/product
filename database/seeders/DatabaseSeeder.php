<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
use App\Models\Brand;
use Database\Seeders\BrandSeeder;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    
        $cats = collect(['MakeUp','SkineCare','Laiser','Hair'])->map(function($n){
            return Category::create(['name'=>$n,'slug'=>Str::slug($n)]);
        });

        // 20 منتج تجريبي
        foreach (range(1,20) as $i) {
            $cat = $cats->random();
            Product::create([
                'category_id' => $cat->id,
                'name' => "Product $i",
                'slug' => "product-$i",
                'description' => "Demo product $i",
                'price' => rand(50, 900),
                'stock' => rand(0, 50),
                'images' => [asset('images/products/placeholder.jpeg')],
                // 'images' => ['https://via.placeholder.com/600x600?text=Product+'.$i],
                'is_active' => true,
                
            ]);
            Product::query()->update([
    'images' => [asset('images/products/placeholder.jpeg')],
]);

        }
         $this->call(BrandSeeder::class);
    }
}