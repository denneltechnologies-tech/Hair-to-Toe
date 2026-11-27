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
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_white_bg' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_original' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $modelPath = $request->hasFile('image') ? $request->file('image')->store('products', 'public') : null;
        $wbPath = $request->hasFile('image_white_bg') ? $request->file('image_white_bg')->store('products', 'public') : null;
        $origPath = $request->hasFile('image_original') ? $request->file('image_original')->store('products', 'public') : null;

        $gallery = [];
        if ($modelPath) {
            $gallery['model'] = $modelPath;
        }
        if ($wbPath) {
            $gallery['white_bg'] = $wbPath;
        }
        if ($origPath) {
            $gallery['original'] = $origPath;
        }

        Product::create([
            'category_id' => $validated['category_id'] ?? null,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'sizes' => $validated['sizes'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'status' => $validated['status'],
            'image' => $modelPath ?? $wbPath ?? $origPath,
            'gallery' => !empty($gallery) ? $gallery : null,
        ]);

        return redirect()->route('admin.products.index')->with('status', 'Product created successfully with gallery images.');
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
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_white_bg' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_original' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $gallery = is_array($product->gallery) ? $product->gallery : [];

        // 1. Model / Primary image
        if ($request->hasFile('image')) {
            if (!empty($gallery['model']) && !str_starts_with($gallery['model'], 'http')) {
                Storage::disk('public')->delete($gallery['model']);
            }
            $modelPath = $request->file('image')->store('products', 'public');
            $gallery['model'] = $modelPath;
            $validated['image'] = $modelPath;
        }

        // 2. White BG studio cutout image
        if ($request->hasFile('image_white_bg')) {
            if (!empty($gallery['white_bg']) && !str_starts_with($gallery['white_bg'], 'http')) {
                Storage::disk('public')->delete($gallery['white_bg']);
            }
            $gallery['white_bg'] = $request->file('image_white_bg')->store('products', 'public');
        }

        // 3. Raw shop / fabric photo
        if ($request->hasFile('image_original')) {
            if (!empty($gallery['original']) && !str_starts_with($gallery['original'], 'http')) {
                Storage::disk('public')->delete($gallery['original']);
            }
            $gallery['original'] = $request->file('image_original')->store('products', 'public');
        }

        if (empty($validated['image'])) {
            $validated['image'] = $gallery['model'] ?? $gallery['white_bg'] ?? $gallery['original'] ?? $product->image;
        }
        $validated['gallery'] = $gallery;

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
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Product deleted successfully.');
    }
}
