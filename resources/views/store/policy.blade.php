@extends('store.layouts.app')

@section('title', 'Shop Policies — Curves & Tees')

@section('content')
    <div class="tf-page-title slim">
        <div class="container-full">
            <div class="heading">Shop policies</div>
        </div>
    </div>

    <div class="terms-wrap">
        <nav aria-label="Policy sections">
            <a href="#orders" class="active">1. Orders</a>
            <a href="#delivery">2. Delivery</a>
            <a href="#exchanges">3. Refunds and exchanges</a>
        </nav>

        <div>
            <div class="block" id="orders">
                <h4>1. Orders</h4>
                <ul class="policy-list">
                    <li>Place your order directly on our website (via WhatsApp confirmation or Paystack online payment) or WhatsApp us on <strong>057 103 8444</strong>.</li>
                    <li>Our team confirms size availability and dispatches promptly from our Madina boutique.</li>
                </ul>
            </div>

            <div class="block" id="delivery">
                <h4>2. Delivery</h4>
                <ul class="policy-list">
                    <li>Delivery across Accra, nationwide across Ghana, and worldwide.</li>
                    <li>Walk-in pickup is also available at Curves and Tees, Madina, Accra.</li>
                    <li>Exact delivery fee is confirmed on WhatsApp based on your location.</li>
                </ul>
            </div>

            <div class="block" id="exchanges">
                <h4>3. Refunds and exchanges</h4>
                <ul class="policy-list">
                    <li>No refund.</li>
                    <li>Exchange within 48 hours in unworn, original condition with tags intact.</li>
                    <li>White dresses are not returnable.</li>
                </ul>
            </div>

            <p class="text-2" style="margin-top:30px">
                Confirm any sizing or fabric questions on WhatsApp (<strong>057 103 8444</strong>) before ordering.
            </p>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const links = [...document.querySelectorAll('.terms-wrap nav a')];
        if (!('IntersectionObserver' in window)) return;
        const io = new IntersectionObserver((entries) => {
            entries.forEach((e) => {
                if (e.isIntersecting) {
                    links.forEach((a) => a.classList.toggle('active', a.getAttribute('href') === '#' + e.target.id));
                }
            });
        }, { rootMargin: '-30% 0px -60% 0px' });
        document.querySelectorAll('.terms-wrap .block').forEach((b) => io.observe(b));
    })();
</script>
@endpush
