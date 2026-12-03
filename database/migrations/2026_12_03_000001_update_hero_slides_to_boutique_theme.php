<?php

use App\Models\HeroSlide;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('hero_slides')) {
            return;
        }

        $legacyTitles = [
            'The Accra Luxury Silhouette',
            'Sensational Evening Gala',
            'Signature Corporate Elegance',
            'Casuals & Essential Luxe',
        ];

        // Only migrate default legacy slides if the table already has seeded records (leaves empty test DBs untouched)
        if (HeroSlide::whereIn('title', $legacyTitles)->exists()) {
            HeroSlide::whereIn('title', $legacyTitles)->delete();

            $slides = [
                [
                    'title' => 'Quality *every time*',
                    'subtitle' => 'Dresses, sets and jumpsuits from Madina.',
                    'tag' => 'LUXURY BOUTIQUE, MADINA',
                    'media_type' => 'image',
                    'image_path' => '/images/editorial/9.jpg',
                    'button_text' => 'Shop dresses',
                    'button_link' => '/shop',
                    'sort_order' => 1,
                    'is_active' => true,
                ],
                [
                    'title' => 'Ruffles in white',
                    'subtitle' => 'Shirt dresses and tiered minis.',
                    'tag' => 'WHITE COLLECTION',
                    'media_type' => 'image',
                    'image_path' => '/images/editorial/8.jpg',
                    'button_text' => 'Shop whites',
                    'button_link' => '/shop?q=white',
                    'sort_order' => 2,
                    'is_active' => true,
                ],
                [
                    'title' => 'Delivered worldwide',
                    'subtitle' => 'Visit us in Madina or order on WhatsApp.',
                    'tag' => 'MADINA, ACCRA',
                    'media_type' => 'image',
                    'image_path' => '/images/editorial/7.jpg',
                    'button_text' => 'Find us',
                    'button_link' => '/contact',
                    'sort_order' => 3,
                    'is_active' => true,
                ],
            ];

            foreach ($slides as $slide) {
                HeroSlide::updateOrCreate(['title' => $slide['title']], $slide);
            }
        }
    }

    public function down(): void
    {
        // No-op
    }
};
