<?php

namespace Database\Seeders;

use App\Models\HeroSetting;
use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        HeroSetting::set('hero_badge', 'HAIR TO TOE BEAUTY PALACE, ACCRA');
        HeroSetting::set('hero_title', '100% Virgin *Hair*');
        HeroSetting::set('hero_subtitle', 'HD lace frontals, bone straight, curly & braided wigs in Accra.');
        HeroSetting::set('hero_video_url', '');
        HeroSetting::set('hero_video_title', 'Hair To Toe • Beauty Palace');
        HeroSetting::set('hero_video_caption', '100% virgin hair, luxury wigs & beauty services in Madina, Accra.');
        HeroSetting::set('hero_mode', 'slides');

        $slides = [
            [
                'title' => '100% Virgin *Hair*',
                'subtitle' => 'HD lace frontals, bone straight, curly & braided wigs in Accra.',
                'tag' => 'HAIR TO TOE BEAUTY PALACE',
                'media_type' => 'image',
                'image_path' => '/images/editorial/9.jpg',
                'button_text' => 'Shop wigs',
                'button_link' => '/shop',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Silk & *Curls*',
                'subtitle' => 'Bouncy body wave, deep curls and custom-colored units.',
                'tag' => 'VIRGIN HAIR COLLECTION',
                'media_type' => 'image',
                'image_path' => '/images/editorial/1.jpg',
                'button_text' => 'Shop curls',
                'button_link' => '/shop?q=curly',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Hair To Toe *Palace*',
                'subtitle' => 'Visit our beauty palace in Madina, Accra or order on WhatsApp.',
                'tag' => 'MADINA · ACCRA',
                'media_type' => 'image',
                'image_path' => '/images/editorial/7.jpg',
                'button_text' => 'Visit us',
                'button_link' => '/contact',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        $titles = collect($slides)->pluck('title')->all();
        HeroSlide::whereNotIn('title', $titles)->delete();

        foreach ($slides as $slideData) {
            HeroSlide::updateOrCreate(
                ['title' => $slideData['title']],
                $slideData
            );
        }
    }
}
