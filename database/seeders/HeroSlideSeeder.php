<?php

namespace Database\Seeders;

use App\Models\HeroSetting;
use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only seed default settings if not already customized by user
        if (!HeroSetting::where('key', 'hero_title')->exists()) {
            HeroSetting::set('hero_badge', 'NEW COLLECTION • READY-TO-WEAR');
            HeroSetting::set('hero_title', "Accra's Premier Destination for *Curve-Flattering* Luxury");
            HeroSetting::set('hero_subtitle', 'Celebrating every curve with sculpted corporate wear, radiant evening silhouettes, luxury party dresses, and signature essentials.');
            HeroSetting::set('hero_video_url', 'https://assets.mixkit.co/videos/preview/mixkit-fashion-model-in-a-photoshoot-wearing-a-red-dress-34440-large.mp4');
            HeroSetting::set('hero_video_title', 'Curves & Tees • Runway Lookbook');
            HeroSetting::set('hero_video_caption', 'Editorial highlights from our latest Accra ready-to-wear showroom release.');
            HeroSetting::set('hero_mode', 'both');
        }

        // Default Editorial Slides
        $slides = [
            [
                'title' => 'The Accra Luxury Silhouette',
                'subtitle' => 'Sculpted tailoring crafted for confident everyday elegance.',
                'tag' => 'EDITORIAL • SS26',
                'media_type' => 'image',
                'image_path' => 'products/cream-ruched-hourglass-midi-dress/model.jpg',
                'button_text' => 'Explore Collections',
                'button_link' => '#catalog',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Sensational Evening Gala',
                'subtitle' => 'Floor-sweeping contours and refined party statements.',
                'tag' => 'EVENING DRESSES',
                'media_type' => 'image',
                'image_path' => 'products/sapphire-blue-halter-evening-gown/model.jpg',
                'button_text' => 'Shop Evening Gowns',
                'button_link' => '#catalog',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Signature Corporate Elegance',
                'subtitle' => 'Executive power blazers and chic two-piece coordination.',
                'tag' => 'CORPORATE EDIT',
                'media_type' => 'image',
                'image_path' => 'products/camel-tailored-belted-midi-dress/model.jpg',
                'button_text' => 'View Corporate Wear',
                'button_link' => '#catalog',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Casuals & Essential Luxe',
                'subtitle' => 'Effortless daytime chic sculpted with comfort in mind.',
                'tag' => 'NEW CASUALS',
                'media_type' => 'image',
                'image_path' => 'products/mustard-glow-ribbed-plisse-set/model.jpg',
                'button_text' => 'Browse Catalog',
                'button_link' => '#catalog',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slideData) {
            HeroSlide::updateOrCreate(
                ['title' => $slideData['title']],
                $slideData
            );
        }

        // Clean up any legacy unsplash slides
        HeroSlide::where('image_path', 'like', '%unsplash.com%')->delete();
    }
}
