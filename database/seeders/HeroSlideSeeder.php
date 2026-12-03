<?php

namespace Database\Seeders;

use App\Models\HeroSetting;
use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        if (!HeroSetting::where('key', 'hero_title')->exists()) {
            HeroSetting::set('hero_badge', 'LUXURY BOUTIQUE, MADINA');
            HeroSetting::set('hero_title', 'Quality *every time*');
            HeroSetting::set('hero_subtitle', 'Dresses, sets and jumpsuits from Madina.');
            HeroSetting::set('hero_video_url', '');
            HeroSetting::set('hero_video_title', 'Curves and Tees • Madina Boutique');
            HeroSetting::set('hero_video_caption', 'Quality dresses, sets and jumpsuits from Madina, Accra.');
            HeroSetting::set('hero_mode', 'slides');
        }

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

        foreach ($slides as $slideData) {
            HeroSlide::updateOrCreate(
                ['title' => $slideData['title']],
                $slideData
            );
        }

        HeroSlide::where('image_path', 'like', '%unsplash.com%')->delete();
    }
}
