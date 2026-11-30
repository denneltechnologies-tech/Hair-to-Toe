<?php

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Deactivate redundant duplicate categories so only 12 distinct curated collections appear
        $legacyDuplicates = [
            'Dresses & Jumpsuits',
            'Tops & Graphic Tees',
            'Two-Piece Sets & Co-Ords',
            'Pants, Skirts & Denim',
            'Accessories & Essentials',
        ];

        foreach ($legacyDuplicates as $legacy) {
            Category::where('name', $legacy)->update([
                'status' => Category::STATUS_INACTIVE,
            ]);
        }

        // 2. Ensure all active categories have their authentic storage image path set
        $categories = Category::all();
        foreach ($categories as $cat) {
            $slug = Str::slug($cat->name);
            $cat->update([
                'image' => "categories/{$slug}.jpg",
            ]);
        }

        // 3. Populate all 6 gallery angles and sample lookbook video for existing products
        $products = Product::all();
        $sampleVideos = [
            'https://assets.mixkit.co/videos/preview/mixkit-fashion-model-in-a-photoshoot-wearing-a-red-dress-34440-large.mp4',
            'https://assets.mixkit.co/videos/preview/mixkit-beautiful-woman-posing-for-the-camera-42998-large.mp4',
            'https://assets.mixkit.co/videos/preview/mixkit-young-woman-modelling-in-a-photo-studio-41006-large.mp4',
        ];

        foreach ($products as $index => $prod) {
            $slug = Str::slug($prod->name);
            $folder = "products/{$slug}";

            // Check if folder exists in storage
            $fullDir = storage_path("app/public/{$folder}");
            if (is_dir($fullDir)) {
                $gallery = [
                    'model' => "{$folder}/model.jpg",
                    'model_2' => "{$folder}/model_2.jpg",
                    'white_bg' => "{$folder}/white_bg.jpg",
                    'white_bg_2' => "{$folder}/white_bg_2.jpg",
                    'original' => "{$folder}/original.jpg",
                    'original_2' => "{$folder}/original_2.jpg",
                ];

                $prod->gallery = $gallery;
                $prod->image = "{$folder}/model.jpg";
            }

            if (!$prod->video_path && !$prod->video_url) {
                $prod->video_url = $sampleVideos[$index % count($sampleVideos)];
            }

            $prod->save();
        }
    }

    public function down(): void
    {
        // No-op rollback for data migration
    }
};
