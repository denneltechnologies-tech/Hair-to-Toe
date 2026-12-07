@extends('store.layouts.app')

@section('title', 'Shop Policies — Hair To Toe Beauty Palace')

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
                    <li>Place your order directly on our website (via WhatsApp confirmation or Paystack online payment) or WhatsApp us on <strong>055 842 0080</strong> / <strong>054 372 3752</strong>.</li>
                    <li>Our stylists confirm wig length, lace type, and unit availability before dispatching promptly from our Accra salon.</li>
                </ul>
            </div>

            <div class="block" id="delivery">
                <h4>2. Delivery</h4>
                <ul class="policy-list">
                    <li>Same-day rider dispatch across Accra, nationwide across Ghana, and DHL worldwide shipping.</li>
                    <li>Walk-in pickup and wig installation are available at Hair To Toe Beauty Palace, Madina / IPS Road, Accra.</li>
                    <li>Exact delivery fee is confirmed on WhatsApp based on your location.</li>
                </ul>
            </div>

            <div class="block" id="exchanges">
                <h4>3. Refunds and exchanges</h4>
                <ul class="policy-list">
                    <li>For hygiene reasons, wigs with cut lace, applied glue, or altered styling cannot be returned or exchanged.</li>
                    <li>Unopened, unworn units with intact lace and original packaging may be exchanged within 48 hours.</li>
                    <li>Custom-colored or custom-made units are final sale.</li>
                </ul>
            </div>

            <p class="text-2" style="margin-top:30px">
                Confirm any hair texture, length, or cap size questions on WhatsApp (<strong>055 842 0080</strong>) before ordering.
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
