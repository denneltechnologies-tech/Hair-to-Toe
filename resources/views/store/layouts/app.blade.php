<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'Hair To Toe | Beauty Palace & Luxury Wig Boutique, Accra')</title>
    <meta name="description" content="100% Virgin Hair, HD Lace Frontal Wigs, Bone Straight, Curly & Braided Wigs, and Beauty Palace services in Madina, Accra. Delivery worldwide. WhatsApp 055 842 0080 / 054 372 3752.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#007352">
    <meta property="og:title" content="@yield('title', 'Hair To Toe | Beauty Palace & Luxury Wig Boutique, Accra')">
    <meta property="og:description" content="100% Virgin Hair, HD Lace Frontal Wigs, Bone Straight, Curly & Braided Wigs, and Beauty Palace services in Madina, Accra. WhatsApp 055 842 0080 / 054 372 3752.">
    <meta property="og:image" content="{{ asset('images/editorial/og.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" type="image/png" href="{{ asset('images/hairtotoe-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Albert+Sans:wght@400;500;600;700&family=Cormorant:ital,wght@0,600;1,600&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/boutique.css') }}?v=20261207_htt2">

    @stack('styles')
</head>
@php
    $isHomeHeader = trim($__env->yieldContent('header_mode')) === 'home';
    $activeNav = trim($__env->yieldContent('active_nav', ''));
    $globalCollections = \App\Models\Category::where('status', 'active')
        ->withCount(['products' => fn($q) => $q->where('status', \App\Models\Product::STATUS_ACTIVE)])
        ->orderBy('id')
        ->get();
    $inspirationProducts = \App\Models\Product::where('status', \App\Models\Product::STATUS_ACTIVE)
        ->latest()
        ->take(4)
        ->get();
