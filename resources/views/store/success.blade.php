@extends('store.layouts.app')

@section('title', 'Order Received — Curves & Tees #' . $order->order_number)

@section('content')
    <div class="tf-page-title slim">
        <div class="container-full">
            <div class="tf-breadcrumb-list">
                <a href="{{ route('store.index') }}">Home</a>
                <span class="sep">›</span>
                <span>Order #{{ $order->order_number }}</span>
            </div>
            <div class="heading">Thank You, {{ $order->deliveryInformation?->recipient_name }}</div>
            <p>Your order has been received by Curves and Tees, Madina, Accra.</p>
        </div>
    </div>

    <section class="container" style="max-width:860px;padding:60px var(--pad-x) 90px;">
        <div style="background:var(--cream);border:1px solid var(--line);border-radius:10px;padding:36px;text-align:center;margin-bottom:36px;">
            <div style="display:inline-block;background:var(--main);color:#fff;padding:5px 16px;border-radius:999px;font-size:12px;font-weight:700;letter-spacing:.08em;margin-bottom:14px;">
                ORDER #{{ $order->order_number }}
            </div>
            <h3 class="serif" style="font-size:32px;margin-bottom:10px;">Confirm Instantly on WhatsApp</h3>
            <p class="text-2" style="max-width:520px;margin:0 auto 22px;">
                Tap below to open your order summary in WhatsApp (<strong>057 103 8444</strong>) so our Madina boutique team can confirm delivery fee and dispatch immediately.
            </p>
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="tf-btn" style="background:#25D366;color:#fff;border-color:#25D366;padding:15px 32px;font-size:15px;font-weight:700;">
                Open Order in WhatsApp →
            </a>
        </div>

        <div style="border:1px solid var(--line);border-radius:8px;padding:32px;background:#fff;">
            <h4 class="serif" style="font-size:26px;margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid var(--line);">Order Summary</h4>
            @foreach($order->items as $item)
                <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid #f5f0ef;">
                    <div>
                        <strong>{{ $item->product_name }}</strong>
                        @if($item->size)
                            <span class="text-2" style="font-size:13px;"> (Size: {{ $item->size }})</span>
                        @endif
                        <span class="text-2" style="font-size:13px;"> × {{ $item->quantity }}</span>
                    </div>
                    <div style="font-weight:600;">GH₵ {{ number_format((float) $item->total, 2) }}</div>
                </div>
            @endforeach

            <div style="display:flex;justify-content:space-between;padding:12px 0;color:var(--text-2);">
                <span>Delivery</span>
                <span>Confirmed on WhatsApp</span>
            </div>

            <div style="display:flex;justify-content:space-between;padding-top:16px;margin-top:8px;border-top:1px solid var(--line);font-size:20px;font-weight:700;">
                <span>Total</span>
                <span class="text-primary">GH₵ {{ number_format((float) $order->total, 2) }}</span>
            </div>

            <div style="margin-top:26px;padding:18px;background:var(--cream);border-radius:6px;font-size:13.5px;line-height:1.7;color:var(--text-2);">
                <strong style="color:var(--main);">Delivery Details</strong><br>
                Recipient: {{ $order->deliveryInformation?->recipient_name }} ({{ $order->deliveryInformation?->phone }})<br>
                Address: {{ $order->deliveryInformation?->address }}, {{ $order->deliveryInformation?->city }}<br>
                @if(!empty($order->deliveryInformation?->additional_notes))
                    Notes: {{ $order->deliveryInformation?->additional_notes }}<br>
                @endif
                Status: {{ ucfirst($order->payment_status) }}
            </div>

            <div style="display:flex;gap:12px;justify-content:center;margin-top:28px;flex-wrap:wrap;">
                <a href="{{ route('store.shop') }}" class="tf-btn btn-fill">Continue Shopping</a>
                <a href="{{ route('store.index') }}" class="tf-btn btn-outline">Back to Home</a>
            </div>
        </div>
    </section>
@endsection
