@php
    $gallery = $product->gallery_urls ?? [];
    $primaryUrl = $product->image_url ?: ($gallery[0]['url'] ?? asset('images/editorial/9.jpg'));
    $altUrl = null;
    if (count($gallery) > 1) {
        $altUrl = $gallery[1]['url'] ?? null;
    }
    $cardPayload = [
        'id' => $product->id,
        'name' => $product->name,
        'price' => (float) $product->price,
        'image_url' => $primaryUrl,
        'sizes' => $product->sizes_list,
    ];
    $catSlug = $product->category ? \Illuminate\Support\Str::slug($product->category->name) : 'collection';
@endphp
<div class="card-product" data-id="{{ $product->id }}" data-cat="{{ $catSlug }}" data-featured="{{ $product->is_featured ? '1' : '0' }}" data-name="{{ strtolower($product->name . ' ' . ($product->description ?? '') . ' ' . ($product->category->name ?? '')) }}">
    <div class="card-product-wrapper">
        <a href="{{ route('store.product', $product) }}" class="product-img" aria-label="{{ $product->name }}">
            <div class="ph img-product has-media {{ $altUrl ? 'has-alt' : '' }}">
                <img src="{{ $primaryUrl }}" alt="{{ $product->name }}" loading="lazy" decoding="async">
            </div>
            @if($altUrl)
                <div class="ph img-hover has-media">
                    <img src="{{ $altUrl }}" alt="{{ $product->name }} alternate view" loading="lazy" decoding="async">
                </div>
            @endif
        </a>

        <div class="on-sale-wrap">
            <span>
                @if($product->has_video)
                    <span class="on-sale-item dark">▶ Video</span>
                @endif
            </span>
            @if($product->is_featured)
                <span class="on-sale-item">Featured</span>
            @endif
        </div>

        <div class="list-product-btn">
            <button type="button" class="box-icon" onclick="openQuickView({{ $product->id }})" aria-label="Quick view">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-6.5 10-6.5S22 12 22 12s-3.6 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                <span class="tooltip">Quick View</span>
            </button>
            <button type="button" class="box-icon" onclick='addToCart(@json($cardPayload))' aria-label="Add to cart">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4.5 7.5h15l-1.2 13h-12.6z"/><path d="M8.5 7.5V6a3.5 3.5 0 0 1 7 0v1.5"/></svg>
                <span class="tooltip">Add to Bag</span>
            </button>
            <button type="button" class="box-icon" data-wish="{{ $product->id }}" onclick="toggleWishlist({{ $product->id }}, this)" aria-label="Add to wishlist">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20.3S3.5 15.1 3.5 9.2A4.7 4.7 0 0 1 12 6.5a4.7 4.7 0 0 1 8.5 2.7c0 5.9-8.5 11.1-8.5 11.1z"/></svg>
                <span class="tooltip">Wishlist</span>
            </button>
            <button type="button" class="box-icon" onclick="shareProduct('{{ route('store.product', $product) }}', '{{ addslashes($product->name) }}')" aria-label="Share">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="18" cy="5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="19" r="2.5"/><path d="m8.2 10.8 7.6-4.4M8.2 13.2l7.6 4.4"/></svg>
                <span class="tooltip">Share</span>
            </button>
        </div>
    </div>

    <div class="card-product-info">
        @if($product->category)
            <span class="cat-sub">{{ $product->category->name }}</span>
        @endif
        <a class="title" href="{{ route('store.product', $product) }}">{{ $product->name }}</a>
        <span class="price">
            @if((float) $product->price > 0)
                GH₵ {{ number_format((float) $product->price, 2) }}
            @else
                Price on WhatsApp
            @endif
        </span>
    </div>
</div>
