@extends('store.layouts.app')

@section('title', 'Your Wishlist — Curves & Tees')

@section('content')
    <div class="tf-page-title slim">
        <div class="container-full">
            <div class="heading">Your wishlist</div>
        </div>
    </div>

    <section class="container" style="padding:60px var(--pad-x) 90px">
        <div class="grid-layout" id="wishGrid">
            @foreach($products as $product)
                <div class="wish-card-wrap is-hidden" data-prod-id="{{ $product->id }}">
                    @include('store.partials.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>

        <div class="empty-state is-hidden" id="wishEmpty">
            <p class="text-2" style="margin-bottom:22px">No products were added to the wishlist.</p>
            <a class="tf-btn btn-fill" href="{{ route('store.shop') }}">Back to Shopping</a>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        function renderWishlist() {
            const cards = [...document.querySelectorAll('#wishGrid .wish-card-wrap')];
            let shown = 0;
            cards.forEach(c => {
                const match = wish.includes(Number(c.dataset.prodId));
                c.classList.toggle('is-hidden', !match);
                if (match) shown++;
            });
            document.getElementById('wishEmpty')?.classList.toggle('is-hidden', shown > 0);
        }
        document.addEventListener('wish:change', renderWishlist);
        document.addEventListener('DOMContentLoaded', renderWishlist);
        renderWishlist();
    })();
</script>
@endpush
