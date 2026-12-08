@extends('store.layouts.app')

@section('title', 'Contact Us — Hair To Toe Beauty Palace')
@section('header_mode', 'home')
@section('active_nav', 'contact')

@section('content')
    <div class="tf-page-title slim">
        <div class="container-full">
            <div class="heading">Contact Us</div>
        </div>
    </div>

    <div class="ph plain has-media map-wrap" role="img" aria-label="Hair To Toe Beauty Palace Showroom">
        <img src="{{ asset('images/shopfront.jpg') }}" alt="Hair To Toe Beauty Palace Shopfront" style="object-position:center;">
    </div>

    <section class="contact-wrap">
        <div class="tf-content-left info wow">
            <h5>Visit Our Beauty Palace</h5>

            <h6>Branches</h6>
            <p>East Legon Branch &amp; Teshie Branch, Accra, Ghana</p>

            <h6>Phone / WhatsApp</h6>
            <p>
                <a href="https://wa.me/233558420080" target="_blank" rel="noopener">055 842 0080</a>
                &nbsp;/&nbsp;
                <a href="https://wa.me/233543723752" target="_blank" rel="noopener">054 372 3752</a>
            </p>

            <h6>Instagram</h6>
            <p><a href="https://www.instagram.com/hairtotoegh/?hl=en" target="_blank" rel="noopener">@hairtotoegh</a></p>

            <h6>Opening Hours</h6>
            <p>Monday – Saturday: 8:30 AM – 8:00 PM</p>

            <a href="https://maps.google.com/?q=Hair+to+Toe+Beauty+Palace+Accra" target="_blank" rel="noopener" class="btn-line">
                Open in Google Maps
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>
            </a>
        </div>

        <div class="tf-content-right wow" style="--d:.1s">
            <h5 class="serif" style="font-size:32px;line-height:38px;margin-bottom:12px">Get in Touch</h5>
            <p class="text-2" style="margin-bottom:24px">Questions about wig lengths, lace types, salon bookings, or delivery? Send a message and it opens in WhatsApp, ready to send.</p>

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

        const text = `Hello Hair To Toe Beauty Palace, this is ${name} (${phone})${area ? ' from ' + area : ''}.\n${message}`;
        window.open(waHref(text), '_blank');
    });
</script>
@endpush
