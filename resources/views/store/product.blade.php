@extends('store.layouts.app')

@section('title', $product->name . ' — Hair To Toe Beauty Palace')
@section('active_nav', 'shop')

@section('content')
    @php
        $gallery = $product->gallery_urls ?? [];
        $mediaItems = [];
        foreach ($gallery as $item) {
            $mediaItems[] = [
                'type' => 'image',
                'key' => $item['key'] ?? 'model',
                'label' => $item['label'] ?? 'On Model',
                'url' => $item['url'],
                'contain' => str_contains((string) ($item['key'] ?? ''), 'white_bg'),
            ];
        }
        if (empty($mediaItems)) {
            $mediaItems[] = [
                'type' => 'image',
                'key' => 'model',
                'label' => '✨ Unit View',
                'url' => $product->image_url ?: asset('images/editorial/9.jpg'),
                'contain' => false,
            ];
        }
        if ($product->has_video && $product->video_stream_url) {
            $mediaItems[] = [
                'type' => 'video',
                'key' => 'video',
                'label' => '🎬 Runway Video',
                'url' => $product->video_stream_url,
                'contain' => false,
            ];
        }

        $sizes = $product->sizes_list ?: ['14"', '16"', '18"', '20"'];
        $firstSize = $sizes[0] ?? '18"';
        $primaryImg = $mediaItems[0]['url'];
        $unitPrice = (float) $product->price;
    @endphp

    <!-- Breadcrumb + Prev / Next Product -->
    <div class="tf-breadcrumb">
        <div class="tf-breadcrumb-list left">
            <a href="{{ route('store.index') }}">Home</a>
            <span class="sep">›</span>
            <a href="{{ route('store.shop') }}">Shop</a>
            @if($product->category)
                <span class="sep">›</span>
                <a href="{{ route('store.shop', ['category' => $product->category->id]) }}">{{ $product->category->name }}</a>
            @endif
            <span class="sep">›</span>
            <span>{{ $product->name }}</span>
        </div>
        <div class="tf-breadcrumb-prev-next">
            @if($prevProduct)
                <a href="{{ route('store.product', $prevProduct) }}" title="Previous: {{ $prevProduct->name }}" aria-label="Previous product">‹</a>
            @endif
            <a href="{{ route('store.shop') }}" aria-label="Back to shop">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="7" height="7"/><rect x="13" y="4" width="7" height="7"/><rect x="4" y="13" width="7" height="7"/><rect x="13" y="13" width="7" height="7"/></svg>
            </a>
            @if($nextProduct)
                <a href="{{ route('store.product', $nextProduct) }}" title="Next: {{ $nextProduct->name }}" aria-label="Next product">›</a>
            @endif
        </div>
    </div>

    <!-- Main Product Showcase (6 Angles + Video) -->
    <section class="container tf-main-product">
        <div class="tf-product-media-wrap">
            <div class="tf-product-media-thumbs" id="thumbs">
                @foreach($mediaItems as $idx => $m)
                    <button type="button" class="{{ $idx === 0 ? 'active' : '' }}" data-idx="{{ $idx }}" aria-label="{{ $m['label'] }}">
                        @if($m['type'] === 'video')
                            <div class="ph plain" style="background:#1a1517;color:#fff;">
                                <div style="z-index:2;display:flex;flex-direction:column;align-items:center;gap:4px;">
                                    <span style="font-size:22px;">▶</span>
                                    <span style="font-size:10px;font-weight:700;letter-spacing:.04em;">VIDEO</span>
                                </div>
                            </div>
                        @else
                            <div class="ph has-media {{ $m['contain'] ? 'contain' : '' }}">
                                <img src="{{ $m['url'] }}" alt="{{ $m['label'] }}" loading="lazy" decoding="async">
                            </div>
                            <span class="thumb-tag">{{ preg_replace('/^[^\w]+/u', '', $m['label']) }}</span>
                        @endif
                    </button>
                @endforeach
            </div>

            <div class="tf-product-media-main">
                <span class="media-view-pill" id="activeMediaBadge">{{ $mediaItems[0]['label'] }}</span>
                <div class="ph has-media {{ $mediaItems[0]['contain'] ? 'contain' : '' }}" id="mainMediaFrame">
                    <img id="mainProductImg" src="{{ $primaryImg }}" alt="{{ $product->name }}" fetchpriority="high" decoding="async">
                    @if($product->has_video && $product->video_stream_url)
                        <video id="mainProductVideo" src="{{ $product->video_stream_url }}" controls playsinline loop style="display:none;background:#000;"></video>
                    @endif
                </div>
                @if(count($mediaItems) > 1)
                    <div class="media-arrows">
                        <button type="button" id="mPrev" aria-label="Previous angle">‹</button>
                        <button type="button" id="mNext" aria-label="Next angle">›</button>
                    </div>
                @endif
            </div>
        </div>

        <div class="tf-product-info-list">
            @if($product->category)
                <div style="margin-bottom:-18px;">
                    <a href="{{ route('store.shop', ['category' => $product->category->id]) }}" style="font-size:12px;text-transform:uppercase;letter-spacing:.12em;color:var(--text-2);font-weight:600;">
                        {{ $product->category->name }}
                    </a>
                </div>
            @endif

            <div class="tf-product-info-title">
                <h5>{{ $product->name }}</h5>
            </div>

            <div class="tf-product-info-price">
                <span class="price-on-sale">
                    @if($unitPrice > 0)
                        GH₵ {{ number_format($unitPrice, 2) }}
                    @else
                        Price on WhatsApp
                    @endif
                </span>
            </div>

            @if($product->description)
                <p class="text-2" style="line-height:1.7;margin-top:-6px;">{{ $product->description }}</p>
            @endif

            <div>
                <div class="variant-picker-label">Size: <b id="sizeLbl">{{ $firstSize }}</b></div>
                <div class="variant-picker-values" id="sizesPicker">
                    @foreach($sizes as $idx => $s)
                        <button type="button" class="style-text {{ $idx === 0 ? 'active' : '' }}" data-size="{{ $s }}">{{ $s }}</button>
                    @endforeach
                </div>
            </div>

            <div>
                <div class="quantity-title">Quantity</div>
                <div class="wg-quantity">
                    <button type="button" id="qMinus" aria-label="Decrease">−</button>
                    <input id="qtyInput" value="1" inputmode="numeric" aria-label="Quantity">
                    <button type="button" id="qPlus" aria-label="Increase">+</button>
                </div>
            </div>

            <div>
                <div class="tf-product-info-buy-button">
                    <button type="button" class="tf-btn btn-fill btn-add-to-cart w-100" id="addBtn">
                        <span>Add to cart</span>
                        @if($unitPrice > 0)
                            <span>-&nbsp;<span id="addPrice">GH₵ {{ number_format($unitPrice, 2) }}</span></span>
                        @endif
                    </button>
                    <button type="button" class="tf-btn btn-buy-now w-100" id="buyNow">
                        Order on WhatsApp
                    </button>
                </div>

                <div class="square-icons">
                    <button type="button" class="box-icon" data-wish="{{ $product->id }}" onclick="toggleWishlist({{ $product->id }}, this)" aria-label="Add to wishlist">
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20.3S3.5 15.1 3.5 9.2A4.7 4.7 0 0 1 12 6.5a4.7 4.7 0 0 1 8.5 2.7c0 5.9-8.5 11.1-8.5 11.1z"/></svg>
                        <span class="tooltip">Add to Wishlist</span>
                    </button>
                </div>
            </div>

            <div class="tf-product-info-extra-link">
                <button type="button" id="askBtn">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.6.3-1 .9-1 1.5V14M12 17h.01"/></svg>
                    <span>Ask a question</span>
                </button>
                <button type="button" onclick="shareProduct(window.location.href, '{{ addslashes($product->name) }}')">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="18" cy="5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="19" r="2.5"/><path d="m8.2 10.8 7.6-4.4M8.2 13.2l7.6 4.4"/></svg>
                    <span>Share</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Product Information Tabs -->
    <section class="container">
        <div class="widget-tabs">
            <div class="widget-menu-tab" id="ptabs">
                <button type="button" class="active" data-t="0">Description</button>
                <button type="button" data-t="1">Delivery</button>
                <button type="button" data-t="2">Exchanges</button>
            </div>
            <div class="widget-content-tab">
                <div class="widget-content-inner active">
                    <p>{{ $product->description ?: ($product->name . ' — 100% virgin hair curated by Hair To Toe Beauty Palace, Accra.') }}</p>
                </div>
                <div class="widget-content-inner">
                    <p>Same-day rider dispatch across Accra, nationwide across Ghana, and DHL worldwide shipping. Ask on WhatsApp (055 842 0080 / 054 372 3752) for the exact delivery cost to your location.</p>
                </div>
                <div class="widget-content-inner">
                    <p>Unworn units with intact, uncut lace may be exchanged within 48 hours. Custom-colored or installed units are final sale.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- You May Also Like Rail -->
    @if($relatedProducts->isNotEmpty())
        <section class="container" style="padding-bottom:80px">
            <h3 class="section-title-center wow">You may also like</h3>
            <div class="rail-wrap">
                <div class="rail" id="relatedRail">
                    @foreach($relatedProducts as $rel)
                        @include('store.partials.product-card', ['product' => $rel])
                    @endforeach
                </div>
                <div class="rail-nav">
                    <button type="button" data-rail-prev="relatedRail" aria-label="Previous">‹</button>
                    <button type="button" data-rail-next="relatedRail" aria-label="Next">›</button>
                </div>
            </div>
        </section>
    @endif

    <!-- Recently Viewed Rail -->
    <section class="container is-hidden" style="padding-bottom:80px" id="recentWrap">
        <h3 class="section-title-center wow">Recently Viewed</h3>
        <div class="rail-wrap">
            <div class="rail" id="recentRail"></div>
            <div class="rail-nav">
                <button type="button" data-rail-prev="recentRail" aria-label="Previous">‹</button>
                <button type="button" data-rail-next="recentRail" aria-label="Next">›</button>
            </div>
        </div>
    </section>

    <!-- Sticky Bottom Add-to-Cart Bar -->
    <div class="tf-sticky-btn-atc" id="stickyAtc">
        <div class="container inner">
            <div class="tf-sticky-atc-product">
                <div class="ph has-media">
                    <img src="{{ $primaryImg }}" alt="{{ $product->name }}">
                </div>
                <div class="t">
                    <div class="sticky-prod-name">{{ $product->name }}</div>
                    <div class="text-primary" style="font-weight:700;">
                        {{ $unitPrice > 0 ? 'GH₵ ' . number_format($unitPrice, 2) : 'Price on WhatsApp' }}
                    </div>
                </div>
            </div>
            <div class="tf-sticky-atc-infos">
                <select id="sSize" aria-label="Size">
                    @foreach($sizes as $idx => $s)
                        <option value="{{ $s }}" {{ $idx === 0 ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
                <div class="wg-quantity">
                    <button type="button" id="sMinus" aria-label="Decrease">−</button>
                    <input id="sQty" value="1" aria-label="Quantity">
                    <button type="button" id="sPlus" aria-label="Increase">+</button>
                </div>
                <button type="button" class="tf-btn btn-fill" id="sAdd" style="height:46px">Add to cart</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const media = @json($mediaItems);
        const prodData = {
            id: {{ $product->id }},
            name: @json($product->name),
            price: {{ $unitPrice }},
            image_url: @json($primaryImg),
            sizes: @json($sizes),
            category: @json($product->category?->name)
        };

        /* 1. Multi-Angle + Video Gallery */
        let gi = 0;
        const thumbs = document.getElementById('thumbs');
        const mainFrame = document.getElementById('mainMediaFrame');
        const mainImg = document.getElementById('mainProductImg');
        const mainVideo = document.getElementById('mainProductVideo');
        const badge = document.getElementById('activeMediaBadge');

        function showMedia(index) {
            gi = (index + media.length) % media.length;
            const item = media[gi];
            if (badge) badge.textContent = item.label;
            if (thumbs) {
                thumbs.querySelectorAll('button').forEach((b, k) => b.classList.toggle('active', k === gi));
            }
            if (item.type === 'video' && mainVideo) {
                if (mainImg) mainImg.style.display = 'none';
                mainFrame.classList.remove('contain');
                mainVideo.style.display = 'block';
                mainVideo.play().catch(() => {});
            } else {
                if (mainVideo) {
                    mainVideo.pause();
                    mainVideo.style.display = 'none';
                }
                if (mainImg) {
                    mainImg.style.display = 'block';
                    mainImg.src = item.url;
                }
                mainFrame.classList.toggle('contain', !!item.contain);
            }
        }

        if (thumbs) {
            thumbs.addEventListener('click', (e) => {
                const b = e.target.closest('button[data-idx]');
                if (b) showMedia(Number(b.dataset.idx));
            });
        }
        const mPrev = document.getElementById('mPrev');
        const mNext = document.getElementById('mNext');
        if (mPrev) mPrev.addEventListener('click', () => showMedia(gi - 1));
        if (mNext) mNext.addEventListener('click', () => showMedia(gi + 1));

        /* 2. Size & Quantity Sync */
        let chosenSize = @json($firstSize);
        const sizesPicker = document.getElementById('sizesPicker');
        const sizeLbl = document.getElementById('sizeLbl');
        const sSize = document.getElementById('sSize');
        const qtyInput = document.getElementById('qtyInput');
        const sQty = document.getElementById('sQty');
        const addPrice = document.getElementById('addPrice');

        function getQty() {
            return Math.max(1, parseInt(qtyInput.value, 10) || 1);
        }

        function syncPriceLabel() {
            const q = getQty();
            if (sQty) sQty.value = q;
            if (addPrice && prodData.price > 0) {
                addPrice.textContent = formatMoney(prodData.price * q);
            }
        }

        if (sizesPicker) {
            sizesPicker.addEventListener('click', (e) => {
                const b = e.target.closest('button[data-size]');
                if (!b) return;
                chosenSize = b.dataset.size;
                sizesPicker.querySelectorAll('button').forEach(x => x.classList.toggle('active', x === b));
                if (sizeLbl) sizeLbl.textContent = chosenSize;
                if (sSize) sSize.value = chosenSize;
            });
        }
        if (sSize) {
            sSize.addEventListener('change', (e) => {
                chosenSize = e.target.value;
                if (sizeLbl) sizeLbl.textContent = chosenSize;
                if (sizesPicker) {
                    sizesPicker.querySelectorAll('button').forEach(x => x.classList.toggle('active', x.dataset.size === chosenSize));
                }
            });
        }

        document.getElementById('qMinus')?.addEventListener('click', () => { qtyInput.value = Math.max(1, getQty() - 1); syncPriceLabel(); });
        document.getElementById('qPlus')?.addEventListener('click', () => { qtyInput.value = Math.min(20, getQty() + 1); syncPriceLabel(); });
        qtyInput?.addEventListener('input', syncPriceLabel);

        document.getElementById('sMinus')?.addEventListener('click', () => { qtyInput.value = Math.max(1, getQty() - 1); syncPriceLabel(); });
        document.getElementById('sPlus')?.addEventListener('click', () => { qtyInput.value = Math.min(20, getQty() + 1); syncPriceLabel(); });
        sQty?.addEventListener('input', () => { qtyInput.value = Math.max(1, parseInt(sQty.value, 10) || 1); syncPriceLabel(); });

        /* 3. Add to Cart & WhatsApp Order */
        document.getElementById('addBtn')?.addEventListener('click', () => addToCart(prodData, chosenSize, getQty(), true));
        document.getElementById('sAdd')?.addEventListener('click', () => addToCart(prodData, chosenSize, getQty(), true));

        const buyNow = document.getElementById('buyNow');
        if (buyNow) {
            buyNow.addEventListener('click', () => {
                openWhatsAppStylist({
                    id: prodData.id,
                    name: prodData.name,
                    price: prodData.price * getQty(),
                    size: chosenSize
                });
            });
        }

        document.getElementById('askBtn')?.addEventListener('click', () => {
            openWhatsAppStylist({
                id: prodData.id,
                name: prodData.name,
                price: prodData.price,
                size: chosenSize
            });
        });

        /* 4. Tabs */
        const ptabs = document.getElementById('ptabs');
        if (ptabs) {
            ptabs.addEventListener('click', (e) => {
                const b = e.target.closest('button[data-t]');
                if (!b) return;
                const idx = Number(b.dataset.t);
                ptabs.querySelectorAll('button').forEach(x => x.classList.toggle('active', x === b));
                document.querySelectorAll('.widget-content-inner').forEach((c, k) => c.classList.toggle('active', k === idx));
            });
        }

        /* 5. Sticky ATC Observer */
        const sticky = document.getElementById('stickyAtc');
        if (sticky && buyNow && 'IntersectionObserver' in window) {
            new IntersectionObserver(([en]) => {
                const show = !en.isIntersecting && en.boundingClientRect.top < 0;
                sticky.classList.toggle('show', show);
                document.body.classList.toggle('has-sticky-atc', show);
            }).observe(buyNow);
        }

        /* 6. Recently Viewed + Rail Navigation */
        const others = recentViewed.filter(x => Number(x.id) !== prodData.id);
        const recentWrap = document.getElementById('recentWrap');
        const recentRail = document.getElementById('recentRail');
        if (others.length && recentWrap && recentRail) {
            recentWrap.classList.remove('is-hidden');
            recentRail.innerHTML = others.map(p => `
                <div class="card-product">
                    <div class="card-product-wrapper">
                        <a href="/product/${p.id}" class="product-img">
                            <div class="ph img-product has-media"><img src="${p.image_url || '/images/editorial/9.jpg'}" alt="${p.name}" loading="lazy"></div>
                        </a>
                    </div>
                    <div class="card-product-info">
                        <a class="title" href="/product/${p.id}">${p.name}</a>
                        <span class="price">${formatMoney(p.price)}</span>
                    </div>
                </div>
            `).join('');
        }
        trackRecentProduct(prodData);

        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-rail-prev],[data-rail-next]');
            if (!btn) return;
            const id = btn.dataset.railPrev || btn.dataset.railNext;
            const rail = document.getElementById(id);
            if (!rail) return;
            const step = rail.firstElementChild ? rail.firstElementChild.getBoundingClientRect().width + 30 : 300;
            rail.scrollBy({ left: btn.dataset.railPrev ? -step : step, behavior: 'smooth' });
        });
    })();
</script>
@endpush
