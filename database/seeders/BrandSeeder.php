<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class BrandSeeder extends Seeder {
    /**
    * Run the database seeds.
    */

    public function run(): void {

        $brands = [
            [
                'name_en' => 'Dior',
                'name_ar' => 'ديور',
                'logo'    => 'brands/dior.png',
                'url'     => 'https://upload.wikimedia.org/wikipedia/commons/4/4b/Dior_Logo.png',
            ],
            [
                'name_en' => 'Chanel',
                'name_ar' => 'شانيل',
                'logo'    => 'brands/chanel.png',
                'url'     => 'https://upload.wikimedia.org/wikipedia/commons/6/6e/Chanel_logo_interlocking_cs.svg.png',
            ],
            [
                'name_en' => 'Fenty Beauty',
                'name_ar' => 'فينتي بيوتي',
                'logo'    => 'brands/fenty.png',
                'url'     => 'https://seeklogo.com/images/F/fenty-beauty-logo-63D61A2A66-seeklogo.com.png',
            ],
            [
                'name_en' => 'Maybelline',
                'name_ar' => 'مايبيلين',
                'logo'    => 'brands/maybelline.png',
                'url'     => 'https://seeklogo.com/images/M/maybelline-logo-1B9F38C648-seeklogo.com.png',
            ],
            [
                'name_en' => 'MAC',
                'name_ar' => 'ماك',
                'logo'    => 'brands/mac.png',
                'url'     => 'https://upload.wikimedia.org/wikipedia/commons/8/8e/MAC_cosmetics_logo.png',
            ],
        ];

        foreach ( $brands as $brand ) {

            $response = Http::get( $brand[ 'url' ] );
            if ( $response->successful() ) {
                Storage::disk( 'public' )->put( $brand[ 'logo' ], $response->body() );
            }

            Brand::create( [
                'name_en'   => $brand[ 'name_en' ],
                'name_ar'   => $brand[ 'name_ar' ],
                'logo'      => $brand[ 'logo' ],
                'is_active' => true,
            ] );
        }
    }
}