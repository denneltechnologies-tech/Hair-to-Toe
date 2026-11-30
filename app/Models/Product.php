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

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'image',
        'gallery',
        'video_path',
        'video_url',
        'sizes',
        'is_featured',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'category_id' => 'integer',
        'is_featured' => 'boolean',
        'gallery' => 'array',
    ];

    protected $appends = [
        'image_url',
        'gallery_urls',
        'video_stream_url',
        'has_video',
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
     * Get array of all gallery images with labels and URLs (supporting up to 6 angles).
     */
    public function getGalleryUrlsAttribute(): array
    {
        $urls = [];

        if (!empty($this->gallery) && is_array($this->gallery)) {
            $labelMap = [
                'model' => '👗 On Model 1',
                'model_2' => '👗 On Model 2',
                'white_bg' => '⚪ Studio View 1',
                'white_bg_2' => '⚪ Studio View 2',
                'original' => '📸 Real Photo 1',
                'original_2' => '📸 Real Photo 2',
            ];

            foreach ($labelMap as $key => $defaultLabel) {
                if (isset($this->gallery[$key])) {
                    $item = $this->gallery[$key];
                    $path = is_array($item) ? ($item['path'] ?? null) : $item;
                    if (!$path) continue;

                    $url = (str_starts_with($path, 'http://') || str_starts_with($path, 'https://'))
                        ? $path
                        : Storage::disk($this->imageDisk())->url($path);

                    $urls[] = [
                        'key' => $key,
                        'label' => $defaultLabel,
                        'url' => $url,
                        'path' => $path,
                    ];
                }
            }

            // Include any additional keys not in labelMap
            foreach ($this->gallery as $key => $item) {
                if (isset($labelMap[$key])) continue;
                $path = is_array($item) ? ($item['path'] ?? null) : $item;
                if (!$path) continue;

                $url = (str_starts_with($path, 'http://') || str_starts_with($path, 'https://'))
                    ? $path
                    : Storage::disk($this->imageDisk())->url($path);

                $urls[] = [
                    'key' => is_string($key) ? $key : "image_{$key}",
                    'label' => is_string($key) ? ucfirst(str_replace('_', ' ', $key)) : 'View ' . ($key + 1),
                    'url' => $url,
                    'path' => $path,
                ];
            }
        }

        // If no gallery images found, fallback to primary image
        if (empty($urls) && $this->image_url) {
            $urls[] = [
                'key' => 'model',
                'label' => '👗 On Model 1',
                'url' => $this->image_url,
                'path' => $this->image,
            ];
        }

        return $urls;
    }

    public function getVideoStreamUrlAttribute(): ?string
    {
        if ($this->video_path) {
            return (str_starts_with($this->video_path, 'http://') || str_starts_with($this->video_path, 'https://'))
                ? $this->video_path
                : Storage::disk($this->imageDisk())->url($this->video_path);
        }

        if ($this->video_url) {
            return $this->video_url;
        }

        return null;
    }

    public function getHasVideoAttribute(): bool
    {
        return !empty($this->video_path) || !empty($this->video_url);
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
