@extends('admin.layouts.app')

@section('title', 'Add Clothing Item')
@section('content')
    <div class="card" style="max-width:820px;">
        <div class="page-head">
            <h3 class="page-title">Add Clothing Item</h3>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">Back to Items</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-error" style="margin-bottom:16px;">
                @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Outfit Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Sunkissed Ribbed Bodycon Midi Dress" required>
            </div>

            <div class="form-group">
                <label>Collection / Category</label>
                <select name="category_id">
                    <option value="">Select Collection</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @if(old('category_id')==$c->id)selected @endif>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Description & Sizing Fit Notes</label>
                <textarea name="description" rows="3" placeholder="Describe the fabric, stretch, silhouette, and curve-flattering details">{{ old('description') }}</textarea>
            </div>

            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Price (GH₵) *</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price') }}" placeholder="e.g. 240.00" required>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="active" @if(old('status','active')==='active')selected @endif>Active (Visible in Store)</option>
                        <option value="inactive" @if(old('status')==='inactive')selected @endif>Inactive (Hidden)</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Available Sizes (Comma-separated)</label>
                <input type="text" name="sizes" value="{{ old('sizes', 'UK 10, UK 12, UK 14, UK 16, UK 18, UK 20, UK 22') }}" placeholder="e.g. UK 10, UK 12, UK 14, UK 16">
                <div class="hint">Customers will choose from these sizes on the storefront product page.</div>
            </div>

            <div class="form-group">
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                    <input type="checkbox" name="is_featured" value="1" @if(old('is_featured'))checked @endif style="width:auto;">
                    <span>Feature this item on homepage hero showcase</span>
                </label>
            </div>

            <!-- Multi-Image Perspectives (6 Slots Total) -->
            <div style="background: #fdfbf7; border: 1px solid #ebdccb; border-radius: 10px; padding: 22px; margin: 26px 0;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 8px;">
                    <h4 style="margin: 0; font-size: 16px; color: #191614; font-weight: 700;">📸 Multi-Angle Perspectives (6 Images Total)</h4>
                    <span class="badge" style="background:#e8f4fd; color:#0c5460; font-size:11px; padding:4px 8px; border-radius:4px; font-weight:600;">2 Model • 2 Studio • 2 Real</span>
                </div>
                <p style="font-size: 12px; color: #666; margin-bottom: 20px; line-height: 1.5;">
                    Provide comprehensive perspectives so shoppers can inspect how the outfit looks on a curvy model, under clean studio lighting on pure white background, and in natural ambient shop lighting.
                </p>

                <!-- Section 1: 👗 On Model (2 Images) -->
                <div style="background:#fff; border:1px solid #eee; border-radius:8px; padding:16px; margin-bottom:16px;">
                    <h5 style="margin:0 0 10px 0; font-size:14px; color:#222; font-weight:600;">👗 1. On Model Views (2 Images)</h5>
                    <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label style="font-size:12px; font-weight:600;">Model View 1 (Primary Cover Photo) *</label>
                            <input type="file" name="image" accept="image/*">
                            <div class="hint">Main full-length model pose. Displayed on catalog listings.</div>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label style="font-size:12px; font-weight:600;">Model View 2 (Alternate Look / Angle)</label>
                            <input type="file" name="image_model_2" accept="image/*">
                            <div class="hint">Back view, side turn, or alternate styling pose on model.</div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: ⚪ Studio White Background (2 Images) -->
                <div style="background:#fff; border:1px solid #eee; border-radius:8px; padding:16px; margin-bottom:16px;">
                    <h5 style="margin:0 0 10px 0; font-size:14px; color:#222; font-weight:600;">⚪ 2. Studio Cutout Views (2 Images - Pure White Background)</h5>
                    <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label style="font-size:12px; font-weight:600;">Studio View 1 (Front Cutout)</label>
                            <input type="file" name="image_white_bg" accept="image/*">
                            <div class="hint">Front view cutout of the garment on pure white #FFF background.</div>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label style="font-size:12px; font-weight:600;">Studio View 2 (Back / Detail Cutout)</label>
                            <input type="file" name="image_white_bg_2" accept="image/*">
                            <div class="hint">Back or detail cutout on pure white #FFF background.</div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: 📸 Real Shop Photos (2 Images) -->
                <div style="background:#fff; border:1px solid #eee; border-radius:8px; padding:16px; margin-bottom:0;">
                    <h5 style="margin:0 0 10px 0; font-size:14px; color:#222; font-weight:600;">📸 3. Real Shop & Fabric Photos (2 Images - Natural Light)</h5>
                    <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label style="font-size:12px; font-weight:600;">Real Photo 1 (Natural Shop Front)</label>
                            <input type="file" name="image_original" accept="image/*">
                            <div class="hint">Raw, unedited shop hanger/mannequin photo in ambient room light.</div>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label style="font-size:12px; font-weight:600;">Real Photo 2 (Fabric & Texture Close-up)</label>
                            <input type="file" name="image_original_2" accept="image/*">
                            <div class="hint">Close-up of stitching, fabric texture, seams, and drape.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Video Showcase -->
            <div style="background: #f4f8fb; border: 1px solid #cce5ff; border-radius: 10px; padding: 22px; margin: 26px 0;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 8px;">
                    <h4 style="margin: 0; font-size: 16px; color: #004085; font-weight: 700;">🎬 Product Video Lookbook</h4>
                    <span class="badge" style="background:#004085; color:#fff; font-size:11px; padding:4px 8px; border-radius:4px; font-weight:600;">Interactive Player</span>
                </div>
                <p style="font-size: 12px; color: #555; margin-bottom: 16px; line-height: 1.5;">
                    Upload a runway clip or garment video so customers can watch the fabric flow and movement before purchasing.
                </p>

                <div class="form-group" style="margin-bottom: 16px;">
                    <label style="font-weight: 600;">Upload Video File (MP4, WebM, MOV - Max 50MB)</label>
                    <input type="file" name="video" accept="video/mp4,video/webm,video/quicktime">
                    <div class="hint">Direct video file will be hosted and served seamlessly on the product page.</div>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label style="font-weight: 600;">OR Video Streaming URL</label>
                    <input type="url" name="video_url" value="{{ old('video_url') }}" placeholder="https://cdn.example.com/videos/outfit-runway.mp4">
                    <div class="hint">Optional CDN, Cloudflare Stream, or direct video link.</div>
                </div>
            </div>

            <div style="margin-top: 24px;">
                <button type="submit" class="btn btn-primary" style="padding:12px 28px; font-size:15px;">Save Clothing Item</button>
            </div>
        </form>
    </div>
@endsection
