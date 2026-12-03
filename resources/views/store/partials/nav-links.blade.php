<ul class="box-nav-ul">
    <li class="menu-item">
        <a href="{{ route('store.index') }}" class="item-link {{ $activeNav === 'home' ? 'active' : '' }}">Home</a>
    </li>
    <li class="menu-item">
        <a href="{{ route('store.shop') }}" class="item-link {{ $activeNav === 'shop' ? 'active' : '' }}">
            <span>Shop Collection</span>
            <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
        </a>
        @if($globalCollections->isNotEmpty())
            <div class="sub-menu">
                <ul>
                    @foreach($globalCollections as $col)
                        <li>
                            <a href="{{ route('store.shop', ['category' => $col->id]) }}">
                                <span>{{ $col->name }}</span>
                                <span class="sub-cnt">({{ $col->products_count }})</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </li>
    <li class="menu-item">
        <a href="{{ route('store.about') }}" class="item-link {{ $activeNav === 'about' ? 'active' : '' }}">About</a>
    </li>
    <li class="menu-item">
        <a href="{{ route('store.contact') }}" class="item-link {{ $activeNav === 'contact' ? 'active' : '' }}">Contact Us</a>
    </li>
    <li class="menu-item">
        <a href="{{ route('store.shop', ['view' => 'all']) }}" class="item-link {{ $activeNav === 'shopnow' ? 'active' : '' }}">Shop Now</a>
    </li>
</ul>
