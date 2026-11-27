<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    protected $fillable = ['category_id', 'name', 'description', 'price', 'image', 'gallery', 'sizes', 'is_featured', 'status'];

    protected $casts = [
        'price' => 'decimal:2',
        'category_id' => 'integer',
        'is_featured' => 'boolean',
        'gallery' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        return Storage::disk($this->imageDisk())->url($this->image);
    }

    /**
     * Get array of all gallery images with labels and URLs.
     */
    public function getGalleryUrlsAttribute(): array
    {
        $urls = [];

        if (!empty($this->gallery) && is_array($this->gallery)) {
            $labelMap = [
                'model' => 'On Model',
                'white_bg' => 'Studio View',
                'original' => 'Real Photo',
            ];

            foreach ($this->gallery as $key => $item) {
                $path = is_array($item) ? ($item['path'] ?? null) : $item;
                if (!$path) continue;

                $url = (str_starts_with($path, 'http://') || str_starts_with($path, 'https://'))
                    ? $path
                    : Storage::disk($this->imageDisk())->url($path);

                $label = is_string($key) && isset($labelMap[$key])
                    ? $labelMap[$key]
                    : (is_string($key) ? ucfirst(str_replace('_', ' ', $key)) : 'View ' . ($key + 1));

                $urls[] = [
                    'key' => is_string($key) ? $key : "image_{$key}",
                    'label' => $label,
                    'url' => $url,
                    'path' => $path,
                ];
            }
        }

        // If no gallery images found, fallback to primary image
        if (empty($urls) && $this->image_url) {
            $urls[] = [
                'key' => 'model',
                'label' => 'Primary View',
                'url' => $this->image_url,
                'path' => $this->image,
            ];
        }

        return $urls;
    }

    public function getGalleryItem(string $key): ?string
    {
        if (empty($this->gallery) || !is_array($this->gallery)) {
            return null;
        }

        $path = $this->gallery[$key] ?? null;
        if (!$path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return Storage::disk($this->imageDisk())->url($path);
    }

    public function getSizesListAttribute(): array
    {
        if (!$this->sizes) {
            return ['UK 10', 'UK 12', 'UK 14', 'UK 16', 'UK 18', 'UK 20', 'UK 22'];
        }
        return array_map('trim', explode(',', $this->sizes));
    }

    protected function imageDisk(): string
    {
        return config('filesystems.default');
    }
}
