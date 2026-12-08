@extends('store.layouts.app')

@section('title', 'About Us — Hair To Toe Beauty Palace')
@section('header_mode', 'home')
@section('active_nav', 'about')

@section('content')
    <section class="about-hero">
        <div class="ph i10 about-hero-bg"></div>
        <div class="about-hero-scrim"></div>
        <div class="about-hero-content">
            <h1 class="heading">Beauty, from Hair To Toe</h1>
        </div>
    </section>

    <section class="about-section wow">
        <div class="heading">We are Hair To Toe Beauty Palace</div>
        <p>Hair To Toe Beauty Palace is Accra's premier destination for 100% virgin hair, HD lace frontal wigs, signature pixie &amp; bob units, custom coloring, and full-service beauty care at our **East Legon** &amp; **Teshie** branches. WhatsApp 055 842 0080 or 054 372 3752.</p>
    </section>

    <div class="tf-content-wrap">
        <div class="ph has-media wow">
            <img src="{{ asset('images/shopfront.jpg') }}" alt="Hair To Toe Beauty Palace Storefront" style="object-position:center;">
        </div>
        <div class="wow">
            <div class="sub">100% Virgin Hair</div>
            <div class="heading">Luxury wigs &amp; bundles</div>
            <p>Bone straight, bouncy body wave, deep curls, braided units, and sleek bobs — every unit is hand-selected for fullness, natural-looking HD lace melt, and long-lasting shine.</p>
            <a href="{{ route('store.shop') }}" class="btn-line" style="margin-top:8px;">
                Explore our wigs
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
            </a>
        </div>
    </div>

    <div class="tf-content-wrap rev" style="padding-top:0">
        <div class="ph i2 wow"></div>
        <div class="wow">
            <div class="sub">Beauty Palace</div>
            <div class="heading">Salon &amp; self-care</div>
            <p>From flawless lace frontal installations and wig revamping to braids, manicure, pedicure, and lashes — step in and leave glowing from hair to toe.</p>
            <a href="{{ route('store.contact') }}" class="btn-line" style="margin-top:8px;">
                Book an appointment
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
            </a>
        </div>
    </div>

    <div class="iconbox-row" style="padding-bottom:90px">
        <div class="wow">
            <div class="ic">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6 7-12a7 7 0 0 0-14 0c0 6 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>
            </div>
            <h6>Accra Branches</h6>
            <p>East Legon &amp; Teshie Showrooms</p>
        </div>
        <div class="wow">
            <div class="ic">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 6h12v10H2zM14 10h4l3 3v3h-7"/><circle cx="6" cy="18" r="2"/><circle cx="17" cy="18" r="2"/></svg>
            </div>
            <h6>Worldwide</h6>
            <p>Accra, Ghana &amp; Global Dispatch</p>
        </div>
        <div class="wow">
            <div class="ic">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 5 6v6c0 4.4 3 7.6 7 9 4-1.4 7-4.6 7-9V6z"/><path d="m9 12 2 2 4-4"/></svg>
            </div>
            <h6>100% Virgin</h6>
            <p>Verified Premium Human Hair</p>
        </div>
    </div>
@endsection
