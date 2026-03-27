@extends('layouts.app')
@section('title', 'Order Confirmed — ' . $order->order_number)

@section('content')
    <div class="container-xl" style="padding-top:56px;padding-bottom:56px;max-width:760px;">

        {{-- Success header --}}
        <div style="text-align:center;margin-bottom:40px;">
            <div
                style="width:72px;height:72px;background:#dcfce7;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <i class="fa fa-check" style="font-size:2rem;color:#16a34a;"></i>
            </div>
            <h2 style="font-weight:800;color:var(--primary);margin-bottom:8px;">Order Placed Successfully!</h2>
            <p style="color:var(--text-muted);font-size:15px;margin-bottom:4px;">
                Thank you for your order. A confirmation email has been sent.
            </p>
            <div
                style="display:inline-block;background:var(--bg-light);border-radius:8px;padding:8px 20px;font-family:monospace;font-weight:700;font-size:1.1rem;color:var(--primary);margin-top:8px;">
                {{ $order->order_number }}
            </div>
        </div>

        {{-- Order summary card --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;overflow:hidden;">
            <div style="padding:18px 20px;border-bottom:1px solid var(--border);background:var(--primary);">
                <h5 style="margin:0;font-weight:700;color:#fff;font-size:1rem;">Order Summary</h5>
            </div>
            <div style="padding:20px;">
                @foreach ($order->items as $item)
                    <div
                        style="display:flex;align-items:center;gap:14px;padding:10px 0;border-bottom:1px solid var(--border);">
                        <div
                            style="width:52px;height:52px;flex-shrink:0;background:var(--bg-light);border-radius:8px;overflow:hidden;display:flex;align-items:center;justify-content:center;">
                            <img src="{{ $item->part_image }}" alt=""
                                style="max-width:100%;max-height:100%;object-fit:contain;padding:4px;"
                                onerror="this.src='/images/part-placeholder.png'">
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-weight:600;font-size:14px;color:var(--text-dark);">{{ $item->part_name }}</div>
                            <div style="font-size:12px;color:var(--text-muted);font-family:monospace;">
                                {{ $item->part_number }}</div>
                            <div style="font-size:12px;color:var(--text-muted);">Qty: {{ $item->quantity }} ×
                                ${{ number_format($item->unit_price, 2) }}</div>
                        </div>
                        <div style="font-weight:700;font-size:14px;">${{ number_format($item->subtotal, 2) }}</div>
                    </div>
                @endforeach

                {{-- Totals --}}
                <div style="margin-top:16px;">
                    @foreach ([['Subtotal', '$' . number_format($order->subtotal, 2)], ['Shipping', $order->shipping_amount == 0 ? 'FREE' : '$' . number_format($order->shipping_amount, 2)], $order->discount_amount > 0 ? ['Discount', '-$' . number_format($order->discount_amount, 2)] : null] as $row)
                        @if ($row)
                            <div class="d-flex justify-content-between mb-1" style="font-size:13px;">
                                <span style="color:var(--text-muted);">{{ $row[0] }}</span>
                                <span>{{ $row[1] }}</span>
                            </div>
                        @endif
                    @endforeach
                    <hr style="margin:10px 0;">
                    <div class="d-flex justify-content-between">
                        <span style="font-weight:700;font-size:1rem;">Total Paid</span>
                        <span
                            style="font-weight:800;font-size:1.15rem;color:var(--primary);">${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Shipping details --}}
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                    <div style="padding:16px 20px;border-bottom:1px solid var(--border);">
                        <h6 style="margin:0;font-weight:700;font-size:13px;">
                            <i class="fa fa-map-marker-alt me-2 text-accent"></i>Shipping To
                        </h6>
                    </div>
                    <div style="padding:16px 20px;font-size:13px;color:var(--text-muted);line-height:1.7;">
                        <strong style="color:var(--text-dark);">{{ $order->ship_full_name }}</strong><br>
                        {{ $order->ship_address_line1 }}<br>
                        @if ($order->ship_address_line2)
                            {{ $order->ship_address_line2 }}<br>
                        @endif
                        {{ $order->ship_city }}, {{ $order->ship_state }} {{ $order->ship_zip }}<br>
                        {{ $order->ship_country }}
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                    <div style="padding:16px 20px;border-bottom:1px solid var(--border);">
                        <h6 style="margin:0;font-weight:700;font-size:13px;">
                            <i class="fa fa-info-circle me-2 text-accent"></i>Order Details
                        </h6>
                    </div>
                    <div style="padding:16px 20px;font-size:13px;line-height:1.9;">
                        <div class="d-flex justify-content-between">
                            <span style="color:var(--text-muted);">Status</span>
                            <span class="status-badge status-{{ $order->status }}"
                                style="font-size:11px;">{{ ucfirst($order->status) }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span style="color:var(--text-muted);">Payment</span>
                            <span
                                style="font-weight:600;">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span style="color:var(--text-muted);">Shipping</span>
                            <span style="font-weight:600;">{{ $order->shipping_method }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span style="color:var(--text-muted);">Date</span>
                            <span>{{ $order->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- CTA buttons --}}
        <div class="d-flex gap-3 flex-wrap justify-content-center">
            @auth
                <a href="{{ route('account.orders') }}" class="btn btn-primary px-5">
                    <i class="fa fa-box me-2"></i>View My Orders
                </a>
            @endauth
            <a href="{{ route('order.track') }}" class="btn btn-outline-primary px-4">
                <i class="fa fa-search me-2"></i>Track This Order
            </a>
            <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary px-4">
                <i class="fa fa-shopping-bag me-2"></i>Continue Shopping
            </a>
        </div>

    </div>
@endsection
