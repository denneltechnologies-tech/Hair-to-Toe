@extends('store.layouts.app')

@section('title', 'Curves & Tees | Luxury Boutique, Madina, Accra')
@section('header_mode', 'home')
@section('active_nav', 'home')

@section('content')
    @php
        $slidesToRender = $heroSlides;
        if ($slidesToRender->isEmpty()) {
            $slidesToRender = collect([
                (object) [
                    'title' => 'Quality *every time*',
                    'subtitle' => 'Dresses, sets and jumpsuits from Madina.',
                    'media_type' => 'image',
                    'image_url' => asset('images/editorial/9.jpg'),
                    'embed_video_url' => null,
                    'button_text' => 'Shop dresses',
                    'button_link' => route('store.shop'),
                ],
                (object) [
                    'title' => 'Ruffles in white',
                    'subtitle' => 'Shirt dresses and tiered minis.',
                    'media_type' => 'image',
                    'image_url' => asset('images/editorial/8.jpg'),
                    'embed_video_url' => null,
                    'button_text' => 'Shop whites',
                    'button_link' => route('store.shop', ['q' => 'white']),
                ],
                (object) [
                    'title' => 'Delivered worldwide',
                    'subtitle' => 'Visit us in Madina or order on WhatsApp.',
                    'media_type' => 'image',
                    'image_url' => asset('images/editorial/7.jpg'),
                    'embed_video_url' => null,
                    'button_text' => 'Find us',
                    'button_link' => route('store.contact'),
                ],
            ]);
        }

        $formatHeroHeading = function (string $raw): string {
            $escaped = e($raw);
            $withEm = preg_replace('/\*([^*]+)\*/', '<em>$1</em>', $escaped);
            if (!str_contains($withEm, '<br>')) {
                $words = explode(' ', $withEm, 2);
                if (count($words) === 2 && mb_strlen(strip_tags($raw)) <= 28) {
                    return $words[0] . '<br>' . $words[1];
                }
            }
            return $withEm;
        };

        $chipCategories = $categories->filter(fn($c) => ($c->products_count ?? 0) > 0)->take(6);
    @endphp

    <!-- Split Hero Slideshow -->
    <section class="tf-slideshow" aria-label="Featured">
        @foreach($slidesToRender as $idx => $slide)
            @php
                $btnHref = $slide->button_link ?: route('store.shop');
                if ($btnHref === '#catalog' || $btnHref === '#collections') {
                    $btnHref = route('store.shop');
                }
                $imgSrc = $slide->image_url ?? asset('images/editorial/' . ([9, 8, 7][$idx % 3]) . '.jpg');
            @endphp
            <div class="slide {{ $idx === 0 ? 'active' : '' }}">
                <div class="box-content">
                    <h1 class="heading fade-item fade-item-1">{!! $formatHeroHeading($slide->title ?? 'Quality *every time*') !!}</h1>
                    @if(!empty($slide->subtitle))
                        <p class="fade-item fade-item-2">{{ $slide->subtitle }}</p>
                    @endif
                    <a href="{{ $btnHref }}" class="tf-btn btn-white btn-lg always-arrow fade-item fade-item-3">
                        <span>{{ $slide->button_text ?: 'Shop dresses' }}</span>
                        <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
                    </a>
                </div>
                <div class="ph has-media">
                    @if(($slide->media_type ?? 'image') === 'video' && !empty($slide->embed_video_url))
                        <video src="{{ $slide->embed_video_url }}" autoplay muted loop playsinline></video>
                    @else
                        <img src="{{ $imgSrc }}" alt="{{ strip_tags($slide->title ?? 'Curves and Tees') }}" @if($idx === 0) fetchpriority="high" @else loading="lazy" @endif decoding="async">
                    @endif
                </div>
            </div>
        @endforeach
        <div class="slide-dots" id="dots"></div>
    </section>

    <!-- Season / Curated Collection Circles -->
    @if($categories->isNotEmpty())
        <section class="season" id="collections">
            <div class="container">
                <div class="head wow">
                    <h3>Shop the collection</h3>
                    <div class="sw-nav">
                        <button type="button" id="cPrev" aria-label="Previous">‹</button>
                        <button type="button" id="cNext" aria-label="Next">›</button>
                    </div>
                </div>
                <div class="circle-track wow" id="circles">
                    @foreach($categories as $k => $cat)
                        @php
                            $catImg = $cat->image_url
                                ?: asset('storage/categories/' . \Illuminate\Support\Str::slug($cat->name) . '.jpg');
                        @endphp
                        <div class="collection-item-circle">
                            <a class="collection-image" href="{{ route('store.shop', ['category' => $cat->id]) }}">
                                <div class="ph has-media">
                                    <img src="{{ $catImg }}?v=20261203_s3" alt="{{ $cat->name }}" loading="lazy" decoding="async" onerror="this.src='{{ asset('images/editorial/' . (($k % 11) + 1) . '.jpg') }}'">
                                </div>
                            </a>
                            <div class="collection-content">
                                <a class="collection-title" href="{{ route('store.shop', ['category' => $cat->id]) }}">{{ $cat->name }}</a>
                                @if(($cat->products_count ?? 0) > 0)
                                    <div class="collection-count">{{ $cat->products_count }} {{ \Illuminate\Support\Str::plural('piece', $cat->products_count) }}</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Featured Filter Section: Quality you can feel -->
    <section class="pt-feature container" id="feature">
        <h3 class="section-title-center wow">Quality you can feel</h3>
        <p class="lede">Dresses, sets and jumpsuits from the Madina boutique. Pick a piece and WhatsApp to order.</p>

        <div class="chips" id="fChips">
            <button type="button" data-f="all" class="active">Everything</button>
            <button type="button" data-tag="white">Whites</button>
            <button type="button" data-tag="bright">Brights</button>
            <button type="button" data-tag="print">Prints</button>
            <button type="button" data-tag="ruffle">Ruffles</button>
            @foreach($chipCategories as $chipCat)
                <button type="button" data-f="{{ \Illuminate\Support\Str::slug($chipCat->name) }}">{{ $chipCat->name }}</button>
            @endforeach
        </div>

        @if($allProducts->isEmpty())
            <div class="empty-state">
                <p class="text-2">New pieces are arriving soon at our Madina boutique.</p>
            </div>
        @else
            <div class="grid-layout" id="fGrid">
                @foreach($allProducts as $idx => $product)
                    <div class="f-item {{ $idx >= 8 ? 'is-hidden' : '' }}" data-item-cat="{{ $product->category ? \Illuminate\Support\Str::slug($product->category->name) : 'collection' }}" data-item-title="{{ strtolower($product->name) }}" data-item-text="{{ strtolower($product->name . ' ' . ($product->description ?? '')) }}">
                        @include('store.partials.product-card', ['product' => $product])
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <!-- Tabbed Arrivals & Featured Styles -->
    @if($allProducts->isNotEmpty())
        <section class="arrivals-section">
            <div class="container">
                <div class="widget-tab-3 wow" role="tablist">
                    <button type="button" class="active" data-tab="new" role="tab">New arrivals</button>
                    <button type="button" data-tab="best" role="tab">Ruffles we love</button>
                </div>

                <div class="grid-layout" id="tabGrid">
                    @foreach($allProducts as $idx => $product)
                        <div class="tab-item {{ $idx >= 8 ? 'is-hidden' : '' }}" data-is-best="{{ $product->is_featured ? '1' : '0' }}">
                            @include('store.partials.product-card', ['product' => $product])
                        </div>
                    @endforeach
                </div>

                @if($allProducts->count() > 8)
                    <div class="loading-more" id="loader">
                        <button type="button" class="box" id="loadMoreBtn">
                            <span class="spinner"></span>
                            <span>Load more items</span>
                        </button>
                    </div>
                @endif
            </div>
        </section>
    @endif
