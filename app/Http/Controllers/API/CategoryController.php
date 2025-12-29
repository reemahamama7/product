<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all()->map(function ($cat) {

            $product = Product::where('category_id', $cat->id)
                              ->where('is_active', true)
                              ->whereNotNull('images')
                              ->first();

            $imagePath = 'images/products/placeholder.jpeg';

            if ($product) {
            
                $images = is_string($product->images) ? json_decode($product->images, true) : $product->images;

                if (is_array($images) && count($images)) {
                    $imagePath = $images[0];
                }
            }

            return [
                'id'    => $cat->id,
                'name'  => $cat->name,
                'slug'  => $cat->slug,
                'image' => asset($imagePath),
            ];
        });

        return response()->json($categories); 
    }
}