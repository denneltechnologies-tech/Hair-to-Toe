<?php

namespace App\Http\Controllers\AdminWeb;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()->with('category');

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->string('q') . '%');
        }

        $products = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        $categories = Category::all();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'sizes' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
            // 2 on-model views
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_model_2' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            // 2 studio white-bg views
            'image_white_bg' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_white_bg_2' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            // 2 real shop photos
            'image_original' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_original_2' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            // Video options
            'video' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm,video/quicktime,video/x-msvideo', 'max:51200'],
            'video_url' => ['nullable', 'string', 'max:500'],
        ]);

        $slots = [
            'model' => 'image',
            'model_2' => 'image_model_2',
            'white_bg' => 'image_white_bg',
            'white_bg_2' => 'image_white_bg_2',
            'original' => 'image_original',
            'original_2' => 'image_original_2',
        ];

        $gallery = [];
        foreach ($slots as $key => $inputName) {
            if ($request->hasFile($inputName)) {
                $gallery[$key] = $request->file($inputName)->store('products', 'public');
            }
        }

        $videoPath = $request->hasFile('video') ? $request->file('video')->store('products/videos', 'public') : null;

        Product::create([
            'category_id' => $validated['category_id'] ?? null,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'sizes' => $validated['sizes'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'status' => $validated['status'],
            'image' => $gallery['model'] ?? $gallery['model_2'] ?? $gallery['white_bg'] ?? $gallery['original'] ?? null,
            'gallery' => !empty($gallery) ? $gallery : null,
            'video_path' => $videoPath,
            'video_url' => $validated['video_url'] ?? null,
        ]);

        return redirect()->route('admin.products.index')->with('status', 'Product created successfully with gallery and video.');
    }

    public function edit(Product $product): View
    {
        $categories = Category::all();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'sizes' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
            // 2 on-model views
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_model_2' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            // 2 studio white-bg views
            'image_white_bg' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_white_bg_2' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            // 2 real shop photos
            'image_original' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_original_2' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            // Video options
            'video' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm,video/quicktime,video/x-msvideo', 'max:51200'],
            'video_url' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $gallery = is_array($product->gallery) ? $product->gallery : [];

        $slots = [
            'model' => 'image',
            'model_2' => 'image_model_2',
            'white_bg' => 'image_white_bg',
            'white_bg_2' => 'image_white_bg_2',
            'original' => 'image_original',
            'original_2' => 'image_original_2',
        ];

        foreach ($slots as $key => $inputName) {
            if ($request->hasFile($inputName)) {
                if (!empty($gallery[$key]) && !str_starts_with($gallery[$key], 'http')) {
                    Storage::disk('public')->delete($gallery[$key]);
                }
                $gallery[$key] = $request->file($inputName)->store('products', 'public');
            } elseif ($request->boolean('remove_' . $key)) {
                if (!empty($gallery[$key]) && !str_starts_with($gallery[$key], 'http')) {
                    Storage::disk('public')->delete($gallery[$key]);
                }
                unset($gallery[$key]);
            }
        }

        // Primary cover image preference
        if (isset($gallery['model'])) {
            $validated['image'] = $gallery['model'];
        } elseif (isset($gallery['model_2'])) {
            $validated['image'] = $gallery['model_2'];
        } elseif (!empty($gallery)) {
            $validated['image'] = reset($gallery);
        } else {
            $validated['image'] = $product->image;
        }

        $validated['gallery'] = !empty($gallery) ? $gallery : null;

        // Video handling
        if ($request->hasFile('video')) {
            if ($product->video_path && !str_starts_with($product->video_path, 'http')) {
                Storage::disk('public')->delete($product->video_path);
            }
            $validated['video_path'] = $request->file('video')->store('products/videos', 'public');
        } elseif ($request->boolean('remove_video')) {
            if ($product->video_path && !str_starts_with($product->video_path, 'http')) {
                Storage::disk('public')->delete($product->video_path);
            }
            $validated['video_path'] = null;
        } else {
            $validated['video_path'] = $product->video_path;
        }

        $validated['video_url'] = $request->input('video_url');

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('status', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->image && !str_starts_with($product->image, 'http')) {
            Storage::disk('public')->delete($product->image);
        }
        if (is_array($product->gallery)) {
            foreach ($product->gallery as $p) {
                if ($p && !str_starts_with($p, 'http')) {
                    Storage::disk('public')->delete($p);
                }
            }
        }
        if ($product->video_path && !str_starts_with($product->video_path, 'http')) {
            Storage::disk('public')->delete($product->video_path);
        }
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Product deleted successfully.');
    }
}
