@extends('admin.layouts.app')

@section('title', 'Order ' . $order->order_number)
@section('content')
    <div class="card">
        <div class="page-head">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="background: #ffffff; padding: 4px 10px; border-radius: 8px; border: 1.5px solid rgba(197, 139, 43, 0.4); display: inline-flex; align-items: center;">
                    <img src="{{ asset('images/hairtotoe-logo.svg') }}" alt="Hair To Toe" style="height: 24px; object-fit: contain;">
                </div>
                <h3 class="page-title" style="margin: 0;">Order #{{ $order->order_number }}</h3>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">Back to Orders</a>
        </div>
        <table style="max-width:600px;">
            <tbody>
                <tr><th>Customer</th><td><strong>{{ $order->user?->name ?? $order->deliveryInformation?->recipient_name ?? 'Guest Customer' }}</strong> ({{ $order->deliveryInformation?->phone ?? $order->user?->phone ?? 'N/A' }})</td></tr>
                <tr><th>Subtotal</th><td>GH₵{{ number_format($order->subtotal, 2) }}</td></tr>
                <tr><th>Delivery Fee</th><td>GH₵{{ number_format($order->delivery_fee, 2) }}</td></tr>
                <tr><th>Total</th><td><strong style="color: #c58b2b; font-size: 16px;">GH₵{{ number_format($order->total, 2) }}</strong></td></tr>
                <tr><th>Payment Status</th><td>@if($order->payment_status==='SUCCESSFUL' || $order->payment_status==='paid')<span class="badge badge-success">Paid</span>@else<span class="badge badge-warning">{{ $order->payment_status }}</span>@endif</td></tr>
                <tr><th>Order Status</th><td><span class="badge badge-info">{{ $order->order_status }}</span></td></tr>
                <tr><th>Created</th><td>{{ $order->created_at?->format('M d, Y H:i') }}</td></tr>
                @if($order->deliveryInformation?->phone)
                <tr>
                    <th>Customer WhatsApp</th>
                    <td>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->deliveryInformation->phone) }}?text={{ rawurlencode('Hello ' . $order->deliveryInformation->recipient_name . '! This is Hair To Toe regarding your order #' . $order->order_number . '.') }}" target="_blank" class="btn btn-sm" style="background:#25D366; color:#fff; font-weight:700;">
                            💬 Chat Customer on WhatsApp ↗
                        </a>
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="card">
        <h3 style="margin-bottom:16px;">Items</h3>
        <table>
            <thead><tr><th>Product</th><th>Size</th><th>Qty</th><th>Unit Price</th><th>Total</th></tr></thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td><strong>{{ $item->product_name }}</strong></td>
                    <td><span class="badge badge-gold">{{ $item->size ?: 'Standard' }}</span></td>
                    <td>{{ $item->quantity }}</td>
                    <td>GH₵{{ number_format($item->unit_price, 2) }}</td>
                    <td><strong>GH₵{{ number_format($item->total, 2) }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($order->deliveryInformation)
    <div class="card">
        <h3 style="margin-bottom:16px;">Delivery Information</h3>
        <table style="max-width:600px;">
            <tbody>
                <tr><th>Recipient</th><td>{{ $order->deliveryInformation->recipient_name }}</td></tr>
                <tr><th>Phone</th><td>{{ $order->deliveryInformation->phone }}</td></tr>
                <tr><th>Address</th><td>{{ $order->deliveryInformation->address }}{{ $order->deliveryInformation->city ? ', '.$order->deliveryInformation->city : '' }}</td></tr>
                @if($order->deliveryInformation->additional_notes)<tr><th>Notes</th><td>{{ $order->deliveryInformation->additional_notes }}</td></tr>@endif
            </tbody>
        </table>
    </div>
    @endif

    <div class="card">
        <h3 style="margin-bottom:16px;">Update Order Status</h3>
        <form method="POST" action="{{ route('admin.orders.status', $order) }}">
            @csrf @method('PATCH')
            <div class="toolbar">
                <select name="order_status" class="search-input">
                    @foreach(['PENDING','PAYMENT_PENDING','PAID','PROCESSING','READY','OUT_FOR_DELIVERY','DELIVERED','CANCELLED'] as $s)
                        <option value="{{ $s }}" @if($order->order_status===$s)selected @endif>{{ $s }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary">Update Status</button>
            </div>
            <p class="muted mt-2">Note: Only valid status transitions are permitted.</p>
        </form>
    </div>
@endsection
