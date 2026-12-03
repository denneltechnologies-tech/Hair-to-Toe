<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Corporate Wears' => 'categories/corporate-wears.jpg',
            'Party Dresses' => 'categories/party-dresses.jpg',
            'Evening Dresses' => 'categories/evening-dresses.jpg',
            'Luxury Wears' => 'categories/luxury-wears.jpg',
            'Two Piece Sets' => 'categories/two-piece-sets.jpg',
            'Casuals' => 'categories/casuals.jpg',
            'Tops, Shirts & Tees' => 'categories/tops-shirts-tees.jpg',
            'Denim' => 'categories/denim.jpg',
            'Tummy Control & Bras' => 'categories/tummy-control-bras.jpg',
            'Pants & Shorts' => 'categories/pants-shorts.jpg',
            'Shoes & Bags' => 'categories/shoes-bags.jpg',
            'Accessories' => 'categories/accessories.jpg',
        ];

        foreach ($categories as $name => $image) {
            $cat = Category::firstOrCreate(
                ['name' => $name],
                [
                    'image' => $image,
                    'status' => Category::STATUS_ACTIVE,
                ]
            );
            if (!$cat->image) {
                $cat->update(['image' => $image]);
            }
        }

        // Assign images and deactivate redundant duplicate categories so only the 12 Curated Collections show on the storefront
        $legacyDuplicates = [
            'Dresses & Jumpsuits' => 'categories/dresses-jumpsuits.jpg',
            'Tops & Graphic Tees' => 'categories/tops-graphic-tees.jpg',
            'Two-Piece Sets & Co-Ords' => 'categories/two-piece-sets-co-ords.jpg',
            'Pants, Skirts & Denim' => 'categories/pants-skirts-denim.jpg',
            'Accessories & Essentials' => 'categories/accessories-essentials.jpg',
        ];

        foreach ($legacyDuplicates as $name => $image) {
            Category::where('name', $name)->update([
                'image' => $image,
                'status' => Category::STATUS_INACTIVE,
            ]);
        }
    }
}