@endphp
<body data-header="{{ $isHomeHeader ? 'home' : 'inner' }}">

    @if($isHomeHeader)
        <div class="announcement-bar" id="announce">
            <div class="announce-track">
                @for($rep = 0; $rep < 4; $rep++)
                    <p>HAIR TO TOE BEAUTY PALACE</p>
                    <p>100% VIRGIN HAIR &amp; HD LACE WIGS</p>
                    <p>DELIVERY ACROSS GHANA &amp; WORLDWIDE</p>
                    <p>WHATSAPP 055 842 0080 / 054 372 3752</p>
                @endfor
            </div>
            <button type="button" class="close-announcement" id="closeAnnounceBtn" aria-label="Close announcement">✕</button>
        </div>
    @endif

    <!-- Header -->
    <header id="header" class="{{ $isHomeHeader ? '' : 'header-default' }}">
        <div class="header-top">
            <div class="left">
                <button type="button" class="mobile-btn" data-open="mbMenu" aria-label="Open menu">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M3 12h12M3 18h18"/></svg>
                </button>
                @if(!$isHomeHeader)
                    <a class="logo" href="{{ route('store.index') }}" aria-label="Hair To Toe home">
                        <img class="brand-logo" src="{{ asset('images/hairtotoe-logo.png') }}" alt="Hair To Toe Beauty Palace">
                    </a>
                @endif
            </div>

            <div>
                @if($isHomeHeader)
                    <a class="logo" href="{{ route('store.index') }}" aria-label="Hair To Toe home">
                        <img class="brand-logo" src="{{ asset('images/hairtotoe-logo.png') }}" alt="Hair To Toe Beauty Palace">
                    </a>
                @else
                    <div class="center-logo">
                        <a class="logo" href="{{ route('store.index') }}" aria-label="Hair To Toe home">
                            <img class="brand-logo" src="{{ asset('images/hairtotoe-logo.png') }}" alt="Hair To Toe Beauty Palace">
                        </a>
                    </div>
                    <nav class="inline-nav" aria-label="Main navigation">
                        @include('store.partials.nav-links', ['globalCollections' => $globalCollections, 'activeNav' => $activeNav])
                    </nav>
                @endif
            </div>

            <div class="nav-icon">
                <button type="button" class="nav-icon-item" data-open="search" aria-label="Search">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7.5"/><path d="m20.5 20.5-4-4"/></svg>
                </button>
                <a class="nav-icon-item hide-sm" href="{{ route('store.wishlist') }}" aria-label="Wishlist">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20.3S3.5 15.1 3.5 9.2A4.7 4.7 0 0 1 12 6.5a4.7 4.7 0 0 1 8.5 2.7c0 5.9-8.5 11.1-8.5 11.1z"/></svg>
                    <span class="count-box" data-wish-count>0</span>
                </a>
                <button type="button" class="nav-icon-item" data-open="cart" aria-label="Shopping cart" id="cartIcon">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4.5 7.5h15l-1.2 13h-12.6z"/><path d="M8.5 7.5V6a3.5 3.5 0 0 1 7 0v1.5"/></svg>
                    <span class="count-box" data-cart-count id="cartBadgeCount">0</span>
                </button>
            </div>
        </div>

        @if($isHomeHeader)
            <div class="header-bottom">
                <nav aria-label="Main navigation">
                    @include('store.partials.nav-links', ['globalCollections' => $globalCollections, 'activeNav' => $activeNav])
                </nav>
            </div>
        @endif
    </header>

    <div class="overlay" id="globalOverlay" data-close></div>

    <!-- Mobile Menu Offcanvas -->
    <aside class="offcanvas start" id="mbMenu" aria-label="Menu">
        <div class="offcanvas-head">
            <a class="logo" href="{{ route('store.index') }}" style="align-items:flex-start">
                <img class="brand-logo" src="{{ asset('images/hairtotoe-logo.png') }}" alt="Hair To Toe Beauty Palace" style="height:40px">
            </a>
            <button type="button" class="icon-close" data-close aria-label="Close menu">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <div class="offcanvas-body mb-menu">
            <a href="{{ route('store.index') }}">Home</a>
            <a href="{{ route('store.shop') }}">
                <span>Shop Collection</span>
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </a>
            @if($globalCollections->isNotEmpty())
                <div class="sub">
                    @foreach($globalCollections as $col)
                        <a href="{{ route('store.shop', ['category' => $col->id]) }}">
                            <span>{{ $col->name }}</span>
                            <span>({{ $col->products_count }})</span>
                        </a>
                    @endforeach
                </div>
            @endif
            <a href="{{ route('store.about') }}">About</a>
            <a href="{{ route('store.contact') }}">Contact Us</a>
            <a href="{{ route('store.shop') }}">Shop Now</a>
            <a href="{{ route('store.wishlist') }}">Wishlist (<span data-wish-count>0</span>)</a>
            <div class="mb-other">
                <span>📞 055 842 0080 / 054 372 3752</span>
                <span>📍 Madina / East Legon, Accra</span>
                <a href="https://www.instagram.com/hairtotoegh/?hl=en" target="_blank" rel="noopener" style="border:0;padding:0;font-size:13px;">@hairtotoegh</a>
            </div>
        </div>
    </aside>

    <!-- Shopping Cart Offcanvas -->
    <aside class="offcanvas end" id="cart" aria-label="Shopping cart">
        <div class="offcanvas-head">
            <h5>Shopping cart (<span id="drawerCount">0</span>)</h5>
            <button type="button" class="icon-close" data-close aria-label="Close cart">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <div class="offcanvas-body">
            <div id="miniCart"></div>
        </div>
        <div class="offcanvas-foot" id="drawerFooter">
            <div class="cart-total">
                <span>Subtotal</span>
                <span id="miniTotal">GH₵ 0.00</span>
            </div>
            <p class="cart-note">Delivery fee is confirmed on <a href="{{ route('store.policy') }}#delivery" style="text-decoration:underline">WhatsApp</a></p>
            <label class="check" style="margin-bottom:16px">
                <input type="checkbox" id="agreeTerms" checked>
                <span>I have read the <a href="{{ route('store.policy') }}" style="text-decoration:underline">shop policies</a></span>
            </label>
            <div class="grid-2" style="gap:10px; margin-bottom:10px;">
                <a href="{{ route('store.cart') }}" class="tf-btn btn-outline w-100">View cart</a>
                <a href="{{ route('store.checkout') }}" class="tf-btn btn-fill w-100" id="miniCheckout">Check out</a>
            </div>
            <button type="button" onclick="checkoutDirectlyViaWhatsApp()" class="tf-btn w-100" style="background:#25D366;color:#fff;border-color:#25D366;">
                Order directly on WhatsApp
            </button>
        </div>
    </aside>

    <!-- Search Offcanvas -->
    <aside class="offcanvas end" id="search" aria-label="Search">
        <div class="offcanvas-head">
            <h5>Search our site</h5>
            <button type="button" class="icon-close" data-close aria-label="Close search">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <div class="offcanvas-body">
            <form class="search-form" action="{{ route('store.shop') }}" method="GET">
                <input name="q" type="search" value="{{ request('q') }}" placeholder="Search lace frontals, bone straight, curls, bobs..." aria-label="Search products">
                <button type="submit" aria-label="Search">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7.5"/><path d="m20.5 20.5-4-4"/></svg>
                </button>
            </form>
            @if($globalCollections->isNotEmpty())
                <div class="tf-search-head">Quick link</div>
                <div class="quick-link">
                    @foreach($globalCollections->take(6) as $col)
                        <a href="{{ route('store.shop', ['category' => $col->id]) }}">{{ $col->name }}</a>
                    @endforeach
                </div>
            @endif
            @if($inspirationProducts->isNotEmpty())
                <div class="tf-search-head">Need some inspiration?</div>
                <div class="mini-search" style="margin-top:12px">
                    @foreach($inspirationProducts as $insp)
                        <a class="row" href="{{ route('store.product', $insp) }}">
                            <div class="ph has-media">
                                <img src="{{ $insp->image_url ?: asset('images/editorial/9.jpg') }}" alt="{{ $insp->name }}" loading="lazy">
                            </div>
                            <div>
                                <div style="font-weight:500;">{{ $insp->name }}</div>
                                <div class="text-primary" style="font-weight:700; margin-top:3px;">GH₵ {{ number_format((float) $insp->price, 2) }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </aside>

    <!-- Quick View Modal -->
    <div class="modal" id="quickView" role="dialog" aria-modal="true" aria-label="Quick view">
        <div class="modal-bg" data-close></div>
        <div class="modal-content" id="qvBody">
            <button type="button" class="icon-close" data-close aria-label="Close">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
            <div class="ph has-media" id="qvMediaWrap">
                <img id="modalProductImg" src="" alt="Product">
            </div>
            <div class="body" style="display:flex;flex-direction:column;gap:20px;justify-content:center;">
                <div>
                    <div id="modalCategory" style="font-size:11px;text-transform:uppercase;letter-spacing:.12em;color:var(--text-3);margin-bottom:6px;">COLLECTION</div>
                    <h5 id="modalTitle" class="serif" style="font-size:30px;line-height:36px;">Product Name</h5>
                </div>
                <div class="tf-product-info-price" style="margin:0">
                    <span class="price-on-sale" id="modalPrice">GH₵ 0.00</span>
                </div>
                <p class="text-2" id="modalDescription" style="line-height:1.65;"></p>
                <div id="qvThumbsRow" style="display:none;gap:8px;flex-wrap:wrap;"></div>
                <div>
                    <div class="variant-picker-label">Length / Option: <b id="qvSize">18"</b></div>
                    <div class="variant-picker-values" id="modalSizesContainer"></div>
                </div>
                <div style="display:flex;flex-direction:column;gap:10px;">
                    <button type="button" class="tf-btn btn-fill btn-add-to-cart w-100" onclick="addCurrentModalItemToCart()">
                        <span id="qvAddText">Add to cart</span>
                    </button>
                    <button type="button" class="tf-btn btn-buy-now w-100" onclick="inquireModalProductWhatsApp()">
                        Order on WhatsApp
                    </button>
                </div>
                <a class="btn-line" id="qvFullLink" style="align-self:flex-start" href="#">
                    View full details (6 views &amp; video)
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
                </a>
            </div>
        </div>
    </div>

    <!-- WhatsApp Stylist & Lead Capture Modal -->
    <div class="modal" id="whatsappLeadModal" role="dialog" aria-modal="true" aria-label="Order on WhatsApp">
        <div class="modal-bg" onclick="closeWhatsAppModal()"></div>
        <div class="modal-content sm modal-pad">
            <button type="button" class="icon-close" onclick="closeWhatsAppModal()" aria-label="Close">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
            <div>
                <h5 class="serif" style="font-size:30px;line-height:36px;margin-bottom:6px;">Order on WhatsApp</h5>
                <p class="text-2" style="margin-bottom:20px;">Chat directly with Hair To Toe Beauty Palace (055 842 0080) to confirm wig length, texture &amp; delivery.</p>
                <form id="whatsappLeadForm" onsubmit="handleWhatsAppLeadSubmit(event)">
                    <div class="grid-2">
                        <div class="tf-field">
                            <label for="leadNameInput">Your Name *</label>
                            <input type="text" id="leadNameInput" placeholder="e.g. Akosua Mensah" required>
                        </div>
                        <div class="tf-field">
                            <label for="leadPhoneInput">WhatsApp Number *</label>
                            <input type="tel" id="leadPhoneInput" placeholder="e.g. 055 842 0080" required>
                        </div>
                    </div>
                    <div class="tf-field">
                        <label for="leadOutfitInput">Wig / Hair / Service *</label>
                        <input type="text" id="leadOutfitInput" placeholder="Wig or hair product name" required>
                    </div>
                    <div class="grid-2">
                        <div class="tf-field">
                            <label for="leadSizeInput">Length / Cap Size</label>
                            <select id="leadSizeInput">
                                <option value='12"'>12"</option>
                                <option value='14"'>14"</option>
                                <option value='16"'>16"</option>
                                <option value='18"' selected>18"</option>
                                <option value='20"'>20"</option>
                                <option value='22"'>22"</option>
                                <option value='24"'>24"</option>
                                <option value='26"'>26"</option>
                                <option value='28"'>28"</option>
                                <option value='30"'>30"</option>
                                <option value="Custom / Ask Stylist">Custom / Ask Stylist</option>
                            </select>
                        </div>
                        <div class="tf-field">
                            <label for="leadNotesInput">Delivery Area (Optional)</label>
                            <input type="text" id="leadNotesInput" placeholder="e.g. East Legon, Accra">
                        </div>
                    </div>
                    <button type="submit" class="tf-btn w-100" style="background:#25D366;color:#fff;border-color:#25D366;height:48px;font-weight:700;">
                        Continue to WhatsApp →
                    </button>
                    <button type="button" onclick="skipToWhatsApp()" style="width:100%;background:none;border:0;color:var(--text-3);padding:10px 0 0;font-size:12.5px;text-decoration:underline;">
                        Skip and open WhatsApp directly
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer id="footer">
        <div class="footer-body">
            <div>
                <div class="footer-logo">
                    <a class="logo" href="{{ route('store.index') }}" style="align-items:flex-start">
                        <img class="brand-logo" src="{{ asset('images/hairtotoe-logo.png') }}" alt="Hair To Toe Beauty Palace" style="height:52px">
                    </a>
                </div>
                <ul class="footer-infor">
                    <li>Address: Hair To Toe Beauty Palace, Madina, Accra</li>
                    <li>Phone: 055 842 0080 / 054 372 3752</li>
                </ul>
                <a href="https://maps.google.com/?q=Hair+to+Toe+Beauty+Palace+Accra" target="_blank" rel="noopener" class="btn-line" style="margin-bottom:24px">
                    Get direction
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>
                </a>
                <div class="tf-social-icon">
                    <a href="https://wa.me/233558420080?text={{ urlencode('Hello Hair To Toe Beauty Palace') }}" target="_blank" rel="noopener" aria-label="WhatsApp">
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1.3-4A8 8 0 1 1 8 19z"/></svg>
                    </a>
                    <a href="https://www.instagram.com/hairtotoegh/?hl=en" target="_blank" rel="noopener" aria-label="Instagram">
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/></svg>
                    </a>
                </div>
            </div>

            <div>
                <div class="footer-heading">Help</div>
                <ul class="footer-menu-list">
                    <li><a href="{{ route('store.policy') }}">Shop policies</a></li>
                    <li><a href="{{ route('store.shop') }}">Collections</a></li>
                    <li><a href="{{ route('store.policy') }}#delivery">Delivery</a></li>
                    <li><a href="{{ route('store.wishlist') }}">My Wishlist</a></li>
                </ul>
            </div>

            <div>
                <div class="footer-heading">About us</div>
                <ul class="footer-menu-list">
                    <li><a href="{{ route('store.about') }}">Our Story</a></li>
                    <li><a href="{{ route('store.contact') }}">Contact Us</a></li>
                    <li><a href="{{ route('store.shop') }}">Shop all</a></li>
                </ul>
            </div>

            <div class="footer-newsletter">
                <div class="footer-heading">Order on WhatsApp</div>
                <p>Chat with Hair To Toe about wig lengths, lace textures, prices &amp; salon bookings. Send your bag straight to WhatsApp from checkout.</p>
                <a class="tf-btn btn-fill" href="https://wa.me/233558420080?text={{ urlencode('Hello Hair To Toe Beauty Palace, I would like to place an order.') }}" target="_blank" rel="noopener">
                    Chat on WhatsApp
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>
                </a>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="inner">
                <p>&copy; {{ date('Y') }} Hair To Toe Beauty Palace. Accra, Ghana.</p>
                <div class="tf-payment">
                    <span>MoMo</span>
                    <span>Paystack</span>
                    <span>Visa</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp & Back-to-top -->
    <a class="wa-float" href="https://wa.me/233558420080?text={{ urlencode('Hello Hair To Toe Beauty Palace, I saw your website.') }}" onclick="event.preventDefault(); openWhatsAppStylist(null);" aria-label="Chat on WhatsApp">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7-2.8-1.1-4.5-3.9-4.7-4.1-.1-.2-1.1-1.5-1.1-2.8 0-1.3.7-2 .9-2.3.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .5l-.3.5-.4.4c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.1 1 2.1 1.3 2.4 1.5.3.1.5.1.6-.1l.9-1c.2-.3.4-.2.6-.1l1.9.9c.3.1.5.2.5.3.1.1.1.6-.1 1.2z"/></svg>
        <span>WhatsApp</span>
    </a>

    <button type="button" id="scroll-top" aria-label="Back to top">
        <svg class="ring" viewBox="0 0 40 40"><circle cx="20" cy="20" r="19"/></svg>
        <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M6 11l6-6 6 6"/></svg>
    </button>

    <div class="toast" id="toast" role="status" aria-live="polite"></div>

    <!-- Global Boutique Behaviour & Cart Engine -->
    <script>
        const STORE_WA = '233558420080';
        let cart = [];
        let wish = [];
        let recentViewed = [];
        try { cart = JSON.parse(localStorage.getItem('htt_cart') || '[]'); } catch (e) { cart = []; }
        try { wish = JSON.parse(localStorage.getItem('htt_wish') || '[]'); } catch (e) { wish = []; }
        try { recentViewed = JSON.parse(localStorage.getItem('htt_recent') || '[]'); } catch (e) { recentViewed = []; }

        let currentModalProduct = null;
        let selectedModalSize = null;
        let pendingWhatsAppContext = null;
        let toastTimer = null;

        function formatMoney(n) {
            const val = Number(n || 0);
            return val > 0
                ? 'GH₵ ' + val.toLocaleString('en-GH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
                : 'Price on WhatsApp';
        }

        function waHref(text) {
            return 'https://wa.me/' + STORE_WA + '?text=' + encodeURIComponent(text);
        }

        function showToast(msg) {
            const t = document.getElementById('toast');
            if (!t) return;
            t.textContent = msg;
            t.classList.add('show');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => t.classList.remove('show'), 2400);
        }

        /* Layers (Offcanvas + Modal) */
        function closeAllLayers() {
            document.querySelectorAll('.offcanvas.show, .modal.show').forEach(x => x.classList.remove('show'));
            const ov = document.getElementById('globalOverlay');
            if (ov) ov.classList.remove('show');
            document.body.style.overflow = '';
        }

        function openLayer(id) {
            closeAllLayers();
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.add('show');
            if (!el.classList.contains('modal')) {
                const ov = document.getElementById('globalOverlay');
                if (ov) ov.classList.add('show');
            }
            document.body.style.overflow = 'hidden';
            if (id === 'search') {
                const inp = el.querySelector('input');
                if (inp) setTimeout(() => inp.focus(), 250);
            }
            if (id === 'cart') updateCartUI();
        }

        function toggleCartDrawer(open) {
            if (open) openLayer('cart'); else closeAllLayers();
        }

        function toggleMobileMenu(open) {
            if (open) openLayer('mbMenu'); else closeAllLayers();
        }

        document.addEventListener('click', (e) => {
            const openBtn = e.target.closest('[data-open]');
            if (openBtn) {
                e.preventDefault();
                openLayer(openBtn.dataset.open);
                return;
            }
            if (e.target.closest('[data-close]')) {
                closeAllLayers();
            }
            if (e.target.closest('#miniCheckout')) {
                const agree = document.getElementById('agreeTerms');
                if (agree && !agree.checked) {
                    e.preventDefault();
                    showToast('Please tick that you have read the shop policies');
                }
            }
        });
        window.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeAllLayers(); });

        /* Cart Management */
        function saveCart() {
            try { localStorage.setItem('htt_cart', JSON.stringify(cart)); } catch (e) {}
            updateCartUI();
            document.dispatchEvent(new Event('cart:change'));
        }

        function cartSubtotal() {
            return cart.reduce((sum, item) => sum + (Number(item.price || 0) * Number(item.quantity || 1)), 0);
        }

        function updateCartUI() {
            const totalQty = cart.reduce((s, i) => s + Number(i.quantity || 1), 0);
            document.querySelectorAll('[data-cart-count]').forEach(el => el.textContent = totalQty);
            const dc = document.getElementById('drawerCount');
            if (dc) dc.textContent = totalQty;

            const box = document.getElementById('miniCart');
            const totalEl = document.getElementById('miniTotal');
            const foot = document.getElementById('drawerFooter');
            if (totalEl) totalEl.textContent = formatMoney(cartSubtotal());

            if (!box) return;
            if (!cart.length) {
                if (foot) foot.style.display = 'none';
                box.innerHTML = `<div class="empty-state" style="padding:48px 0">
                    <p style="margin-bottom:18px;color:var(--text-2)">Your cart is empty.</p>
                    <a class="tf-btn btn-fill" href="{{ route('store.shop') }}">Continue shopping</a>
                </div>`;
                return;
            }
            if (foot) foot.style.display = 'block';
            box.innerHTML = cart.map((item, idx) => `
                <div class="mini-item">
                    <a href="/product/${item.id}">
                        <div class="ph has-media"><img src="${item.image || '/images/editorial/9.jpg'}" alt="${item.name}"></div>
                    </a>
                    <div>
                        <a class="name" href="/product/${item.id}">${item.name}</a>
                        <div class="meta">Length / Option: ${item.size || 'Ask stylist'}</div>
                        <div class="price">${formatMoney(item.price)}</div>
                        <div class="row">
                            <div class="wg-quantity sm">
                                <button type="button" onclick="changeCartQty(${idx}, -1)" aria-label="Decrease">−</button>
                                <input value="${item.quantity}" readonly aria-label="Quantity">
                                <button type="button" onclick="changeCartQty(${idx}, 1)" aria-label="Increase">+</button>
                            </div>
                            <button type="button" class="remove" onclick="removeCartItem(${idx})">Remove</button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function addToCart(product, size = null, qty = 1, openDrawer = true) {
            if (!product || !product.id) return;
            const chosenSize = size || (Array.isArray(product.sizes) && product.sizes.length ? product.sizes[0] : '18"');
            const existing = cart.find(i => Number(i.id) === Number(product.id) && i.size === chosenSize);
            if (existing) {
                existing.quantity = Math.min(20, Number(existing.quantity || 1) + Number(qty || 1));
            } else {
                cart.push({
                    id: Number(product.id),
                    name: product.name,
                    price: Number(product.price || 0),
                    image: product.image_url || product.image || '/images/editorial/9.jpg',
                    size: chosenSize,
                    quantity: Number(qty || 1)
                });
            }
            saveCart();
            if (openDrawer) {
                openLayer('cart');
            } else {
                showToast('Added to bag');
            }
        }

        function changeCartQty(index, delta) {
            if (!cart[index]) return;
            const next = Number(cart[index].quantity || 1) + delta;
            if (next <= 0) {
                cart.splice(index, 1);
            } else {
                cart[index].quantity = Math.min(20, next);
            }
            saveCart();
        }

        function removeCartItem(index) {
            cart.splice(index, 1);
            saveCart();
        }

        /* Wishlist */
        function updateWishUI() {
            document.querySelectorAll('[data-wish-count]').forEach(el => el.textContent = wish.length);
            document.querySelectorAll('[data-wish]').forEach(btn => {
                btn.classList.toggle('active', wish.includes(Number(btn.dataset.wish)));
            });
        }

        function toggleWishlist(id, btn = null) {
            id = Number(id);
            const has = wish.includes(id);
            wish = has ? wish.filter(x => x !== id) : [...wish, id];
            try { localStorage.setItem('htt_wish', JSON.stringify(wish)); } catch (e) {}
            updateWishUI();
            showToast(has ? 'Removed from wishlist' : 'Added to wishlist');
            document.dispatchEvent(new Event('wish:change'));
        }

        function trackRecentProduct(p) {
            if (!p || !p.id) return;
            recentViewed = [p, ...recentViewed.filter(x => Number(x.id) !== Number(p.id))].slice(0, 8);
            try { localStorage.setItem('htt_recent', JSON.stringify(recentViewed)); } catch (e) {}
        }

        async function shareProduct(url, title) {
            try {
                if (navigator.share) {
                    await navigator.share({ title: title || 'Hair To Toe Beauty Palace', url });
                } else if (navigator.clipboard) {
                    await navigator.clipboard.writeText(url);
                    showToast('Link copied');
                }
            } catch (e) {}
        }

        /* Quick View Modal */
        async function openQuickView(productId) {
            try {
                const res = await fetch('/product/' + productId, {
                    headers: { 'Accept': 'application/json' }
                });
                const p = await res.json();
                currentModalProduct = p;
                const sizes = Array.isArray(p.sizes) && p.sizes.length ? p.sizes : ['14"', '16"', '18"', '20"'];
                selectedModalSize = sizes[0];

                document.getElementById('modalProductImg').src = p.image_url || '/images/editorial/9.jpg';
                document.getElementById('modalCategory').textContent = p.category || 'HAIR TO TOE';
                document.getElementById('modalTitle').textContent = p.name;
                document.getElementById('modalPrice').textContent = p.price_formatted || formatMoney(p.price);
                document.getElementById('modalDescription').textContent = p.description || '';
                document.getElementById('qvSize').textContent = selectedModalSize;
                document.getElementById('qvAddText').textContent = p.price > 0 ? `Add to cart - ${formatMoney(p.price)}` : 'Add to cart';
                document.getElementById('qvFullLink').href = p.product_url || ('/product/' + p.id);

                const thumbsRow = document.getElementById('qvThumbsRow');
                if (Array.isArray(p.gallery_urls) && p.gallery_urls.length > 1) {
                    thumbsRow.style.display = 'flex';
                    thumbsRow.innerHTML = p.gallery_urls.map((g, idx) => `
                        <button type="button" onclick="document.getElementById('modalProductImg').src='${g.url}'" style="width:44px;height:56px;padding:0;border:1px solid var(--line);border-radius:4px;overflow:hidden;background:#fff;">
                            <img src="${g.url}" alt="${g.label}" style="width:100%;height:100%;object-fit:cover;">
                        </button>
                    `).join('');
                } else {
                    thumbsRow.style.display = 'none';
                }

                const sizesBox = document.getElementById('modalSizesContainer');
                sizesBox.innerHTML = sizes.map((s, i) => `
                    <button type="button" class="style-text ${i === 0 ? 'active' : ''}" onclick="selectQvSize('${s.replace(/'/g, "\\'")}', this)">${s}</button>
                `).join('');

                openLayer('quickView');
            } catch (err) {
                window.location.href = '/product/' + productId;
            }
        }

        function selectQvSize(s, btn) {
            selectedModalSize = s;
            document.getElementById('qvSize').textContent = s;
            document.querySelectorAll('#modalSizesContainer button').forEach(b => b.classList.remove('active'));
            if (btn) btn.classList.add('active');
        }

        function closeQuickViewModal() { closeAllLayers(); }

        function addCurrentModalItemToCart() {
            if (!currentModalProduct) return;
            addToCart(currentModalProduct, selectedModalSize, 1, true);
        }

        function inquireModalProductWhatsApp() {
            if (!currentModalProduct) return;
            const prod = {
                id: currentModalProduct.id,
                name: currentModalProduct.name,
                price: currentModalProduct.price,
                size: selectedModalSize
            };
            closeAllLayers();
            openWhatsAppStylist(prod);
        }

        /* Lead Tracking & WhatsApp Concierge */
        function getSavedCustomer() {
            return {
                name: localStorage.getItem('htt_customer_name') || '',
                phone: localStorage.getItem('htt_customer_phone') || ''
            };
        }

        function saveCustomerInfo(name, phone) {
            if (name) localStorage.setItem('htt_customer_name', name.trim());
            if (phone) localStorage.setItem('htt_customer_phone', phone.trim());
        }

        async function trackCustomerLead(data) {
            try {
                await fetch('{{ route('store.leads.track') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(data)
                });
            } catch (e) {}
        }

        function openWhatsAppStylist(productDetails = null) {
            pendingWhatsAppContext = productDetails;
            const saved = getSavedCustomer();
            const nameEl = document.getElementById('leadNameInput');
            const phoneEl = document.getElementById('leadPhoneInput');
            const outfitEl = document.getElementById('leadOutfitInput');
            const sizeEl = document.getElementById('leadSizeInput');

            if (nameEl && saved.name) nameEl.value = saved.name;
            if (phoneEl && saved.phone) phoneEl.value = saved.phone;
            if (outfitEl) outfitEl.value = productDetails && productDetails.name ? productDetails.name : 'General Hair & Salon Inquiry';
            if (sizeEl && productDetails && productDetails.size) {
                const match = [...sizeEl.options].find(o => o.value === productDetails.size);
                if (match) sizeEl.value = productDetails.size;
            }
            openLayer('whatsappLeadModal');
        }

        function closeWhatsAppModal() { closeAllLayers(); }

        async function handleWhatsAppLeadSubmit(e) {
            e.preventDefault();
            const name = document.getElementById('leadNameInput').value.trim();
            const phone = document.getElementById('leadPhoneInput').value.trim();
            const outfit = document.getElementById('leadOutfitInput').value.trim();
            const size = document.getElementById('leadSizeInput').value;
            const notes = document.getElementById('leadNotesInput').value.trim();

            saveCustomerInfo(name, phone);

            trackCustomerLead({
                name,
                phone,
                action_type: pendingWhatsAppContext ? 'whatsapp_product' : 'whatsapp_general',
                product_id: pendingWhatsAppContext ? pendingWhatsAppContext.id : null,
                product_name: outfit,
                product_price: pendingWhatsAppContext ? pendingWhatsAppContext.price : null,
                selected_size: size,
                notes
            });

            const pricePart = pendingWhatsAppContext && pendingWhatsAppContext.price ? ` (${formatMoney(pendingWhatsAppContext.price)})` : '';
            const msg = `Hello Hair To Toe Beauty Palace, this is ${name} (${phone}).\nI would like to order / inquire about: *${outfit}*${pricePart}\nLength / Option: ${size}${notes ? '\nDelivery / Notes: ' + notes : ''}`;
            closeAllLayers();
            window.open(waHref(msg), '_blank');
        }

        function skipToWhatsApp() {
            const p = pendingWhatsAppContext;
            const msg = p && p.name
                ? `Hello Hair To Toe Beauty Palace, I would like to inquire about *${p.name}* (Option: ${p.size || 'Ask'}).`
                : 'Hello Hair To Toe Beauty Palace, I saw your website and would like to inquire about wigs or hair services.';
            closeAllLayers();
            window.open(waHref(msg), '_blank');
        }

        function checkoutDirectlyViaWhatsApp() {
            if (!cart.length) {
                showToast('Your bag is empty');
                return;
            }
            const lines = cart.map(i => `- ${i.name} | Option: ${i.size} | Qty: ${i.quantity} | ${formatMoney(i.price * i.quantity)}`).join('\n');
            const msg = `Hello Hair To Toe Beauty Palace, I would like to order:\n${lines}\n\nSubtotal: ${formatMoney(cartSubtotal())}`;
            window.open(waHref(msg), '_blank');
        }

        /* Header scroll, Back-to-top ring, Announcement bar & Scroll reveal */
        function initWow() {
            const els = document.querySelectorAll('.wow:not(.in)');
            if (!('IntersectionObserver' in window)) {
                els.forEach(x => x.classList.add('in'));
                return;
            }
            const io = new IntersectionObserver((entries) => {
                entries.forEach(en => {
                    if (en.isIntersecting) {
                        en.target.classList.add('in');
                        io.unobserve(en.target);
                    }
                });
            }, { rootMargin: '0px 0px -5% 0px' });
            els.forEach(x => io.observe(x));
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateCartUI();
            updateWishUI();
            initWow();

            const header = document.getElementById('header');
            const topBtn = document.getElementById('scroll-top');
            const ring = topBtn ? topBtn.querySelector('circle') : null;
            const onScroll = () => {
                const y = window.scrollY;
                const max = document.documentElement.scrollHeight - window.innerHeight;
                if (header) header.classList.toggle('scrolled', y > 50);
                if (topBtn) {
                    topBtn.classList.toggle('show', y > 400);
                    if (ring) ring.style.setProperty('--off', 120 - 120 * (max > 0 ? y / max : 0));
                }
            };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
            if (topBtn) topBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

            const ann = document.getElementById('announce');
            const annClose = document.getElementById('closeAnnounceBtn');
            if (ann && annClose) {
                if (sessionStorage.getItem('htt_ann_closed') === '1') ann.classList.add('closed');
                annClose.addEventListener('click', () => {
                    ann.classList.add('closed');
                    sessionStorage.setItem('htt_ann_closed', '1');
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
