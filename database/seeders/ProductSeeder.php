<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $laceFrontal = Category::where('name', 'Lace Frontal Wigs')->first();
        $boneStraight = Category::where('name', 'Bone Straight Wigs')->first();
        $curlyWave = Category::where('name', 'Curly & Water Wave')->first();
        $bobPixie = Category::where('name', 'Bob & Pixie Wigs')->first();
        $braided = Category::where('name', 'Braided Wigs')->first();
        $bundles = Category::where('name', 'Virgin Hair Bundles')->first();
        $colored = Category::where('name', 'Colored & Highlight Wigs')->first();
        $closures = Category::where('name', 'Closures & Frontals')->first();
        $care = Category::where('name', 'Wig Care & Styling')->first();
        $services = Category::where('name', 'Beauty Palace Services')->first();

        $products = [
            [
                'category_id' => $boneStraight?->id,
                'name' => 'Silky Bone Straight 13x4 HD Lace Frontal Wig',
                'description' => '100% double-drawn Vietnamese bone straight human hair with pre-plucked hairline and invisible HD lace melt.',
                'price' => 1850.00,
                'sizes' => '14", 16", 18", 20", 22", 24", 26", 28", 30"',
                'image' => 'products/hair/9.jpg',
                'gallery' => ['model' => 'products/hair/9.jpg', 'model_2' => 'products/hair/8.jpg'],
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $curlyWave?->id,
                'name' => 'Voluminous Deep Wave Virgin Curly Wig',
                'description' => 'Bouncy, tangle-free Burmese deep wave curls with 200% fullness and glueless elastic band fit.',
                'price' => 1650.00,
                'sizes' => '14", 16", 18", 20", 22", 24"',
                'image' => 'products/hair/1.jpg',
                'gallery' => ['model' => 'products/hair/1.jpg', 'model_2' => 'products/hair/11.jpg'],
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $bobPixie?->id,
                'name' => 'Sleek Blunt Cut HD Lace Bob Wig',
                'description' => 'Sharp, effortless everyday luxury bob crafted from 100% raw human hair. Pre-bleached knots, ready to wear.',
                'price' => 980.00,
                'sizes' => '10", 12", 14"',
                'image' => 'products/hair/3.jpg',
                'gallery' => ['model' => 'products/hair/3.jpg', 'model_2' => 'products/hair/10.jpg'],
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $braided?->id,
                'name' => 'Hand-Braided Knotless Boho Lace Wig',
                'description' => 'Lightweight full-lace knotless box braids with human-hair curly boho ends. Zero tension, instant salon finish.',
                'price' => 1350.00,
                'sizes' => '22", 26", 30", 34"',
                'image' => 'products/hair/4.jpg',
                'gallery' => ['model' => 'products/hair/4.jpg', 'model_2' => 'products/hair/7.jpg'],
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $colored?->id,
                'name' => 'Copper & Honey Highlight Body Wave Wig',
                'description' => 'Rich salon-colored copper & honey piano highlights on silky 100% virgin body wave hair.',
                'price' => 1750.00,
                'sizes' => '14", 16", 18", 20", 22", 24"',
                'image' => 'products/hair/10.jpg',
                'gallery' => ['model' => 'products/hair/10.jpg', 'model_2' => 'products/hair/9.jpg'],
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $laceFrontal?->id,
                'name' => 'Glueless 5x5 HD Closure Body Wave Unit',
                'description' => 'Wear-and-go 5x5 HD lace closure wig with soft romantic waves, adjustable strap, and natural scalp illusion.',
                'price' => 1450.00,
                'sizes' => '14", 16", 18", 20", 22", 24"',
                'image' => 'products/hair/8.jpg',
                'gallery' => ['model' => 'products/hair/8.jpg', 'model_2' => 'products/hair/9.jpg'],
                'is_featured' => false,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $curlyWave?->id,
                'name' => 'Wet & Wavy Water Wave 13x6 Frontal Wig',
                'description' => 'Soft water-wave texture that shines wet or dry. Deep 13x6 parting space for versatile half-up or side-part styles.',
                'price' => 1580.00,
                'sizes' => '16", 18", 20", 22", 24", 26"',
                'image' => 'products/hair/11.jpg',
                'gallery' => ['model' => 'products/hair/11.jpg', 'model_2' => 'products/hair/1.jpg'],
                'is_featured' => false,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $bundles?->id,
                'name' => '3-Bundle Raw Virgin Hair Deal + 5x5 HD Closure',
                'description' => 'Three thick, full-cuticle virgin hair bundles paired with a matching 5x5 HD lace closure. Minimal shedding, dyes cleanly.',
                'price' => 1400.00,
                'sizes' => '14"+16"+18", 18"+20"+22", 22"+24"+26", 26"+28"+30"',
                'image' => 'products/hair/5.jpg',
                'gallery' => ['model' => 'products/hair/5.jpg', 'model_2' => 'products/hair/6.jpg'],
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $closures?->id,
                'name' => 'Ultra-Thin 13x4 Swiss HD Lace Frontal',
                'description' => 'Melt-into-skin transparent HD lace frontal, pre-plucked with baby hairs for seamless custom wig making.',
                'price' => 650.00,
                'sizes' => '12", 14", 16", 18", 20"',
                'image' => 'products/hair/6.jpg',
                'gallery' => ['model' => 'products/hair/6.jpg', 'model_2' => 'products/hair/5.jpg'],
                'is_featured' => false,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $braided?->id,
                'name' => 'Goddess Micro Twist Lace Wig',
                'description' => 'Neat, lightweight Senegalese & passion twist braided lace unit — ready in 2 minutes without hours in the chair.',
                'price' => 1280.00,
                'sizes' => '20", 24", 28"',
                'image' => 'products/hair/7.jpg',
                'gallery' => ['model' => 'products/hair/7.jpg', 'model_2' => 'products/hair/4.jpg'],
                'is_featured' => false,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $care?->id,
                'name' => 'Wig Revamp, Deep Conditioning & Lace Melt Kit',
                'description' => 'Complete wig restoration service & home-care kit: curl definition, lace tinting, knot bleaching, and silk storage bag.',
                'price' => 280.00,
                'sizes' => 'Standard Kit, Full Salon Revamp',
                'image' => 'products/hair/2.jpg',
                'gallery' => ['model' => 'products/hair/2.jpg', 'model_2' => 'products/hair/6.jpg'],
                'is_featured' => false,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $services?->id,
                'name' => 'Beauty Palace Full Glam (Install + Nails + Pedicure)',
                'description' => 'Book our signature Hair To Toe Beauty Palace session in Accra: HD frontal install, gel manicure, and luxury spa pedicure.',
                'price' => 450.00,
                'sizes' => 'Frontal Install Only, Full Hair To Toe Glam',
                'image' => 'products/hair/shopfront.jpg',
                'gallery' => ['model' => 'products/hair/shopfront.jpg', 'model_2' => 'products/hair/2.jpg'],
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
        ];

        $names = collect($products)->pluck('name')->all();
        Product::whereNotIn('name', $names)->update(['status' => Product::STATUS_INACTIVE]);

        foreach ($products as $data) {
            Product::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}
