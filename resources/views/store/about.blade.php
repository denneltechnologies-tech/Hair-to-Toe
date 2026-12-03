@extends('store.layouts.app')

@section('title', 'About Us — Curves & Tees')
@section('header_mode', 'home')
@section('active_nav', 'about')

@section('content')
    <section class="tf-slideshow" style="height:580px">
        <div class="slide active" style="grid-template-columns:1fr;background:none">
            <div class="ph i10" style="position:absolute;inset:0"></div>
            <div style="position:absolute;inset:0;background:linear-gradient(90deg, rgba(0,0,0,.45), rgba(0,0,0,.15));z-index:1;"></div>
            <div class="box-content" style="position:relative;z-index:2;max-width:760px">
                <h1 class="heading fade-item fade-item-1" style="color:#fff;text-shadow:0 2px 30px rgba(0,0,0,.45)">Quality, from Madina</h1>
            </div>
        </div>
    </section>

    <section class="about-section wow">
        <div class="heading">We are Curves and Tees</div>
        <p>Curves and Tees is a luxury boutique in Madina, Accra, with quality dresses, sets and jumpsuits curated to flatter every silhouette. We deliver across Ghana and worldwide. WhatsApp 057 103 8444.</p>
    </section>

    <div class="tf-content-wrap">
        <div class="ph i2 wow"></div>
        <div class="wow">
            <div class="sub">Quality</div>
            <div class="heading">Luxury boutique</div>
            <p>Statement dresses, structured corporate wear, ruffles, and two-piece sets chosen thoughtfully for every occasion.</p>
            <a href="{{ route('store.shop') }}" class="btn-line" style="margin-top:8px;">
                Explore the collection
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
            </a>
        </div>
    </div>

    <div class="tf-content-wrap rev" style="padding-top:0">
        <div class="ph i4 wow"></div>
        <div class="wow">
            <div class="sub">Exchange</div>
            <div class="heading">Within 48 hours</div>
            <p>Shop with confidence from Madina or anywhere in the world. Exchanges are welcome within 48 hours. No refund. White dresses are not returnable.</p>
            <a href="{{ route('store.policy') }}" class="btn-line" style="margin-top:8px;">
                Read shop policies
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
            </a>
        </div>
    </div>

    <div class="iconbox-row" style="padding-bottom:90px">
        <div class="wow">
            <div class="ic">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6 7-12a7 7 0 0 0-14 0c0 6 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>
            </div>
            <h6>Madina</h6>
            <p>Accra Boutique Showroom</p>
        </div>
        <div class="wow">
            <div class="ic">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 6h12v10H2zM14 10h4l3 3v3h-7"/><circle cx="6" cy="18" r="2"/><circle cx="17" cy="18" r="2"/></svg>
            </div>
            <h6>Worldwide</h6>
            <p>Fast Dispatch &amp; Delivery</p>
        </div>
        <div class="wow">
            <div class="ic">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 5 6v6c0 4.4 3 7.6 7 9 4-1.4 7-4.6 7-9V6z"/><path d="m9 12 2 2 4-4"/></svg>
            </div>
            <h6>Exchange</h6>
            <p>Within 48 hours</p>
        </div>
    </div>
@endsection
