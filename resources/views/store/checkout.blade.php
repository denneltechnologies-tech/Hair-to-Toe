@extends('store.layouts.app')

@section('title', 'Check Out — Hair To Toe Beauty Palace')

@section('content')
    <div class="tf-page-title slim">
        <div class="container-full">
            <div class="heading">Check Out</div>
        </div>
    </div>

    <section class="container">
        <div class="empty-state is-hidden" id="checkoutEmptyWarning">
            <p class="text-2" style="margin-bottom:22px">Your shopping bag is empty.</p>
            <a href="{{ route('store.shop') }}" class="tf-btn btn-fill">Explore Products</a>
        </div>

        <form class="page-cart-wrap" id="checkoutForm" onsubmit="handleCheckoutSubmit(event)">
            @csrf
            <div>
                <h5 class="serif" style="font-size:32px;line-height:38px;margin-bottom:8px">Delivery details</h5>
                <p class="text-2" style="margin-bottom:24px">Your order is recorded and confirmed with Hair To Toe Beauty Palace in Accra for fast dispatch.</p>

                <div class="tf-field">
                    <label for="recipient_name">Full Name *</label>
                    <input type="text" id="recipient_name" name="recipient_name" required placeholder="e.g. Ama Mensah">
                </div>

                <div class="grid-2">
                    <div class="tf-field">
                        <label for="phone">WhatsApp / Phone Number *</label>
                        <input type="tel" id="phone" name="phone" required placeholder="e.g. 055 842 0080">
                    </div>
                    <div class="tf-field">
                        <label for="regionSelect">Region</label>
                        <select id="regionSelect">
                            <option value="Greater Accra">Greater Accra</option>
                            <option value="Ashanti">Ashanti</option>
                            <option value="Central">Central</option>
                            <option value="Western">Western</option>
                            <option value="Eastern">Eastern</option>
                            <option value="Volta">Volta</option>
                            <option value="Northern">Northern</option>
                            <option value="International">International / Worldwide</option>
                        </select>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="tf-field">
                        <label for="city">Town / City *</label>
                        <input type="text" id="city" name="city" required value="Accra" placeholder="e.g. Madina, East Legon, Accra">
                    </div>
                    <div class="tf-field">
                        <label for="address">Delivery Address / Landmark *</label>
                        <input type="text" id="address" name="address" required placeholder="e.g. Madina Estate, House #24">
                    </div>
                </div>

                <div class="tf-field">
                    <label for="additional_notes">Order notes (optional)</label>
                    <textarea id="additional_notes" name="additional_notes" placeholder="Preferred delivery time, wig length/cap notes, or salon pickup"></textarea>
                </div>

                <h5 class="serif" style="font-size:28px;line-height:34px;margin:28px 0 14px">Payment method</h5>

                <label class="option-card active" onclick="selectPaymentMethod('whatsapp')">
                    <input type="radio" name="payment_method" value="whatsapp" checked>
                    <div>
                        <strong>Send order on WhatsApp (Recommended)</strong>
                        <small>Opens your order in WhatsApp (+233 55 842 0080) so Hair To Toe can confirm stock, delivery fee and MoMo payment.</small>
                    </div>
                </label>

                <label class="option-card" onclick="selectPaymentMethod('paystack')">
                    <input type="radio" name="payment_method" value="paystack">
                    <div>
                        <strong>Pay Online with Paystack (MoMo / Card)</strong>
                        <small>Pay securely now via MTN Mobile Money, Telecel Cash, AT Money, or Visa/Mastercard.</small>
                    </div>
                </label>

                <label class="option-card" onclick="selectPaymentMethod('cash_on_delivery')">
                    <input type="radio" name="payment_method" value="cash_on_delivery">
                    <div>
                        <strong>Pay on Delivery (Accra)</strong>
                        <small>Pay via Mobile Money transfer or Cash upon rider arrival.</small>
                    </div>
                </label>
            </div>

            <aside class="cart-summary">
                <h5 class="serif" style="font-size:26px;font-weight:600;margin-bottom:16px">Your order</h5>
                <div id="checkoutItemsList"></div>

                <div class="row" style="margin-top:10px;">
                    <span>Subtotal</span>
                    <span id="checkoutSubtotal">GH₵ 0.00</span>
                </div>
                <div class="row">
                    <span>Delivery</span>
                    <span class="text-2">Confirmed on WhatsApp</span>
                </div>
                <div class="row total">
                    <span>Total</span>
                    <span id="checkoutTotal" class="text-primary">GH₵ 0.00</span>
                </div>

                <p class="text-2" style="margin:16px 0;font-size:13px;">
                    Delivery fee and dispatch timing are confirmed with Hair To Toe on WhatsApp.
                </p>

                <label class="check" style="margin-bottom:18px">
                    <input type="checkbox" required checked>
                    <span>I have read the <a href="{{ route('store.policy') }}" style="text-decoration:underline">shop policies</a>.</span>
                </label>

                <button type="submit" class="tf-btn btn-fill w-100" id="submitOrderBtn" style="height:48px;font-weight:600;">
                    <span id="submitBtnText">Send order on WhatsApp</span>
                </button>
            </aside>
        </form>
    </section>
