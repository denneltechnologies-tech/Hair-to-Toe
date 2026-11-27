@extends('store.layouts.app')

@section('title', $product->name . ' — Curves & Tees')

@push('styles')
<style>
    .product-page-container {
        max-width: 1240px;
        margin: 50px auto 80px;
        padding: 0 24px;
    }
    .product-detail-layout {
        display: grid;
        grid-template-columns: 1.05fr 1fr;
        gap: 50px;
        align-items: start;
    }
    @media (max-width: 860px) {
        .product-detail-layout { grid-template-columns: 1fr; gap: 30px; }
    }

    .product-gallery-container {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .product-gallery-frame {
        position: relative;
        border-radius: var(--radius-lg);
        overflow: hidden;
        background: #fdfbf7;
        height: 620px;
        border: 1px solid var(--border-color);
        box-shadow: var(--shadow-soft);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .product-gallery-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: opacity 0.2s ease, transform 0.3s ease;
    }
    .product-gallery-img.contain-mode {
        object-fit: contain;
        background: #ffffff;
    }
    @media (max-width: 600px) {
        .product-gallery-frame { height: 440px; }
    }

    .gallery-view-badge {
        position: absolute;
        top: 16px;
        left: 16px;
        background: rgba(25, 22, 20, 0.85);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        color: #ffffff;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        z-index: 2;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .gallery-thumbs-row {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }
    .thumb-btn {
        flex: 1;
        min-width: 120px;
        display: flex;
        align-items: center;
        gap: 10px;
        background: #ffffff;
        border: 2px solid var(--border-color);
        border-radius: 10px;
        padding: 6px 10px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: left;
    }
    .thumb-btn:hover {
        border-color: var(--primary-dark);
        background: #fdf8f2;
    }
    .thumb-btn.active {
        border-color: #c58b2b;
        background: #fdf6ec;
        box-shadow: 0 4px 14px rgba(197, 139, 43, 0.2);
    }
    .thumb-btn img {
        width: 44px;
        height: 54px;
        object-fit: cover;
        border-radius: 6px;
        background: #eee;
        flex-shrink: 0;
    }
    .thumb-btn .thumb-meta {
        display: flex;
        flex-direction: column;
    }
    .thumb-btn .thumb-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--text-main);
        line-height: 1.2;
    }
    .thumb-btn .thumb-sub {
        font-size: 11px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    .product-info-panel {
        padding: 10px 0;
    }
    .badge-category {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--primary-dark);
        margin-bottom: 8px;
        display: inline-block;
    }
    .product-heading {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 38px;
        font-weight: 700;
        line-height: 1.15;
        margin-bottom: 12px;
        color: var(--text-main);
    }
    .product-price-tag {
        font-size: 26px;
        font-weight: 800;
        color: #191614;
        margin-bottom: 20px;
    }
    .product-desc {
        font-size: 15px;
        line-height: 1.8;
        color: var(--text-muted);
        margin-bottom: 30px;
        padding-bottom: 24px;
        border-bottom: 1px solid var(--border-color);
    }

    .size-selection-area {
        margin-bottom: 30px;
    }
    .size-selection-area label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 10px;
    }
    .size-buttons-group {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .size-btn-choice {
        padding: 10px 18px;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        background: #ffffff;
        font-size: 13px;
        font-weight: 700;
        color: var(--text-main);
        cursor: pointer;
        transition: all 0.2s;
    }
    .size-btn-choice:hover, .size-btn-choice.active {
        background: #191614;
        color: #ffffff;
        border-color: #191614;
        transform: translateY(-2px);
    }

    .actions-row {
        display: flex;
        gap: 14px;
        margin-top: 24px;
        flex-wrap: wrap;
    }
    .btn-buy-now {
        flex: 1;
        min-width: 180px;
        background: var(--text-main);
        color: #ffffff;
        padding: 16px 24px;
        border-radius: var(--radius-sm);
        font-size: 15px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
    }
    .btn-buy-now:hover {
        background: #000;
        transform: translateY(-2px);
    }
    .btn-whatsapp-inquire {
        background: #25D366;
        color: #ffffff;
        padding: 16px 24px;
        border-radius: var(--radius-sm);
        font-size: 15px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.2s;
        box-shadow: 0 6px 18px rgba(37, 211, 102, 0.25);
        border: none;
        cursor: pointer;
    }
    .btn-whatsapp-inquire:hover {
        background: #1eb855;
        transform: translateY(-2px);
    }
</style>
@endpush

@section('content')
<div class="product-page-container">
    <div style="margin-bottom: 24px;">
        <a href="{{ route('store.index') }}" style="font-size: 13px; color: var(--text-muted); display: inline-flex; align-items: center; gap: 6px; font-weight: 600;">
            <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i>
            <span>Back to All Collections</span>
        </a>
    </div>

    @php
        $gallery = $product->gallery_urls;
        $primaryImg = $gallery[0]['url'] ?? $product->image_url;
        $primaryLabel = $gallery[0]['label'] ?? 'Model View';
    @endphp

    <div class="product-detail-layout">
        <!-- Interactive Multi-Angle Gallery -->
        <div class="product-gallery-container">
            <div class="product-gallery-frame">
                <span id="activeViewBadge" class="gallery-view-badge">
                    @if(str_contains(strtolower($primaryLabel), 'model')) 👗 @elseif(str_contains(strtolower($primaryLabel), 'studio')) ⚪ @else 📸 @endif
                    <span id="activeViewBadgeText">{{ $primaryLabel }}</span>
                </span>
                <img id="mainProductImg" src="{{ $primaryImg }}" alt="{{ $product->name }}" class="product-gallery-img">
            </div>

            <!-- View Switcher Thumbnails -->
            @if(count($gallery) > 1)
                <div class="gallery-thumbs-row">
                    @foreach($gallery as $index => $item)
                        @php
                            $isWhiteBg = $item['key'] === 'white_bg';
                            $icon = $item['key'] === 'model' ? '👗' : ($item['key'] === 'white_bg' ? '⚪' : '📸');
                            $subText = $item['key'] === 'model' ? 'Worn by Model' : ($item['key'] === 'white_bg' ? 'Clean Studio' : 'Natural Fabric');
                        @endphp
                        <button type="button" 
                                class="thumb-btn {{ $index === 0 ? 'active' : '' }}" 
                                onclick="switchGalleryView('{{ $item['url'] }}', '{{ $item['label'] }}', '{{ $item['key'] }}', this)">
                            <img src="{{ $item['url'] }}" alt="{{ $item['label'] }}" style="{{ $isWhiteBg ? 'object-fit: contain; background:#fff;' : '' }}">
                            <div class="thumb-meta">
                                <span class="thumb-title">{{ $icon }} {{ $item['label'] }}</span>
                                <span class="thumb-sub">{{ $subText }}</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Details -->
        <div class="product-info-panel">
            <span class="badge-category">{{ $product->category?->name ?? 'Collection' }}</span>
            <h1 class="product-heading">{{ $product->name }}</h1>
            <div class="product-price-tag">GH₵ {{ number_format((float) $product->price, 2) }}</div>
            <p class="product-desc">{{ $product->description }}</p>

            <!-- Size Selector -->
            <div class="size-selection-area">
                <label>Select Size (UK Standard):</label>
                <div class="size-buttons-group" id="productPageSizes">
                    @foreach($product->sizes_list as $index => $size)
                        <button type="button" class="size-btn-choice {{ $index === 0 ? 'active' : '' }}" onclick="selectPageSize('{{ $size }}', this)">
                            {{ $size }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Actions -->
            <div class="actions-row">
                <button type="button" class="btn-buy-now" onclick="addCurrentPageProductToCart()">
                    <i data-lucide="shopping-bag"></i>
                    <span>Add to Bag</span>
                </button>
                <button type="button" id="productPageWhatsAppBtn" onclick="openProductWhatsApp()" class="btn-whatsapp-inquire">
                    <i data-lucide="message-circle"></i>
                    <span>Order on WhatsApp</span>
                </button>
            </div>

            <!-- Perks -->
            <div style="margin-top: 36px; padding: 20px; background: #ffffff; border-radius: var(--radius-sm); border: 1px solid var(--border-color); display: flex; flex-direction: column; gap: 12px; font-size: 13px;">
                <div style="display: flex; gap: 10px; align-items: center;">
                    <i data-lucide="truck" style="color: var(--primary-dark); width: 18px;"></i>
                    <span><strong>Nationwide Ghana Dispatch:</strong> Same-day in Accra, 24-48h other regions.</span>
                </div>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <i data-lucide="store" style="color: var(--primary-dark); width: 18px;"></i>
                    <span><strong>Madina Estate Pickup:</strong> Ready within 2 hours for walk-in collection.</span>
                </div>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <i data-lucide="repeat" style="color: var(--primary-dark); width: 18px;"></i>
                    <span><strong>Easy Exchanges:</strong> Fitting support & size exchanges available.</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let chosenSize = '{{ $product->sizes_list[0] ?? "Standard" }}';
    const productName = '{{ addslashes($product->name) }}';

    function switchGalleryView(url, label, key, btn) {
        const mainImg = document.getElementById('mainProductImg');
        const badgeText = document.getElementById('activeViewBadgeText');
        const badge = document.getElementById('activeViewBadge');
        if (!mainImg) return;

        mainImg.style.opacity = '0.2';
        setTimeout(() => {
            mainImg.src = url;
            if (key === 'white_bg') {
                mainImg.classList.add('contain-mode');
            } else {
                mainImg.classList.remove('contain-mode');
            }
            mainImg.style.opacity = '1';
            if (badgeText) {
                const icon = key === 'model' ? '👗 ' : (key === 'white_bg' ? '⚪ ' : '📸 ');
                badge.innerHTML = icon + '<span>' + label + '</span>';
            }
        }, 150);

        document.querySelectorAll('.gallery-thumbs-row .thumb-btn').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
    }

    function selectPageSize(size, btn) {
        chosenSize = size;
        document.querySelectorAll('#productPageSizes button').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
    }

    function openProductWhatsApp() {
        const prod = {
            id: {{ $product->id }},
            name: '{{ addslashes($product->name) }}',
            price: {{ (float) $product->price }},
            size: chosenSize
        };
        openWhatsAppStylist(prod);
    }

    function addCurrentPageProductToCart() {
        const prod = {
            id: {{ $product->id }},
            name: '{{ addslashes($product->name) }}',
            price: {{ (float) $product->price }},
            image_url: '{{ $product->image_url }}',
            sizes: @json($product->sizes_list)
        };
        addToCart(prod, chosenSize, 1);
    }
</script>
@endpush
