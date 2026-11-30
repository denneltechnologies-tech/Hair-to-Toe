@extends('admin.layouts.app')

@section('title', 'Edit Collection')
@section('content')
    <div class="card" style="max-width:680px;">
        <div class="page-head">
            <h3 class="page-title">Edit Collection: {{ $category->name }}</h3>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('store.index', ['category' => $category->id]) }}" target="_blank" class="btn btn-secondary btn-sm">View in Store ↗</a>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary btn-sm">Back to Collections</a>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-error" style="margin-bottom:16px;">
                @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data">
            @csrf @method('PATCH')

            <div class="form-group">
                <label>Collection Name *</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required>
            </div>

            <div class="form-group">
                <label>Short Description (Curated Edit)</label>
                <textarea name="description" rows="3" placeholder="Describe the style, aesthetic, or occasion for this collection">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="form-group">
                <label>Display Status</label>
                <select name="status">
                    <option value="active" @if($category->status==='active')selected @endif>Active (Visible in Store)</option>
                    <option value="inactive" @if($category->status==='inactive')selected @endif>Inactive (Hidden from Store)</option>
                </select>
            </div>

            <div style="background: #fdfbf7; border: 1px solid #ebdccb; border-radius: 10px; padding: 20px; margin: 24px 0;">
                <h4 style="margin: 0 0 10px 0; font-size: 15px; color: #191614; font-weight: 700;">📸 Collection Card Picture</h4>
                <p style="font-size: 12px; color: #666; margin-bottom: 16px;">
                    This image is displayed on the <strong>Curated Collections</strong> showcase tile on the website homepage. You can change or replace this picture at any time.
                </p>

                @php
                    $coverUrl = $category->image_url ?: ($category->image ? asset('storage/' . $category->image) : asset('storage/categories/' . Str::slug($category->name) . '.jpg'));
                @endphp

                @if($coverUrl)
                    <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 16px; background: #fff; padding: 12px; border-radius: 8px; border: 1px solid #eee;">
                        <img src="{{ $coverUrl }}" alt="{{ $category->name }}" style="width: 90px; height: 120px; object-fit: cover; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                        <div>
                            <div style="font-size: 13px; font-weight: 700; color: #28a745; margin-bottom: 4px;">✓ Current Active Picture</div>
                            <div style="font-size: 11px; color: #777; margin-bottom: 8px;">Upload a new image below to replace this picture.</div>
                            <label style="font-size: 12px; color: #dc3545; display: inline-flex; align-items: center; gap: 6px; cursor: pointer;">
                                <input type="checkbox" name="remove_image" value="1" style="width:auto;"> Remove custom image
                            </label>
                        </div>
                    </div>
                @endif

                <div class="form-group" style="margin-bottom: 0;">
                    <label style="font-weight: 600; font-size: 13px;">Upload New Picture (JPG, PNG, WebP — Max 10MB)</label>
                    <input type="file" name="image" accept="image/*">
                    <div class="hint">Recommended size: Portrait ratio (approx 800 x 1200 px). Photos of authentic Curves & Tees outfits look best!</div>
                </div>
            </div>

            <div style="margin-top: 24px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 28px; font-size: 15px;">Save Collection Changes</button>
            </div>
        </form>
    </div>
@endsection