@endsection

@push('scripts')
<script>
    function renderCheckoutItems() {
        const form = document.getElementById('checkoutForm');
        const emptyWarning = document.getElementById('checkoutEmptyWarning');
        const listEl = document.getElementById('checkoutItemsList');
        const subtotalEl = document.getElementById('checkoutSubtotal');
        const totalEl = document.getElementById('checkoutTotal');

        const saved = getSavedCustomer();
        const nameInp = document.getElementById('recipient_name');
        const phoneInp = document.getElementById('phone');
        const noteInp = document.getElementById('additional_notes');
        if (nameInp && !nameInp.value && saved.name) nameInp.value = saved.name;
        if (phoneInp && !phoneInp.value && saved.phone) phoneInp.value = saved.phone;
        if (noteInp && !noteInp.value) noteInp.value = sessionStorage.getItem('ct_order_note') || '';

        if (!cart || cart.length === 0) {
            form?.classList.add('is-hidden');
            emptyWarning?.classList.remove('is-hidden');
            return;
        }

        form?.classList.remove('is-hidden');
        emptyWarning?.classList.add('is-hidden');

        listEl.innerHTML = cart.map(item => `
            <div class="mini-item" style="grid-template-columns:60px 1fr auto;align-items:center;padding:12px 0;gap:14px;">
                <div class="ph has-media" style="width:60px"><img src="${item.image || '/images/editorial/9.jpg'}" alt="${item.name}"></div>
                <div>
                    <div style="font-weight:500;">${item.name}</div>
                    <div class="meta">Size: ${item.size || 'Standard'} · Qty: ${item.quantity}</div>
                </div>
                <b style="color:var(--primary);">${formatMoney(item.price * item.quantity)}</b>
            </div>
        `).join('');

        const sub = formatMoney(cartSubtotal());
        if (subtotalEl) subtotalEl.textContent = sub;
        if (totalEl) totalEl.textContent = sub;
    }

    function selectPaymentMethod(method) {
        document.querySelectorAll('.option-card').forEach(c => c.classList.remove('active'));
        const active = document.querySelector(`input[name="payment_method"][value="${method}"]`)?.closest('.option-card');
        if (active) active.classList.add('active');

        const btnText = document.getElementById('submitBtnText');
        if (!btnText) return;
        if (method === 'whatsapp') btnText.textContent = 'Send order on WhatsApp';
        else if (method === 'paystack') btnText.textContent = 'Pay online with Paystack';
        else btnText.textContent = 'Confirm Order (Pay on Delivery)';
    }

    async function handleCheckoutSubmit(e) {
        e.preventDefault();
        if (!cart || !cart.length) {
            showToast('Your bag is empty');
            return;
        }

        const btn = document.getElementById('submitOrderBtn');
        const btnText = document.getElementById('submitBtnText');
        const originalText = btnText.textContent;
        btn.disabled = true;
        btnText.textContent = 'Processing order...';

        const form = document.getElementById('checkoutForm');
        const fd = new FormData(form);
        const region = document.getElementById('regionSelect')?.value || '';
        const cityRaw = (fd.get('city') || '').toString().trim();
        const combinedCity = region && !cityRaw.toLowerCase().includes(region.toLowerCase()) ? `${cityRaw}, ${region}` : cityRaw;

        saveCustomerInfo(fd.get('recipient_name'), fd.get('phone'));

        const payload = {
            recipient_name: fd.get('recipient_name'),
            phone: fd.get('phone'),
            address: fd.get('address'),
            city: combinedCity,
            additional_notes: fd.get('additional_notes'),
            payment_method: fd.get('payment_method'),
            items: cart.map(item => ({
                product_id: item.id,
                quantity: item.quantity,
                size: item.size
            }))
        };

        try {
            const res = await fetch('{{ route('store.checkout.submit') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(payload)
            });

            const data = await res.json();
            if (data.success) {
                cart = [];
                saveCart();
                sessionStorage.removeItem('ct_order_note');

                if (payload.payment_method === 'whatsapp' && data.whatsapp_url) {
                    window.open(data.whatsapp_url, '_blank');
                }
                window.location.href = data.redirect_url;
            } else {
                showToast(data.message || 'Unable to place order. Please try again.');
                btn.disabled = false;
                btnText.textContent = originalText;
            }
        } catch (err) {
            showToast('Connection error. Please try again.');
            btn.disabled = false;
            btnText.textContent = originalText;
        }
    }

    document.addEventListener('cart:change', renderCheckoutItems);
    document.addEventListener('DOMContentLoaded', renderCheckoutItems);
</script>
@endpush
