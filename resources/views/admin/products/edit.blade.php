@extends('admin.layouts.app')

@section('title', 'Edit Clothing Item')
@section('content')
    <div class="card" style="max-width:820px;">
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

            @php
                $gallery = is_array($product->gallery) ? $product->gallery : [];
                $getSlotUrl = function($key) use ($gallery, $product) {
                    if (isset($gallery[$key])) {
                        $p = is_array($gallery[$key]) ? ($gallery[$key]['path'] ?? null) : $gallery[$key];
                        if ($p) {
                            return (str_starts_with($p, 'http://') || str_starts_with($p, 'https://')) ? $p : asset('storage/' . $p);
                        }
                    }
                    if ($key === 'model' && $product->image_url) {
                        return $product->image_url;
                    }
                    return null;
                };

                $model1 = $getSlotUrl('model');
                $model2 = $getSlotUrl('model_2');
                $whiteBg1 = $getSlotUrl('white_bg');
                $whiteBg2 = $getSlotUrl('white_bg_2');
                $orig1 = $getSlotUrl('original');
                $orig2 = $getSlotUrl('original_2');
            @endphp

            <!-- Multi-Image Perspectives (6 Slots Total) -->
            <div style="background: #fdfbf7; border: 1px solid #ebdccb; border-radius: 10px; padding: 22px; margin: 26px 0;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 8px;">
                    <h4 style="margin: 0; font-size: 16px; color: #191614; font-weight: 700;">📸 Manage 6 Photo Perspectives</h4>
                    <span class="badge" style="background:#e8f4fd; color:#0c5460; font-size:11px; padding:4px 8px; border-radius:4px; font-weight:600;">2 Model • 2 Studio • 2 Real</span>
                </div>
                <p style="font-size: 12px; color: #666; margin-bottom: 20px; line-height: 1.5;">
                    Change, replace, or remove any of the 6 perspectives. Customers can switch between all available angles interactively on the product page.
                </p>

                <!-- Section 1: 👗 On Model (2 Images) -->
                <div style="background:#fff; border:1px solid #eee; border-radius:8px; padding:18px; margin-bottom:18px;">
                    <h5 style="margin:0 0 12px 0; font-size:14px; color:#222; font-weight:600;">👗 1. On Model Views (2 Images)</h5>
                    <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 20px;">
                        <!-- Slot 1: Model 1 -->
                        <div class="form-group" style="margin-bottom:0;">
                            <label style="font-size:12px; font-weight:600;">Model View 1 (Primary Cover Photo)</label>
                            @if($model1)
                                <div style="display: flex; align-items: center; gap: 12px; margin: 8px 0;">
                                    <img src="{{ $model1 }}" alt="Model 1" style="width:70px; height:90px; object-fit:cover; border-radius:6px; border:1px solid #ddd;">
                                    <span style="font-size: 11px; color: #28a745; font-weight: 600;">✓ Active Cover</span>
                                </div>
                            @endif
                            <input type="file" name="image" accept="image/*">
                            <div class="hint">Upload to replace Model View 1 (leave blank to keep current).</div>
                        </div>

                        <!-- Slot 2: Model 2 -->
                        <div class="form-group" style="margin-bottom:0;">
                            <label style="font-size:12px; font-weight:600;">Model View 2 (Alternate Pose / Look)</label>
                            @if($model2)
                                <div style="display: flex; align-items: center; gap: 12px; margin: 8px 0;">
                                    <img src="{{ $model2 }}" alt="Model 2" style="width:70px; height:90px; object-fit:cover; border-radius:6px; border:1px solid #ddd;">
                                    <label style="font-size: 11px; color: #dc3545; display:flex; align-items:center; gap:4px; cursor:pointer;">
                                        <input type="checkbox" name="remove_model_2" value="1" style="width:auto;"> Remove photo
                                    </label>
                                </div>
                            @else
                                <div style="font-size: 11px; color: #888; margin: 4px 0;">No alternate model photo uploaded.</div>
                            @endif
                            <input type="file" name="image_model_2" accept="image/*">
                            <div class="hint">Upload to replace or add Model View 2.</div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: ⚪ Studio White Background (2 Images) -->
                <div style="background:#fff; border:1px solid #eee; border-radius:8px; padding:18px; margin-bottom:18px;">
                    <h5 style="margin:0 0 12px 0; font-size:14px; color:#222; font-weight:600;">⚪ 2. Studio Cutout Views (2 Images - Pure White Background)</h5>
                    <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 20px;">
                        <!-- Slot 3: Studio 1 -->
                        <div class="form-group" style="margin-bottom:0;">
                            <label style="font-size:12px; font-weight:600;">Studio View 1 (Front Cutout)</label>
                            @if($whiteBg1)
                                <div style="display: flex; align-items: center; gap: 12px; margin: 8px 0;">
                                    <img src="{{ $whiteBg1 }}" alt="Studio 1" style="width:70px; height:90px; object-fit:contain; background:#fff; border-radius:6px; border:1px solid #ddd;">
                                    <label style="font-size: 11px; color: #dc3545; display:flex; align-items:center; gap:4px; cursor:pointer;">
                                        <input type="checkbox" name="remove_white_bg" value="1" style="width:auto;"> Remove photo
                                    </label>
                                </div>
                            @else
                                <div style="font-size: 11px; color: #888; margin: 4px 0;">No studio front photo uploaded.</div>
                            @endif
                            <input type="file" name="image_white_bg" accept="image/*">
                            <div class="hint">Upload to replace Studio View 1.</div>
                        </div>

                        <!-- Slot 4: Studio 2 -->
                        <div class="form-group" style="margin-bottom:0;">
                            <label style="font-size:12px; font-weight:600;">Studio View 2 (Back / Detail Cutout)</label>
                            @if($whiteBg2)
                                <div style="display: flex; align-items: center; gap: 12px; margin: 8px 0;">
                                    <img src="{{ $whiteBg2 }}" alt="Studio 2" style="width:70px; height:90px; object-fit:contain; background:#fff; border-radius:6px; border:1px solid #ddd;">
                                    <label style="font-size: 11px; color: #dc3545; display:flex; align-items:center; gap:4px; cursor:pointer;">
                                        <input type="checkbox" name="remove_white_bg_2" value="1" style="width:auto;"> Remove photo
                                    </label>
                                </div>
                            @else
                                <div style="font-size: 11px; color: #888; margin: 4px 0;">No studio back photo uploaded.</div>
                            @endif
                            <input type="file" name="image_white_bg_2" accept="image/*">
                            <div class="hint">Upload to replace Studio View 2.</div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: 📸 Real Shop Photos (2 Images) -->
                <div style="background:#fff; border:1px solid #eee; border-radius:8px; padding:18px; margin-bottom:0;">
                    <h5 style="margin:0 0 12px 0; font-size:14px; color:#222; font-weight:600;">📸 3. Real Shop & Fabric Photos (2 Images - Natural Light)</h5>
                    <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 20px;">
                        <!-- Slot 5: Real 1 -->
                        <div class="form-group" style="margin-bottom:0;">
                            <label style="font-size:12px; font-weight:600;">Real Photo 1 (Natural Shop Front)</label>
                            @if($orig1)
                                <div style="display: flex; align-items: center; gap: 12px; margin: 8px 0;">
                                    <img src="{{ $orig1 }}" alt="Real 1" style="width:70px; height:90px; object-fit:cover; border-radius:6px; border:1px solid #ddd;">
                                    <label style="font-size: 11px; color: #dc3545; display:flex; align-items:center; gap:4px; cursor:pointer;">
                                        <input type="checkbox" name="remove_original" value="1" style="width:auto;"> Remove photo
                                    </label>
                                </div>
                            @else
                                <div style="font-size: 11px; color: #888; margin: 4px 0;">No raw shop photo uploaded.</div>
                            @endif
                            <input type="file" name="image_original" accept="image/*">
                            <div class="hint">Upload to replace Real Photo 1.</div>
                        </div>

                        <!-- Slot 6: Real 2 -->
                        <div class="form-group" style="margin-bottom:0;">
                            <label style="font-size:12px; font-weight:600;">Real Photo 2 (Fabric & Detail)</label>
                            @if($orig2)
                                <div style="display: flex; align-items: center; gap: 12px; margin: 8px 0;">
                                    <img src="{{ $orig2 }}" alt="Real 2" style="width:70px; height:90px; object-fit:cover; border-radius:6px; border:1px solid #ddd;">
                                    <label style="font-size: 11px; color: #dc3545; display:flex; align-items:center; gap:4px; cursor:pointer;">
                                        <input type="checkbox" name="remove_original_2" value="1" style="width:auto;"> Remove photo
                                    </label>
                                </div>
                            @else
                                <div style="font-size: 11px; color: #888; margin: 4px 0;">No fabric close-up photo uploaded.</div>
                            @endif
                            <input type="file" name="image_original_2" accept="image/*">
                            <div class="hint">Upload to replace Real Photo 2.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Video Showcase -->
            <div style="background: #f4f8fb; border: 1px solid #cce5ff; border-radius: 10px; padding: 22px; margin: 26px 0;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 8px;">
                    <h4 style="margin: 0; font-size: 16px; color: #004085; font-weight: 700;">🎬 Product Video Lookbook</h4>
                    @if($product->has_video)
                        <span class="badge" style="background:#28a745; color:#fff; font-size:11px; padding:4px 8px; border-radius:4px; font-weight:600;">✓ Active Video</span>
                    @else
                        <span class="badge" style="background:#6c757d; color:#fff; font-size:11px; padding:4px 8px; border-radius:4px; font-weight:600;">No Video</span>
                    @endif
                </div>
                <p style="font-size: 12px; color: #555; margin-bottom: 16px; line-height: 1.5;">
                    Upload a runway clip or garment video so customers can watch the fabric flow and movement before purchasing.
                </p>

                @if($product->video_stream_url)
                    <div style="margin-bottom: 16px; background: #000; border-radius: 8px; overflow: hidden; max-width: 320px;">
                        <video src="{{ $product->video_stream_url }}" controls style="width: 100%; max-height: 200px; display: block;"></video>
                        <div style="padding: 8px 12px; background: #191614; display: flex; justify-content: space-between; align-items: center;">
                            <span style="color:#aaa; font-size: 11px;">Current Video Player</span>
                            <label style="color:#ff6b6b; font-size: 11px; display: flex; align-items: center; gap: 4px; cursor: pointer;">
                                <input type="checkbox" name="remove_video" value="1" style="width:auto;"> Remove Video
                            </label>
                        </div>
                    </div>
                @endif

                <div class="form-group" style="margin-bottom: 16px;">
                    <label style="font-weight: 600;">Upload Replacement Video File (MP4, WebM, MOV - Max 50MB)</label>
                    <input type="file" name="video" accept="video/mp4,video/webm,video/quicktime">
                    <div class="hint">Upload a new video to replace the existing one (leave blank to keep current).</div>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label style="font-weight: 600;">OR Video Streaming URL</label>
                    <input type="url" name="video_url" value="{{ old('video_url', $product->video_url) }}" placeholder="https://cdn.example.com/videos/outfit-runway.mp4">
                    <div class="hint">Optional CDN, Cloudflare Stream, or direct video link.</div>
                </div>
            </div>

            <div style="margin-top: 24px;">
                <button type="submit" class="btn btn-primary" style="padding:12px 28px; font-size:15px;">Update Clothing Item</button>
            </div>
        </form>
    </div>
@endsection
