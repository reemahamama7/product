<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\BrandResource;
use App\Models\Brand;

class BrandController extends Controller {
    /**
    * Display a listing of the resource.
    */

    public function index() {
        $brands = cache()->remember('brands', 60, function () {
        return Brand::where('is_active', true)->get();
    });

    return response()->json([
    'data' => BrandResource::collection($brands)
]);

    }

    /**
    * Store a newly created resource in storage.
    */

    public function store( Request $request ) {
        $data = $request->validate( [
            'name_en' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'logo'    => 'nullable|image|mimes:jpg,png,svg,webp|max:2048',
        ] );

        if ( $request->hasFile( 'logo' ) ) {
            $data[ 'logo' ] = $request->file( 'logo' )->store( 'brands', 'public' );
        }

        $brand = Brand::create( $data );

        return new BrandResource( $brand );
    }

    /**
    * Display the specified resource.
    */

    public function show( Brand $brand ) {
        return new BrandResource( $brand );
    }

    /**
    * Update the specified resource in storage.
    */

    public function update( Request $request, Brand $brand ) {
        $data = $request->validate( [
            'name_en' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'logo'    => 'nullable|image|mimes:jpg,png,svg,webp|max:2048',
            'is_active' => 'boolean',
        ] );

        if ( $request->hasFile( 'logo' ) ) {
            $data[ 'logo' ] = $request->file( 'logo' )->store( 'brands', 'public' );
        }

        $brand->update( $data );

        return new BrandResource( $brand );
    }

    /**
    * Remove the specified resource from storage.
    */

    public function destroy( Brand $brand ) {
        $brand->delete();
        return response()->noContent();
    }
}