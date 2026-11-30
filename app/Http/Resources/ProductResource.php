<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => (float) $this->price,
            'image' => $this->image,
            'image_url' => $this->image_url,
            'gallery' => $this->gallery,
            'gallery_urls' => $this->gallery_urls,
            'video_path' => $this->video_path,
            'video_url' => $this->video_url,
            'video_stream_url' => $this->video_stream_url,
            'has_video' => $this->has_video,
            'status' => $this->status,
            'category' => $this->whenLoaded('category', fn () => new CategoryResource($this->category)),
        ];
    }
}
