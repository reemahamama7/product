<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller {
    public function index(Request $req) {
        $q        = $req->string('q');
    $cat = $req->query('category') ?: null; // لو فارغ → null

        $minPrice = $req->float('min_price');
        $maxPrice = $req->float('max_price');
        $sort     = $req->string('sort', 'new');
        // new | price_asc | price_desc

        $products = Product::query()
    ->with('category')
    ->where('is_active', true)
    ->when($q, fn($qq) => $qq->where('name', 'like', "%$q%"))
    ->when($cat, fn($qq) =>
        $qq->whereHas('category', fn($c) => $c->where('slug', $cat))
    )
    ->when($minPrice, fn($qq) => $qq->where('price', '>=', $minPrice))
    ->when($maxPrice, fn($qq) => $qq->where('price', '<=', $maxPrice));

        $products = match ($sort) {
            'price_asc'  => $products->orderBy('price', 'asc'),
            'price_desc' => $products->orderBy('price', 'desc'),
            default      => $products->latest(),
        };

        return $products->paginate(12);
    }
}