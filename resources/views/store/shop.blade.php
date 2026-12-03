@extends('store.layouts.app')

@section('title', ($activeCategory ? $activeCategory->name : 'Shop Collections') . ' — Curves & Tees')
@section('active_nav', request('view') === 'all' ? 'shopnow' : 'shop')

@section('content')
    @php
        $headingText = $activeCategory
            ? $activeCategory->name
            : ($search !== '' ? 'Search results' : 'SHOP COLLECTIONS');
        $crumbText = $activeCategory
            ? $activeCategory->name
            : ($search !== '' ? '"' . $search . '"' : 'All Products');
        $subText = $activeCategory
            ? ($activeCategory->description ?: 'Shop through our latest selection of ' . $activeCategory->name)
            : ($search !== '' ? 'Showing results for "' . $search . '"' : 'Shop through our latest selection of dresses, sets and jumpsuits from Madina');

        $sortLabels = [
            'latest' => 'Default',
            'name_asc' => 'Alphabetically, A-Z',
            'az' => 'Alphabetically, A-Z',
            'name_desc' => 'Alphabetically, Z-A',
            'za' => 'Alphabetically, Z-A',
            'price_asc' => 'Price, low to high',
            'low' => 'Price, low to high',
            'price_desc' => 'Price, high to low',
            'high' => 'Price, high to low',
        ];
        $currentSortLabel = $sortLabels[$sort] ?? 'Default';
    @endphp

    <div class="tf-page-title">
        <div class="container-full">
            <div class="tf-breadcrumb-list">
                <a href="{{ route('store.index') }}">Home</a>
                <span class="sep">›</span>
                <a href="{{ route('store.shop') }}">Shop</a>
                <span class="sep">›</span>
                <span>{{ $crumbText }}</span>
            </div>
            <div class="heading">{{ $headingText }}</div>
            <p>{{ $subText }}</p>
        </div>
    </div>

    <section class="container" style="padding-bottom:80px">
        <div class="tf-shop-control">
            <button type="button" class="tf-btn-filter" data-open="filterShop">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 6h10M18 6h2M4 12h4M12 12h8M4 18h12M20 18h0"/>
                    <circle cx="16" cy="6" r="2"/><circle cx="10" cy="12" r="2"/><circle cx="18" cy="18" r="2"/>
                </svg>
                <span>Filter</span>
            </button>

            <div class="tf-control-layout" id="layoutSwitcher">
                <button type="button" class="tf-view-layout-switch" data-cols="2" aria-label="2 columns"><i><span></span><span></span></i></button>
                <button type="button" class="tf-view-layout-switch" data-cols="3" aria-label="3 columns"><i><span></span><span></span><span></span></i></button>
                <button type="button" class="tf-view-layout-switch active" data-cols="4" aria-label="4 columns"><i><span></span><span></span><span></span><span></span></i></button>
                <button type="button" class="tf-view-layout-switch" data-cols="5" aria-label="5 columns"><i><span></span><span></span><span></span><span></span><span></span></i></button>
            </div>

            <div class="tf-dropdown-sort" id="sortDropdown">
                <button type="button" aria-haspopup="true">
                    <span>{{ $currentSortLabel }}</span>
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div class="menu">
                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'latest', 'page' => 1]) }}" class="{{ $sort === 'latest' ? 'active' : '' }}">Default</a>
                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'name_asc', 'page' => 1]) }}" class="{{ in_array($sort, ['name_asc', 'az']) ? 'active' : '' }}">Alphabetically, A-Z</a>
                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'name_desc', 'page' => 1]) }}" class="{{ in_array($sort, ['name_desc', 'za']) ? 'active' : '' }}">Alphabetically, Z-A</a>
                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'price_asc', 'page' => 1]) }}" class="{{ in_array($sort, ['price_asc', 'low']) ? 'active' : '' }}">Price, low to high</a>
                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'price_desc', 'page' => 1]) }}" class="{{ in_array($sort, ['price_desc', 'high']) ? 'active' : '' }}">Price, high to low</a>
                </div>
            </div>
        </div>

        <div class="meta-filter-shop">
            <span>{{ $products->total() }} product(s) found</span>
            @if($activeCategory || $search !== '' || $minPrice !== null || $maxPrice !== null)
                <div class="chips">
                    @if($activeCategory)
                        <a href="{{ request()->fullUrlWithoutQuery(['category', 'page']) }}">{{ $activeCategory->name }} ✕</a>
                    @endif
                    @if($search !== '')
                        <a href="{{ request()->fullUrlWithoutQuery(['q', 'search', 'page']) }}">"{{ $search }}" ✕</a>
                    @endif
                    @if($minPrice !== null || $maxPrice !== null)
                        <a href="{{ request()->fullUrlWithoutQuery(['min_price', 'max_price', 'page']) }}">GH₵ {{ $minPrice ?? 0 }} – {{ $maxPrice ?? '∞' }} ✕</a>
                    @endif
                    <a href="{{ route('store.shop') }}" style="border-color:var(--main);color:var(--main);font-weight:600;">Clear all</a>
                </div>
            @endif
        </div>

        @if($products->isEmpty())
            <div class="empty-state">
                <p style="margin-bottom:18px" class="text-2">No products found matching your selection.</p>
                <a href="{{ route('store.shop') }}" class="tf-btn btn-fill">Reset filters</a>
            </div>
        @else
            <div class="grid-layout" id="shopGrid" data-cols="4">
                @foreach($products as $product)
                    @include('store.partials.product-card', ['product' => $product])
                @endforeach
            </div>

            @if($products->hasPages())
                {{ $products->links('store.partials.pagination') }}
            @endif
        @endif
    </section>

    <!-- Filter Offcanvas -->
    <aside class="offcanvas start" id="filterShop" aria-label="Filter" style="width:min(380px,92vw)">
        <div class="offcanvas-head">
            <h5 style="display:flex;gap:10px;align-items:center">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 6h10M18 6h2M4 12h4M12 12h8M4 18h12M20 18h0"/>
                    <circle cx="16" cy="6" r="2"/><circle cx="10" cy="12" r="2"/><circle cx="18" cy="18" r="2"/>
                </svg>
                <span>Filter</span>
            </h5>
            <button type="button" class="icon-close" data-close aria-label="Close filter">✕</button>
        </div>

        <form action="{{ route('store.shop') }}" method="GET" style="display:flex;flex-direction:column;flex:1;min-height:0;">
            @if($search !== '')
                <input type="hidden" name="q" value="{{ $search }}">
            @endif
            @if($sort !== 'latest')
                <input type="hidden" name="sort" value="{{ $sort }}">
            @endif

            <div class="offcanvas-body">
                <details class="widget-facet" open>
                    <summary class="facet-title">Product categories <span>−</span></summary>
                    <div class="opts">
                        <label class="check">
                            <input type="radio" name="category" value="" {{ !$activeCategory ? 'checked' : '' }} onchange="this.form.submit()">
                            <span>All Collections</span>
                            <span class="n">({{ $totalActiveCount }})</span>
                        </label>
                        @foreach($categories as $cat)
                            <label class="check">
                                <input type="radio" name="category" value="{{ $cat->id }}" {{ $activeCategory && $activeCategory->id === $cat->id ? 'checked' : '' }} onchange="this.form.submit()">
                                <span>{{ $cat->name }}</span>
                                <span class="n">({{ $cat->products_count }})</span>
                            </label>
                        @endforeach
                    </div>
                </details>

                <details class="widget-facet" open>
                    <summary class="facet-title">Availability <span>−</span></summary>
                    <div class="opts">
                        <label class="check">
                            <input type="checkbox" checked disabled>
                            <span>In stock &amp; Ready to dispatch</span>
                            <span class="n">({{ $totalActiveCount }})</span>
                        </label>
                    </div>
                </details>

                <details class="widget-facet" open>
                    <summary class="facet-title">Price (GH₵) <span>−</span></summary>
                    <div class="opts">
                        <div class="price-row tf-field" style="margin:0">
                            <input type="number" name="min_price" value="{{ $minPrice }}" inputmode="numeric" placeholder="From" aria-label="Minimum price">
                            <span>–</span>
                            <input type="number" name="max_price" value="{{ $maxPrice }}" inputmode="numeric" placeholder="To" aria-label="Maximum price">
                        </div>
                        <button type="submit" class="tf-btn btn-fill w-100" style="margin-top:8px;">Apply filters</button>
                    </div>
                </details>
            </div>

            <div class="offcanvas-foot">
                <a href="{{ route('store.shop') }}" class="tf-btn btn-outline w-100">Reset filters</a>
            </div>
        </form>
    </aside>
@endsection

@push('scripts')
<script>
    (function () {
        const layout = document.getElementById('layoutSwitcher');
        const grid = document.getElementById('shopGrid');
        if (layout && grid) {
            const savedCols = sessionStorage.getItem('ct_shop_cols');
            if (savedCols) {
                grid.dataset.cols = savedCols;
                layout.querySelectorAll('[data-cols]').forEach(b => b.classList.toggle('active', b.dataset.cols === savedCols));
            }
            layout.addEventListener('click', (e) => {
                const b = e.target.closest('[data-cols]');
                if (!b) return;
                layout.querySelectorAll('[data-cols]').forEach(x => x.classList.toggle('active', x === b));
                grid.dataset.cols = b.dataset.cols;
                sessionStorage.setItem('ct_shop_cols', b.dataset.cols);
            });
        }

        const sort = document.getElementById('sortDropdown');
        if (sort) {
            const trigger = sort.querySelector('button');
            trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                sort.classList.toggle('open');
            });
            document.addEventListener('click', () => sort.classList.remove('open'));
        }
    })();
</script>
@endpush
