@extends('admin.layouts.app')

@section('title', 'Edit Clothing Item')
@section('content')
    <div class="card" style="max-width:720px;">
        <div class="page-head">
            <h3 class="page-title">Edit Outfit: {{ $product->name }}</h3>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('store.product', $product) }}" target="_blank" class="btn btn-secondary btn-sm">View in Store ↗</a>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">Back to Items</a>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-error" style="margin-bottom:16px;">
                @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
            @csrf @method('PATCH')

            <div class="form-group">
                <label>Outfit Name *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
            </div>

            <div class="form-group">
                <label>Collection / Category</label>
                <select name="category_id">
                    <option value="">No category</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @if(old('category_id', $product->category_id) == $c->id)selected @endif>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Description & Sizing Fit Notes</label>
                <textarea name="description" rows="3">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Price (GH₵) *</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="active" @if($product->status==='active')selected @endif>Active (Visible in Store)</option>
                        <option value="inactive" @if($product->status==='inactive')selected @endif>Inactive (Hidden)</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Available Sizes (Comma-separated)</label>
                <input type="text" name="sizes" value="{{ old('sizes', $product->sizes) }}" placeholder="e.g. UK 10, UK 12, UK 14, UK 16, UK 18">
                <div class="hint">Customers will choose from these sizes on the storefront product page.</div>
            </div>

            <div class="form-group">
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                    <input type="checkbox" name="is_featured" value="1" @if(old('is_featured', $product->is_featured))checked @endif style="width:auto;">
                    <span>Feature this item on homepage hero showcase</span>
                </label>
            </div>

            <!-- Multi-Image Perspectives -->
            <div style="background: #fdfbf7; border: 1px solid #ebdccb; border-radius: 8px; padding: 18px; margin: 24px 0;">
                <h4 style="margin: 0 0 12px 0; font-size: 15px; color: #222;">Product Photos & Multi-Angle Views</h4>
                <p style="font-size: 12px; color: #666; margin-bottom: 16px;">
                    Update any of the 3 perspectives below. Customers can toggle between these on both the website and mobile app.
                </p>

                @php
                    $modelImg = $product->getGalleryItem('model') ?: $product->image_url;
                    $whiteBgImg = $product->getGalleryItem('white_bg');
                    $origImg = $product->getGalleryItem('original');
                @endphp

                <!-- 1. Model / Character View -->
                <div class="form-group" style="margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px dashed #ebdccb;">
                    <label style="font-weight: 600;">👗 1. Model / Character View (Primary Cover Photo)</label>
                    @if($modelImg)
                        <div style="display: flex; align-items: center; gap: 12px; margin: 8px 0;">
                            <img class="img-thumb" style="width:80px; height:100px; object-fit:cover; border-radius:6px; border:1px solid #ddd;" src="{{ $modelImg }}" alt="Model View">
                            <span style="font-size: 12px; color: #28a745; font-weight: 600;">✓ Active Model Photo</span>
                        </div>
                    @endif
                    <input type="file" name="image" accept="image/*">
                    <div class="hint">Upload a new photo to replace the model image (leave blank to keep current).</div>
                </div>

                <!-- 2. Studio View (White Background) -->
                <div class="form-group" style="margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px dashed #ebdccb;">
                    <label style="font-weight: 600;">⚪ 2. Studio View (Pure White Background)</label>
                    @if($whiteBgImg)
                        <div style="display: flex; align-items: center; gap: 12px; margin: 8px 0;">
                            <img class="img-thumb" style="width:80px; height:100px; object-fit:contain; background:#fff; border-radius:6px; border:1px solid #ddd;" src="{{ $whiteBgImg }}" alt="Studio View">
                            <span style="font-size: 12px; color: #28a745; font-weight: 600;">✓ Active Studio Photo</span>
                        </div>
                    @else
                        <div style="font-size: 12px; color: #888; margin: 4px 0;">No studio white-background photo uploaded yet.</div>
                    @endif
                    <input type="file" name="image_white_bg" accept="image/*">
                    <div class="hint">Upload a new studio white-background cutout photo (leave blank to keep current).</div>
                </div>

                <!-- 3. Real Shop Photo (Without White Background) -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label style="font-weight: 600;">📸 3. Real Shop Photo (Natural Ambient Light / Fabric)</label>
                    @if($origImg)
                        <div style="display: flex; align-items: center; gap: 12px; margin: 8px 0;">
                            <img class="img-thumb" style="width:80px; height:100px; object-fit:cover; border-radius:6px; border:1px solid #ddd;" src="{{ $origImg }}" alt="Real Shop Photo">
                            <span style="font-size: 12px; color: #28a745; font-weight: 600;">✓ Active Real Shop Photo</span>
                        </div>
                    @else
                        <div style="font-size: 12px; color: #888; margin: 4px 0;">No raw shop photo uploaded yet.</div>
                    @endif
                    <input type="file" name="image_original" accept="image/*">
                    <div class="hint">Upload a real-life shop or mannequin photo showing true texture (leave blank to keep current).</div>
                </div>
            </div>

            <div style="margin-top: 24px;">
                <button type="submit" class="btn btn-primary">Update Clothing Item</button>
            </div>
        </form>
    </div>
@endsection
