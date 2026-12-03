@extends('store.layouts.app')

@section('title', 'Contact Us — Curves & Tees')
@section('header_mode', 'home')
@section('active_nav', 'contact')

@section('content')
    <div class="tf-page-title slim">
        <div class="container-full">
            <div class="heading">Contact Us</div>
        </div>
    </div>

    <div class="ph plain i10 map-wrap" role="img" aria-label="Curves and Tees Madina Boutique"></div>

    <section class="contact-wrap">
        <div class="tf-content-left info wow">
            <h5>Visit Our Store</h5>

            <h6>Address</h6>
            <p>Curves and Tees, Madina, Accra</p>

            <h6>Phone / WhatsApp</h6>
            <p><a href="https://wa.me/233571038444" target="_blank" rel="noopener">057 103 8444</a></p>

            <h6>Instagram</h6>
            <p><a href="https://www.instagram.com/curves_and_tees/?hl=en" target="_blank" rel="noopener">@curves_and_tees</a></p>

            <h6>Opening Hours</h6>
            <p>Monday – Saturday: 9:00 AM – 7:00 PM</p>

            <a href="https://goo.gl/maps/S7qtVqWJsK31mJtr8" target="_blank" rel="noopener" class="btn-line">
                Open in Google Maps
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>
            </a>
        </div>

        <div class="tf-content-right wow" style="--d:.1s">
            <h5 class="serif" style="font-size:32px;line-height:38px;margin-bottom:12px">Get in Touch</h5>
            <p class="text-2" style="margin-bottom:24px">Questions about sizes, stock or delivery? Send a message and it opens in WhatsApp, ready to send.</p>

            <form id="contactWaForm">
                <div class="grid-2">
                    <div class="tf-field">
                        <input id="cName" placeholder="Name *" required aria-label="Name">
                    </div>
                    <div class="tf-field">
                        <input id="cArea" placeholder="Area / town" aria-label="Area">
                    </div>
                </div>
                <div class="tf-field">
                    <input id="cPhone" type="tel" placeholder="Phone Number *" required aria-label="Phone number">
                </div>
                <div class="tf-field">
                    <textarea id="cMsg" placeholder="Message" style="height:112px" required aria-label="Message"></textarea>
                </div>
                <button type="submit" class="tf-btn btn-fill w-100">Send on WhatsApp</button>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.getElementById('contactWaForm')?.addEventListener('submit', function (e) {
        e.preventDefault();
        const name = document.getElementById('cName').value.trim();
        const area = document.getElementById('cArea').value.trim();
        const phone = document.getElementById('cPhone').value.trim();
        const message = document.getElementById('cMsg').value.trim();

        saveCustomerInfo(name, phone);
        trackCustomerLead({
            name,
            phone,
            action_type: 'whatsapp_general',
            product_name: 'Contact Page Inquiry',
            notes: (area ? `Area: ${area} | ` : '') + message
        });

        const text = `Hello Curves and Tees, this is ${name} (${phone})${area ? ' from ' + area : ''}.\n${message}`;
        window.open(waHref(text), '_blank');
    });
</script>
@endpush
