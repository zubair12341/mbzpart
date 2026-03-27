@extends('layouts.app')
@section('title', 'Order ' . $order->order_number)
@section('content')
    <div class="breadcrumb-wrap">
        <div class="container-xl">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('account.orders') }}">Orders</a></li>
                <li class="breadcrumb-item active">{{ $order->order_number }}</li>
            </ol>
        </div>
    </div>
    <div class="container-xl" style="padding-top:32px;padding-bottom:56px;">
        <div class="row g-4">
            <div class="col-lg-3">@include('partials.account-nav')</div>
            <div class="col-lg-9">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
                    <div>
                        <h4 style="font-weight:800;margin-bottom:4px;font-family:monospace;">{{ $order->order_number }}</h4>
                        <div style="font-size:13px;color:var(--text-muted);">Placed
                            {{ $order->created_at->format('M d, Y \a\t h:i A') }}</div>
                    </div>
                    <div class="d-flex gap-2 align-items-center">
                        <span class="status-badge status-{{ $order->status }}"
                            style="font-size:13px;">{{ ucfirst($order->status) }}</span>
                        @if ($order->tracking_number)
                            <span style="font-size:13px;background:var(--bg-light);padding:6px 12px;border-radius:6px;">
                                <i class="fa fa-truck me-1 text-accent"></i>{{ $order->tracking_number }}
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Status timeline --}}
                @if ($order->statusHistories->isNotEmpty())
                    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;overflow:hidden;">
                        <div style="padding:14px 20px;border-bottom:1px solid var(--border);">
                            <h6 style="margin:0;font-weight:700;font-size:13px;">Order Timeline</h6>
                        </div>
                        <div style="padding:16px 20px;">
                            @foreach ($order->statusHistories->reverse() as $history)
                                <div style="display:flex;gap:12px;margin-bottom:12px;">
                                    <div
                                        style="width:32px;height:32px;border-radius:50%;background:var(--accent-light);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                        <i class="fa fa-check" style="font-size:11px;color:var(--accent);"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight:600;font-size:13px;text-transform:capitalize;">
                                            {{ ucfirst($history->status) }}</div>
                                        <div style="font-size:12px;color:var(--text-muted);">{{ $history->comment }}</div>
                                        <div style="font-size:11px;color:var(--text-muted);">
                                            {{ $history->created_at->format('M d, Y h:i A') }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Items --}}
                <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;overflow:hidden;">
                    <div style="padding:14px 20px;border-bottom:1px solid var(--border);">
                        <h6 style="margin:0;font-weight:700;font-size:13px;">Order Items</h6>
                    </div>
                    @foreach ($order->items as $item)
                        <div
                            style="display:flex;gap:14px;align-items:center;padding:14px 20px;border-bottom:1px solid var(--border);">
                            <div
                                style="width:56px;height:56px;flex-shrink:0;background:var(--bg-light);border-radius:8px;overflow:hidden;display:flex;align-items:center;justify-content:center;">
                                <img src="{{ $item->part_image }}" alt=""
                                    style="max-width:100%;max-height:100%;object-fit:contain;padding:4px;"
                                    onerror="this.src='/images/part-placeholder.png'">
                            </div>
                            <div style="flex:1;min-width:0;">
                                <div style="font-weight:600;font-size:14px;">{{ $item->part_name }}</div>
                                <div style="font-size:12px;color:var(--text-muted);font-family:monospace;">
                                    {{ $item->part_number }}</div>
                                <div style="font-size:12px;color:var(--text-muted);">Qty: {{ $item->quantity }} ×
                                    ${{ number_format($item->unit_price, 2) }}</div>
                            </div>
                            <div style="font-weight:700;">${{ number_format($item->subtotal, 2) }}</div>
                        </div>
                    @endforeach
                    <div style="padding:16px 20px;">
                        @foreach ([['Subtotal', '$' . number_format($order->subtotal, 2)], ['Shipping', $order->shipping_amount == 0 ? 'FREE' : '$' . number_format($order->shipping_amount, 2)], ['Total', '$' . number_format($order->total, 2)]] as [$l, $v])
                            <div class="d-flex justify-content-between mb-1"
                                style="font-size:13px;{{ $l === 'Total' ? 'font-weight:700;font-size:1rem;' : '' }}">
                                <span>{{ $l }}</span><span>{{ $v }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Addresses --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100" style="border-radius:12px;padding:16px 20px;">
                            <h6 style="font-weight:700;font-size:13px;margin-bottom:10px;"><i
                                    class="fa fa-map-marker-alt me-2 text-accent"></i>Shipped To</h6>
                            <div style="font-size:13px;color:var(--text-muted);line-height:1.7;">
                                <strong style="color:var(--text-dark);">{{ $order->ship_full_name }}</strong><br>
                                {{ $order->ship_address_line1 }}<br>
                                {{ $order->ship_city }}, {{ $order->ship_state }} {{ $order->ship_zip }}<br>
                                {{ $order->ship_country }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100" style="border-radius:12px;padding:16px 20px;">
                            <h6 style="font-weight:700;font-size:13px;margin-bottom:10px;"><i
                                    class="fa fa-credit-card me-2 text-accent"></i>Payment</h6>
                            <div style="font-size:13px;color:var(--text-muted);line-height:1.7;">
                                Method: <strong
                                    style="color:var(--text-dark);">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</strong><br>
                                Status: <span class="status-badge status-{{ $order->payment_status }}"
                                    style="font-size:11px;">{{ ucfirst($order->payment_status) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('account.orders') }}" class="btn btn-outline-secondary btn-sm"><i
                            class="fa fa-arrow-left me-1"></i>Back to Orders</a>
                    <form action="{{ route('account.order.reorder', $order) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm"><i
                                class="fa fa-redo me-1"></i>Reorder</button>
                    </form>
                    @if ($order->status === 'delivered')
                        <a href="{{ route('account.return.form', $order) }}" class="btn btn-outline-danger btn-sm"><i
                                class="fa fa-undo me-1"></i>Request Return</a>
                    @endif
                </div>

            </div>
        </div>
    </div>
@endsection
