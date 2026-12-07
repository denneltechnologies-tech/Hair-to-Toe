<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Lace Frontal Wigs' => 'categories/lace-frontal-wigs.jpg',
            'Bone Straight Wigs' => 'categories/bone-straight-wigs.jpg',
            'Curly & Water Wave' => 'categories/curly-water-wave.jpg',
            'Bob & Pixie Wigs' => 'categories/bob-pixie-wigs.jpg',
            'Braided Wigs' => 'categories/braided-wigs.jpg',
            'Virgin Hair Bundles' => 'categories/virgin-hair-bundles.jpg',
            'Colored & Highlight Wigs' => 'categories/colored-highlight-wigs.jpg',
            'Closures & Frontals' => 'categories/closures-frontals.jpg',
            'Wig Care & Styling' => 'categories/wig-care-styling.jpg',
            'Beauty Palace Services' => 'categories/beauty-palace-services.jpg',
        ];

        foreach ($categories as $name => $image) {
            Category::updateOrCreate(
                ['name' => $name],
                [
                    'image' => $image,
                    'status' => Category::STATUS_ACTIVE,
                ]
            );
        }

        // Deactivate legacy non-hair categories if upgrading an existing database
        Category::whereNotIn('name', array_keys($categories))
            ->update(['status' => Category::STATUS_INACTIVE]);
    }
}
