@extends('store.layouts.app')

@section('title', 'Shopping Cart — Curves & Tees')

@section('content')
    <div class="tf-page-title slim">
        <div class="container-full">
            <div class="heading">Shopping Cart</div>
        </div>
    </div>

    <section class="container">
        <div class="empty-state is-hidden" id="cartEmpty">
            <p class="text-2" style="margin-bottom:22px">Your cart is empty</p>
            <a class="tf-btn btn-fill" href="{{ route('store.shop') }}">Explore Products</a>
        </div>

        <div class="page-cart-wrap" id="cartFull">
            <div>
                <div class="table-wrap">
                    <table class="tf-table-page">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody id="cartRows"></tbody>
                    </table>
                </div>
            </div>

            <aside class="cart-summary">
                <div class="row">
                    <span>Subtotal</span>
                    <span id="cartSub">GH₵ 0.00</span>
                </div>
                <div class="tf-field" style="margin-top:14px">
                    <label for="orderNote">Add order note</label>
                    <textarea id="orderNote" style="height:100px" placeholder="How can we help you?"></textarea>
                </div>
                <div class="row total">
                    <span>Total</span>
                    <span id="cartTot">GH₵ 0.00</span>
                </div>
                <p class="text-2" style="font-size:12px;margin:6px 0 16px">Delivery fee is confirmed on WhatsApp</p>
                <label class="check" style="margin-bottom:16px">
                    <input type="checkbox" id="agreeCart" checked>
                    <span>I have read the <a href="{{ route('store.policy') }}" style="text-decoration:underline">shop policies</a></span>
                </label>
                <a href="{{ route('store.checkout') }}" class="tf-btn btn-fill w-100" id="goCheckout">Check out</a>
            </aside>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const emptyEl = document.getElementById('cartEmpty');
        const fullEl = document.getElementById('cartFull');
        const rowsEl = document.getElementById('cartRows');
        const subEl = document.getElementById('cartSub');
        const totEl = document.getElementById('cartTot');
        const noteEl = document.getElementById('orderNote');
        const goBtn = document.getElementById('goCheckout');

        if (noteEl) {
            noteEl.value = sessionStorage.getItem('ct_order_note') || '';
            noteEl.addEventListener('input', () => sessionStorage.setItem('ct_order_note', noteEl.value));
        }

        function renderPageCart() {
            if (!cart || !cart.length) {
                emptyEl?.classList.remove('is-hidden');
                fullEl?.classList.add('is-hidden');
                return;
            }
            emptyEl?.classList.add('is-hidden');
            fullEl?.classList.remove('is-hidden');

            rowsEl.innerHTML = cart.map((item, i) => `
                <tr>
                    <td>
                        <div class="prod">
                            <a href="/product/${item.id}">
                                <div class="ph has-media"><img src="${item.image || '/images/editorial/9.jpg'}" alt="${item.name}"></div>
                            </a>
                            <div>
                                <a href="/product/${item.id}" style="font-weight:500;">${item.name}</a>
                                <div class="text-2" style="font-size:12px;margin-top:3px;">Size: ${item.size || 'Ask for your size'}</div>
                                <button type="button" class="remove" onclick="removeCartItem(${i})" style="margin-top:6px">Remove</button>
                            </div>
                        </div>
                    </td>
                    <td data-label="Price">${formatMoney(item.price)}</td>
                    <td data-label="Quantity">
                        <div class="wg-quantity sm">
                            <button type="button" onclick="changeCartQty(${i}, -1)" aria-label="Decrease">−</button>
                            <input value="${item.quantity}" readonly aria-label="Quantity">
                            <button type="button" onclick="changeCartQty(${i}, 1)" aria-label="Increase">+</button>
                        </div>
                    </td>
                    <td data-label="Total" style="font-weight:700;color:var(--primary);">${formatMoney(item.price * item.quantity)}</td>
                </tr>
            `).join('');

            const sub = formatMoney(cartSubtotal());
            if (subEl) subEl.textContent = sub;
            if (totEl) totEl.textContent = sub;
        }

        goBtn?.addEventListener('click', (e) => {
            const agree = document.getElementById('agreeCart');
            if (agree && !agree.checked) {
                e.preventDefault();
                showToast('Please tick that you have read the shop policies');
            }
        });

        document.addEventListener('cart:change', renderPageCart);
        document.addEventListener('DOMContentLoaded', renderPageCart);
        renderPageCart();
    })();
</script>
@endpush
