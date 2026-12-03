<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $corporate = Category::where('name', 'Corporate Wears')->first();
        $party = Category::where('name', 'Party Dresses')->first();
        $evening = Category::where('name', 'Evening Dresses')->first();
        $luxury = Category::where('name', 'Luxury Wears')->first();
        $sets = Category::where('name', 'Two Piece Sets')->first();
        $casuals = Category::where('name', 'Casuals')->first();

        $tops = Category::where('name', 'Tops, Shirts & Tees')->first();
        $denim = Category::where('name', 'Denim')->first();

        $products = [
            [
                'category_id' => $sets?->id,
                'name' => 'Mustard Glow Ribbed Plissé Two-Piece Set',
                'description' => 'High-stretch micro-pleated button-down shirt paired with fluid wide-leg palazzo pants. Luxurious drape designed to flatter curvy silhouettes.',
                'price' => 280.00,
                'sizes' => 'UK 12, UK 14, UK 16, UK 18, UK 20, UK 22',
                'image' => 'products/mustard-glow-ribbed-plisse-set/model.jpg',
                'gallery' => [
                    'model' => 'products/mustard-glow-ribbed-plisse-set/model.jpg',
                    'model_2' => 'products/mustard-glow-ribbed-plisse-set/model_2.jpg',
                    'white_bg' => 'products/mustard-glow-ribbed-plisse-set/white_bg.jpg',
                    'white_bg_2' => 'products/mustard-glow-ribbed-plisse-set/white_bg_2.jpg',
                    'original' => 'products/mustard-glow-ribbed-plisse-set/original.jpg',
                    'original_2' => 'products/mustard-glow-ribbed-plisse-set/original_2.jpg',
                ],
                'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-fashion-model-in-a-photoshoot-wearing-a-red-dress-34440-large.mp4',
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $party?->id,
                'name' => 'Cream Ruched Hourglass Midi Dress',
                'description' => 'Premium stretch knit featuring all-over flattering side and front ruching. Hugs your curves with maximum comfort.',
                'price' => 240.00,
                'sizes' => 'UK 10, UK 12, UK 14, UK 16, UK 18, UK 20',
                'image' => 'products/cream-ruched-hourglass-midi-dress/model.jpg',
                'gallery' => [
                    'model' => 'products/cream-ruched-hourglass-midi-dress/model.jpg',
                    'model_2' => 'products/cream-ruched-hourglass-midi-dress/model_2.jpg',
                    'white_bg' => 'products/cream-ruched-hourglass-midi-dress/white_bg.jpg',
                    'white_bg_2' => 'products/cream-ruched-hourglass-midi-dress/white_bg_2.jpg',
                    'original' => 'products/cream-ruched-hourglass-midi-dress/original.jpg',
                    'original_2' => 'products/cream-ruched-hourglass-midi-dress/original_2.jpg',
                ],
                'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-fashion-model-in-a-photoshoot-wearing-a-red-dress-34440-large.mp4',
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $party?->id,
                'name' => 'Midnight Indigo Sculpting Bodycon Dress',
                'description' => 'Rich deep indigo midi dress tailored with a snatched contour waist and square neckline. Perfect for evenings and dinner dates.',
                'price' => 250.00,
                'sizes' => 'UK 12, UK 14, UK 16, UK 18, UK 20, UK 22',
                'image' => 'products/midnight-indigo-sculpting-bodycon/model.jpg',
                'gallery' => [
                    'model' => 'products/midnight-indigo-sculpting-bodycon/model.jpg',
                    'model_2' => 'products/midnight-indigo-sculpting-bodycon/model_2.jpg',
                    'white_bg' => 'products/midnight-indigo-sculpting-bodycon/white_bg.jpg',
                    'white_bg_2' => 'products/midnight-indigo-sculpting-bodycon/white_bg_2.jpg',
                    'original' => 'products/midnight-indigo-sculpting-bodycon/original.jpg',
                    'original_2' => 'products/midnight-indigo-sculpting-bodycon/original_2.jpg',
                ],
                'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-fashion-model-in-a-photoshoot-wearing-a-red-dress-34440-large.mp4',
                'is_featured' => false,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $party?->id,
                'name' => 'Scarlet Red Ruched Sweetheart Mini Dress',
                'description' => 'Statement fiery red dress with a sweetheart neckline, puff sleeves, and tailored ruched bodice for a snatched silhouette.',
                'price' => 230.00,
                'sizes' => 'UK 10, UK 12, UK 14, UK 16, UK 18, UK 20',
                'image' => 'products/scarlet-red-ruched-sweetheart-dress/model.jpg',
                'gallery' => [
                    'model' => 'products/scarlet-red-ruched-sweetheart-dress/model.jpg',
                    'model_2' => 'products/scarlet-red-ruched-sweetheart-dress/model_2.jpg',
                    'white_bg' => 'products/scarlet-red-ruched-sweetheart-dress/white_bg.jpg',
                    'white_bg_2' => 'products/scarlet-red-ruched-sweetheart-dress/white_bg_2.jpg',
                    'original' => 'products/scarlet-red-ruched-sweetheart-dress/original.jpg',
                    'original_2' => 'products/scarlet-red-ruched-sweetheart-dress/original_2.jpg',
                ],
                'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-fashion-model-in-a-photoshoot-wearing-a-red-dress-34440-large.mp4',
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $corporate?->id,
                'name' => 'Ivory Crepe Pleated Belted Shift Dress',
                'description' => 'Refined executive elegance crafted from wrinkle-resistant crepe with flattering front pleats and detachable waist belt.',
                'price' => 290.00,
                'sizes' => 'UK 12, UK 14, UK 16, UK 18, UK 20, UK 22',
                'image' => 'products/ivory-crepe-pleated-shift-dress/model.jpg',
                'gallery' => [
                    'model' => 'products/ivory-crepe-pleated-shift-dress/model.jpg',
                    'model_2' => 'products/ivory-crepe-pleated-shift-dress/model_2.jpg',
                    'white_bg' => 'products/ivory-crepe-pleated-shift-dress/white_bg.jpg',
                    'white_bg_2' => 'products/ivory-crepe-pleated-shift-dress/white_bg_2.jpg',
                    'original' => 'products/ivory-crepe-pleated-shift-dress/original.jpg',
                    'original_2' => 'products/ivory-crepe-pleated-shift-dress/original_2.jpg',
                ],
                'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-fashion-model-in-a-photoshoot-wearing-a-red-dress-34440-large.mp4',
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $luxury?->id,
                'name' => 'Stone Beige Draped Wrap Cocktail Dress',
                'description' => 'Chic neutral stone dress with delicate drape detailing across the waist and hips. Timeless sophistication for celebrations.',
                'price' => 280.00,
                'sizes' => 'UK 10, UK 12, UK 14, UK 16, UK 18, UK 20',
                'image' => 'products/stone-beige-draped-cocktail-dress/model.jpg',
                'gallery' => [
                    'model' => 'products/stone-beige-draped-cocktail-dress/model.jpg',
                    'model_2' => 'products/stone-beige-draped-cocktail-dress/model_2.jpg',
                    'white_bg' => 'products/stone-beige-draped-cocktail-dress/white_bg.jpg',
                    'white_bg_2' => 'products/stone-beige-draped-cocktail-dress/white_bg_2.jpg',
                    'original' => 'products/stone-beige-draped-cocktail-dress/original.jpg',
                    'original_2' => 'products/stone-beige-draped-cocktail-dress/original_2.jpg',
                ],
                'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-fashion-model-in-a-photoshoot-wearing-a-red-dress-34440-large.mp4',
                'is_featured' => false,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $evening?->id,
                'name' => 'Sapphire Blue Halter Ruched Evening Gown',
                'description' => 'Floor-sweeping rich royal sapphire gown featuring a halter neck and waist-defining diagonal pleats. Regal and glamorous.',
                'price' => 350.00,
                'sizes' => 'UK 12, UK 14, UK 16, UK 18, UK 20, UK 22',
                'image' => 'products/sapphire-blue-halter-evening-gown/model.jpg',
                'gallery' => [
                    'model' => 'products/sapphire-blue-halter-evening-gown/model.jpg',
                    'model_2' => 'products/sapphire-blue-halter-evening-gown/model_2.jpg',
                    'white_bg' => 'products/sapphire-blue-halter-evening-gown/white_bg.jpg',
                    'white_bg_2' => 'products/sapphire-blue-halter-evening-gown/white_bg_2.jpg',
                    'original' => 'products/sapphire-blue-halter-evening-gown/original.jpg',
                    'original_2' => 'products/sapphire-blue-halter-evening-gown/original_2.jpg',
                ],
                'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-fashion-model-in-a-photoshoot-wearing-a-red-dress-34440-large.mp4',
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $casuals?->id,
                'name' => 'Emerald Green Flared Linen Sundress',
                'description' => 'Breezy luxury sundress in rich emerald linen blend with subtle side cutouts and a full A-line sweep. Effortless weekend style.',
                'price' => 195.00,
                'sizes' => 'UK 10, UK 12, UK 14, UK 16, UK 18',
                'image' => 'products/emerald-green-flared-sundress/model.jpg',
                'gallery' => [
                    'model' => 'products/emerald-green-flared-sundress/model.jpg',
                    'model_2' => 'products/emerald-green-flared-sundress/model_2.jpg',
                    'white_bg' => 'products/emerald-green-flared-sundress/white_bg.jpg',
                    'white_bg_2' => 'products/emerald-green-flared-sundress/white_bg_2.jpg',
                    'original' => 'products/emerald-green-flared-sundress/original.jpg',
                    'original_2' => 'products/emerald-green-flared-sundress/original_2.jpg',
                ],
                'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-fashion-model-in-a-photoshoot-wearing-a-red-dress-34440-large.mp4',
                'is_featured' => false,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $corporate?->id,
                'name' => 'Camel Tailored Belted Pleated Midi Dress',
                'description' => 'Sharp trench-inspired midi dress in rich camel. Features notched lapels, tortoiseshell buckle belt, and front pleat ease.',
                'price' => 275.00,
                'sizes' => 'UK 12, UK 14, UK 16, UK 18, UK 20, UK 22',
                'image' => 'products/camel-tailored-belted-midi-dress/model.jpg',
                'gallery' => [
                    'model' => 'products/camel-tailored-belted-midi-dress/model.jpg',
                    'model_2' => 'products/camel-tailored-belted-midi-dress/model_2.jpg',
                    'white_bg' => 'products/camel-tailored-belted-midi-dress/white_bg.jpg',
                    'white_bg_2' => 'products/camel-tailored-belted-midi-dress/white_bg_2.jpg',
                    'original' => 'products/camel-tailored-belted-midi-dress/original.jpg',
                    'original_2' => 'products/camel-tailored-belted-midi-dress/original_2.jpg',
                ],
                'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-fashion-model-in-a-photoshoot-wearing-a-red-dress-34440-large.mp4',
                'is_featured' => false,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $casuals?->id,
                'name' => 'Sunshine Yellow Tiered Flounce Day Dress',
                'description' => 'Vibrant canary yellow sundress crafted with tiered ruffle hemline and flattering wrap bodice. Perfect for brunch and sunny days.',
                'price' => 210.00,
                'sizes' => 'UK 10, UK 12, UK 14, UK 16, UK 18, UK 20',
                'image' => 'products/sunshine-yellow-tiered-flounce-dress/model.jpg',
                'gallery' => [
                    'model' => 'products/sunshine-yellow-tiered-flounce-dress/model.jpg',
                    'model_2' => 'products/sunshine-yellow-tiered-flounce-dress/model_2.jpg',
                    'white_bg' => 'products/sunshine-yellow-tiered-flounce-dress/white_bg.jpg',
                    'white_bg_2' => 'products/sunshine-yellow-tiered-flounce-dress/white_bg_2.jpg',
                    'original' => 'products/sunshine-yellow-tiered-flounce-dress/original.jpg',
                    'original_2' => 'products/sunshine-yellow-tiered-flounce-dress/original_2.jpg',
                ],
                'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-fashion-model-in-a-photoshoot-wearing-a-red-dress-34440-large.mp4',
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $party?->id,
                'name' => 'Lavender Lilac Ribbed Contouring Dress',
                'description' => 'Soft pastel lilac ribbed midi designed to elongate and flatter. Features stretch recovery knit and elegant neckline.',
                'price' => 230.00,
                'sizes' => 'UK 10, UK 12, UK 14, UK 16, UK 18, UK 20',
                'image' => 'products/lavender-lilac-ribbed-contouring-dress/model.jpg',
                'gallery' => [
                    'model' => 'products/lavender-lilac-ribbed-contouring-dress/model.jpg',
                    'model_2' => 'products/lavender-lilac-ribbed-contouring-dress/model_2.jpg',
                    'white_bg' => 'products/lavender-lilac-ribbed-contouring-dress/white_bg.jpg',
                    'white_bg_2' => 'products/lavender-lilac-ribbed-contouring-dress/white_bg_2.jpg',
                    'original' => 'products/lavender-lilac-ribbed-contouring-dress/original.jpg',
                    'original_2' => 'products/lavender-lilac-ribbed-contouring-dress/original_2.jpg',
                ],
                'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-fashion-model-in-a-photoshoot-wearing-a-red-dress-34440-large.mp4',
                'is_featured' => false,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $casuals?->id,
                'name' => 'Terracotta Rust Cutout A-Line Midi Dress',
                'description' => 'Warm earth-tone linen midi dress with a flattering waist cincher cutout and flowing tiered skirt. Breathable and chic.',
                'price' => 220.00,
                'sizes' => 'UK 10, UK 12, UK 14, UK 16, UK 18',
                'image' => 'products/terracotta-rust-cutout-midi-dress/model.jpg',
                'gallery' => [
                    'model' => 'products/terracotta-rust-cutout-midi-dress/model.jpg',
                    'model_2' => 'products/terracotta-rust-cutout-midi-dress/model_2.jpg',
                    'white_bg' => 'products/terracotta-rust-cutout-midi-dress/white_bg.jpg',
                    'white_bg_2' => 'products/terracotta-rust-cutout-midi-dress/white_bg_2.jpg',
                    'original' => 'products/terracotta-rust-cutout-midi-dress/original.jpg',
                    'original_2' => 'products/terracotta-rust-cutout-midi-dress/original_2.jpg',
                ],
                'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-fashion-model-in-a-photoshoot-wearing-a-red-dress-34440-large.mp4',
                'is_featured' => false,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $party?->id,
                'name' => 'Blush Pink Sculpting Hourglass Dress',
                'description' => 'Delicate blush pink bodycon dress with supportive double-layered sculpting stretch. Accentuates hips and waist beautifully.',
                'price' => 250.00,
                'sizes' => 'UK 10, UK 12, UK 14, UK 16, UK 18, UK 20',
                'image' => 'products/blush-pink-sculpting-hourglass-dress/model.jpg',
                'gallery' => [
                    'model' => 'products/blush-pink-sculpting-hourglass-dress/model.jpg',
                    'model_2' => 'products/blush-pink-sculpting-hourglass-dress/model_2.jpg',
                    'white_bg' => 'products/blush-pink-sculpting-hourglass-dress/white_bg.jpg',
                    'white_bg_2' => 'products/blush-pink-sculpting-hourglass-dress/white_bg_2.jpg',
                    'original' => 'products/blush-pink-sculpting-hourglass-dress/original.jpg',
                    'original_2' => 'products/blush-pink-sculpting-hourglass-dress/original_2.jpg',
                ],
                'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-fashion-model-in-a-photoshoot-wearing-a-red-dress-34440-large.mp4',
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $evening?->id,
                'name' => 'Crimson Red Square-Neck Sheath Dress',
                'description' => 'Classic Parisian-style red column dress with a structured square neckline, back walking slit, and contoured seams.',
                'price' => 290.00,
                'sizes' => 'UK 12, UK 14, UK 16, UK 18, UK 20, UK 22',
                'image' => 'products/crimson-red-square-neck-sheath/model.jpg',
                'gallery' => [
                    'model' => 'products/crimson-red-square-neck-sheath/model.jpg',
                    'model_2' => 'products/crimson-red-square-neck-sheath/model_2.jpg',
                    'white_bg' => 'products/crimson-red-square-neck-sheath/white_bg.jpg',
                    'white_bg_2' => 'products/crimson-red-square-neck-sheath/white_bg_2.jpg',
                    'original' => 'products/crimson-red-square-neck-sheath/original.jpg',
                    'original_2' => 'products/crimson-red-square-neck-sheath/original_2.jpg',
                ],
                'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-fashion-model-in-a-photoshoot-wearing-a-red-dress-34440-large.mp4',
                'is_featured' => false,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $luxury?->id,
                'name' => 'Cobalt Blue Lustrous Satin Slip Dress',
                'description' => 'High-shine heavyweight satin bias-cut slip dress in electrifying cobalt blue. Glides over curves effortlessly.',
                'price' => 310.00,
                'sizes' => 'UK 10, UK 12, UK 14, UK 16, UK 18, UK 20',
                'image' => 'products/cobalt-blue-lustrous-slip-dress/model.jpg',
                'gallery' => [
                    'model' => 'products/cobalt-blue-lustrous-slip-dress/model.jpg',
                    'model_2' => 'products/cobalt-blue-lustrous-slip-dress/model_2.jpg',
                    'white_bg' => 'products/cobalt-blue-lustrous-slip-dress/white_bg.jpg',
                    'white_bg_2' => 'products/cobalt-blue-lustrous-slip-dress/white_bg_2.jpg',
                    'original' => 'products/cobalt-blue-lustrous-slip-dress/original.jpg',
                    'original_2' => 'products/cobalt-blue-lustrous-slip-dress/original_2.jpg',
                ],
                'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-fashion-model-in-a-photoshoot-wearing-a-red-dress-34440-large.mp4',
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $luxury?->id,
                'name' => 'Earth-Tone Botanical Wrap Maxi Dress',
                'description' => 'Sophisticated floral & botanical print wrap gown with flutter sleeves, deep V-neckline, and an adjustable waist tie.',
                'price' => 330.00,
                'sizes' => 'Free Size (UK 12 - 22)',
                'image' => 'products/earth-tone-botanical-wrap-maxi/model.jpg',
                'gallery' => [
                    'model' => 'products/earth-tone-botanical-wrap-maxi/model.jpg',
                    'model_2' => 'products/earth-tone-botanical-wrap-maxi/model_2.jpg',
                    'white_bg' => 'products/earth-tone-botanical-wrap-maxi/white_bg.jpg',
                    'white_bg_2' => 'products/earth-tone-botanical-wrap-maxi/white_bg_2.jpg',
                    'original' => 'products/earth-tone-botanical-wrap-maxi/original.jpg',
                    'original_2' => 'products/earth-tone-botanical-wrap-maxi/original_2.jpg',
                ],
                'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-fashion-model-in-a-photoshoot-wearing-a-red-dress-34440-large.mp4',
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
        ];

        $baseTime = now()->subHours(2);
        foreach ($products as $idx => $item) {
            $prod = Product::firstOrCreate(
                ['name' => $item['name']],
                $item
            );
            if ($prod->wasRecentlyCreated) {
                $prod->timestamps = false;
                $prod->created_at = $baseTime->copy()->addSeconds($idx);
                $prod->updated_at = $baseTime->copy()->addSeconds($idx);
                $prod->save();
            }
        }

        // Authentic Madina Boutique Showroom Pieces (from curves-and-tees.pages.dev)
        $showroomPieces = [
            [
                'category_id' => $party?->id,
                'name' => 'Yellow Organza Ruffle Dress',
                'description' => 'Yellow organza wrap dress with a tie waist and ruffle tiers.',
                'price' => 0.00,
                'sizes' => 'Ask for your size, UK 10, UK 12, UK 14, UK 16, UK 18, UK 20',
                'image' => 'products/yellow-organza-ruffle-dress/model.jpg',
                'gallery' => [
                    'model' => 'products/yellow-organza-ruffle-dress/model.jpg',
                    'original' => 'products/yellow-organza-ruffle-dress/original.jpg',
                ],
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $evening?->id,
                'name' => 'Red Corset Hanky Hem Dress',
                'description' => 'Red corset dress with a layered handkerchief hem.',
                'price' => 0.00,
                'sizes' => 'Ask for your size, UK 10, UK 12, UK 14, UK 16, UK 18, UK 20',
                'image' => 'products/red-corset-hanky-hem-dress/model.jpg',
                'gallery' => [
                    'model' => 'products/red-corset-hanky-hem-dress/model.jpg',
                    'original' => 'products/red-corset-hanky-hem-dress/original.jpg',
                ],
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $luxury?->id,
                'name' => 'White Ruffle Tiered Mini',
                'description' => 'White long-sleeve mini with layered ruffle tiers.',
                'price' => 0.00,
                'sizes' => 'Ask for your size, UK 10, UK 12, UK 14, UK 16, UK 18, UK 20',
                'image' => 'products/white-ruffle-tiered-mini/model.jpg',
                'gallery' => [
                    'model' => 'products/white-ruffle-tiered-mini/model.jpg',
                    'original' => 'products/white-ruffle-tiered-mini/original.jpg',
                ],
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $corporate?->id,
                'name' => 'White Ruffle Shirt Dress',
                'description' => 'White shirt dress with a tie waist and a ruffle skirt.',
                'price' => 0.00,
                'sizes' => 'Ask for your size, UK 10, UK 12, UK 14, UK 16, UK 18, UK 20',
                'image' => 'products/white-ruffle-shirt-dress/model.jpg',
                'gallery' => [
                    'model' => 'products/white-ruffle-shirt-dress/model.jpg',
                    'original' => 'products/white-ruffle-shirt-dress/original.jpg',
                ],
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $casuals?->id,
                'name' => 'Orange Chevron Maxi',
                'description' => 'Orange and white chevron print maxi with a wrap waist.',
                'price' => 0.00,
                'sizes' => 'Ask for your size, UK 10, UK 12, UK 14, UK 16, UK 18, UK 20, UK 22',
                'image' => 'products/orange-chevron-maxi/model.jpg',
                'gallery' => [
                    'model' => 'products/orange-chevron-maxi/model.jpg',
                    'original' => 'products/orange-chevron-maxi/original.jpg',
                ],
                'is_featured' => false,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $party?->id,
                'name' => 'Pink Polka Dot Midi',
                'description' => 'Pink polka dot midi with a shirred bodice and a full skirt.',
                'price' => 0.00,
                'sizes' => 'Ask for your size, UK 10, UK 12, UK 14, UK 16, UK 18, UK 20',
                'image' => 'products/pink-polka-dot-midi/model.jpg',
                'gallery' => [
                    'model' => 'products/pink-polka-dot-midi/model.jpg',
                    'original' => 'products/pink-polka-dot-midi/original.jpg',
                ],
                'is_featured' => false,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $tops?->id ?? $corporate?->id,
                'name' => 'Rainbow Stripe Shirt Dress',
                'description' => 'Multicolour stripe button-front shirt dress.',
                'price' => 0.00,
                'sizes' => 'Ask for your size, UK 10, UK 12, UK 14, UK 16, UK 18, UK 20',
                'image' => 'products/rainbow-stripe-shirt-dress/model.jpg',
                'gallery' => [
                    'model' => 'products/rainbow-stripe-shirt-dress/model.jpg',
                    'original' => 'products/rainbow-stripe-shirt-dress/original.jpg',
                ],
                'is_featured' => false,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $luxury?->id,
                'name' => 'Lilac and White Sheer Dresses',
                'description' => 'Sheer gathered dresses in lilac and white.',
                'price' => 0.00,
                'sizes' => 'Ask for your size, UK 10, UK 12, UK 14, UK 16, UK 18, UK 20',
                'image' => 'products/lilac-and-white-sheer-dresses/model.jpg',
                'gallery' => [
                    'model' => 'products/lilac-and-white-sheer-dresses/model.jpg',
                    'original' => 'products/lilac-and-white-sheer-dresses/original.jpg',
                ],
                'is_featured' => false,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $sets?->id,
                'name' => 'Teal Peplum Top and Maxi Skirt',
                'description' => 'Teal satin peplum top with a matching maxi skirt.',
                'price' => 0.00,
                'sizes' => 'Ask for your size, UK 10, UK 12, UK 14, UK 16, UK 18, UK 20, UK 22',
                'image' => 'products/teal-peplum-top-and-maxi-skirt/model.jpg',
                'gallery' => [
                    'model' => 'products/teal-peplum-top-and-maxi-skirt/model.jpg',
                    'original' => 'products/teal-peplum-top-and-maxi-skirt/original.jpg',
                ],
                'is_featured' => true,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $sets?->id,
                'name' => 'Stripe Wide Leg Jumpsuit',
                'description' => 'Red, pink and white stripe wide leg jumpsuit.',
                'price' => 0.00,
                'sizes' => 'Ask for your size, UK 10, UK 12, UK 14, UK 16, UK 18, UK 20',
                'image' => 'products/stripe-wide-leg-jumpsuit/model.jpg',
                'gallery' => [
                    'model' => 'products/stripe-wide-leg-jumpsuit/model.jpg',
                    'original' => 'products/stripe-wide-leg-jumpsuit/original.jpg',
                ],
                'is_featured' => false,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_id' => $denim?->id ?? $sets?->id,
                'name' => 'Green Jacket and Jeans Look',
                'description' => 'Green and yellow jacket over a yellow top, styled with dark jeans.',
                'price' => 0.00,
                'sizes' => 'Ask for your size, UK 10, UK 12, UK 14, UK 16, UK 18, UK 20',
                'image' => 'products/green-jacket-and-jeans-look/model.jpg',
                'gallery' => [
                    'model' => 'products/green-jacket-and-jeans-look/model.jpg',
                    'original' => 'products/green-jacket-and-jeans-look/original.jpg',
                ],
                'is_featured' => false,
                'status' => Product::STATUS_ACTIVE,
            ],
        ];

        $totalShowroom = count($showroomPieces);
        foreach ($showroomPieces as $i => $piece) {
            $prod = Product::firstOrCreate(
                ['name' => $piece['name']],
                $piece
            );
            if ($prod->wasRecentlyCreated) {
                $prod->timestamps = false;
                $ts = now()->addSeconds($totalShowroom - $i);
                $prod->created_at = $ts;
                $prod->updated_at = $ts;
                $prod->save();
            }
        }

        // Clean up obsolete placeholder/unsplash demo products
        Product::where('image', 'like', '%unsplash.com%')->delete();
    }
}