@endsection

@push('scripts')
<script>
    (function () {
        /* 1. Hero Slideshow Autoplay + Dots */
        const slides = [...document.querySelectorAll('.tf-slideshow .slide')];
        const dots = document.getElementById('dots');
        if (slides.length && dots) {
            dots.innerHTML = slides.map((_, idx) => `<button type="button" aria-label="Slide ${idx + 1}"></button>`).join('');
            let cur = 0, timer = null;
            const go = (n) => {
                cur = (n + slides.length) % slides.length;
                slides.forEach((s, k) => s.classList.toggle('active', k === cur));
                [...dots.children].forEach((d, k) => d.classList.toggle('active', k === cur));
                clearTimeout(timer);
                if (slides.length > 1) timer = setTimeout(() => go(cur + 1), 5000);
            };
            dots.addEventListener('click', (e) => {
                const b = e.target.closest('button');
                if (b) go([...dots.children].indexOf(b));
            });
            go(0);
        }

        /* 2. Collection Circles Scroll Arrows */
        const track = document.getElementById('circles');
        const prevBtn = document.getElementById('cPrev');
        const nextBtn = document.getElementById('cNext');
        if (track && prevBtn && nextBtn) {
            const step = () => (track.firstElementChild ? track.firstElementChild.getBoundingClientRect().width + 20 : 220);
            prevBtn.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
            nextBtn.addEventListener('click', () => track.scrollBy({ left: step(), behavior: 'smooth' }));
        }

        /* 3. "Quality you can feel" Filter Chips (supports style tags & categories) */
        const fChips = document.getElementById('fChips');
        const fItems = [...document.querySelectorAll('#fGrid .f-item')];
        if (fChips && fItems.length) {
            const tagKeywords = {
                white: ['white', 'ivory', 'cream'],
                bright: ['bright', 'yellow', 'red', 'scarlet', 'crimson', 'emerald', 'cobalt', 'sapphire', 'teal', 'green', 'rainbow', 'mustard'],
                print: ['print', 'chevron', 'polka', 'stripe', 'botanical', 'floral'],
                ruffle: ['ruffle', 'flounce', 'tiered', 'hanky', 'ruched']
            };
            fChips.addEventListener('click', (e) => {
                const b = e.target.closest('button');
                if (!b) return;
                fChips.querySelectorAll('button').forEach(x => x.classList.toggle('active', x === b));
                const f = b.dataset.f;
                const tag = b.dataset.tag;
                let shown = 0;
                fItems.forEach(item => {
                    let match = false;
                    if (f === 'all') {
                        match = true;
                    } else if (tag === 'white') {
                        const ttl = item.dataset.itemTitle || '';
                        match = tagKeywords.white.some(kw => ttl.includes(kw));
                    } else if (tag && tagKeywords[tag]) {
                        const txt = item.dataset.itemText || '';
                        match = tagKeywords[tag].some(kw => txt.includes(kw));
                    } else if (f) {
                        match = item.dataset.itemCat === f;
                    }
                    const visible = match && shown < 8;
                    item.classList.toggle('is-hidden', !visible);
                    if (visible) shown++;
                });
            });
        }

        /* 4. New Arrivals / Styles We Love Tabs + Progressive Load More */
        const tabBar = document.querySelector('.widget-tab-3');
        const tabItems = [...document.querySelectorAll('#tabGrid .tab-item')];
        const loader = document.getElementById('loader');
        const loadMoreBtn = document.getElementById('loadMoreBtn');
        let activeTab = 'new';
        let limit = 8;

        function renderTabs() {
            const matching = tabItems.filter(el => activeTab === 'new' ? true : el.dataset.isBest === '1');
            const list = matching.length ? matching : tabItems;
            tabItems.forEach(el => el.classList.add('is-hidden'));
            list.slice(0, limit).forEach(el => el.classList.remove('is-hidden'));
            if (loader) loader.classList.toggle('is-hidden', limit >= list.length);
        }

        if (tabBar && tabItems.length) {
            tabBar.addEventListener('click', (e) => {
                const b = e.target.closest('[data-tab]');
                if (!b) return;
                tabBar.querySelectorAll('button').forEach(x => x.classList.toggle('active', x === b));
                activeTab = b.dataset.tab;
                limit = 8;
                renderTabs();
            });
            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', () => {
                    limit += 4;
                    renderTabs();
                });
            }
            if (loader && 'IntersectionObserver' in window) {
                new IntersectionObserver(([en]) => {
                    if (en.isIntersecting) {
                        limit += 4;
                        renderTabs();
                    }
                }, { rootMargin: '160px' }).observe(loader);
            }
            renderTabs();
        }
    })();
</script>
@endpush
