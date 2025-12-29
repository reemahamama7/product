<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class UpdateProductImagesSeeder extends Seeder {
    /**
    * Run the database seeds.
    */

    public function run(): void {
        Product::query()->update( [
            'images' => [ 'http://127.0.0.1:8000/api/images/products/placeholder.jpeg' ],

        ] );
    }
}