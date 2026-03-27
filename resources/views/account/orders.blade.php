@extends('layouts.app')
@section('title', 'My Orders')
@section('content')
    <div class="breadcrumb-wrap">
        <div class="container-xl">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('account.dashboard') }}">Account</a></li>
                <li class="breadcrumb-item active">My Orders</li>
            </ol>
        </div>
    </div>
    <div class="container-xl" style="padding-top:32px;padding-bottom:56px;">
        <div class="row g-4">
            <div class="col-lg-3">@include('partials.account-nav')</div>
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm" style="border-radius:12px;overflow:hidden;">
                    <div style="padding:16px 20px;border-bottom:1px solid var(--border);">
                        <h5 style="margin:0;font-weight:700;">My Orders</h5>
                    </div>
                    @if ($orders->isNotEmpty())
                        @foreach ($orders as $order)
                            <div style="padding:18px 20px;border-bottom:1px solid var(--border);">
                                <div class="d-flex align-items-start justify-content-between flex-wrap gap-2">
                                    <div>
                                        <div
                                            style="font-family:monospace;font-weight:700;font-size:14px;color:var(--primary);">
                                            {{ $order->order_number }}</div>
                                        <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">
                                            {{ $order->created_at->format('M d, Y') }} · {{ $order->items->count() }}
                                            {{ Str::plural('item', $order->items->count()) }}
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span
                                            class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                                        <span
                                            style="font-weight:700;color:var(--primary);">${{ number_format($order->total, 2) }}</span>
                                    </div>
                                </div>
                                {{-- Items preview --}}
                                <div class="d-flex gap-2 mt-2 flex-wrap">
                                    @foreach ($order->items->take(4) as $item)
                                        <div style="width:44px;height:44px;border-radius:6px;border:1px solid var(--border);background:var(--bg-light);overflow:hidden;display:flex;align-items:center;justify-content:center;"
                                            title="{{ $item->part_name }}">
                                            <img src="{{ $item->part_image }}" alt=""
                                                style="max-width:100%;max-height:100%;object-fit:contain;padding:3px;"
                                                onerror="this.src='/images/part-placeholder.png'">
                                        </div>
                                    @endforeach
                                    @if ($order->items->count() > 4)
                                        <div
                                            style="width:44px;height:44px;border-radius:6px;border:1px solid var(--border);background:var(--bg-light);display:flex;align-items:center;justify-content:center;font-size:11px;color:var(--text-muted);font-weight:600;">
                                            +{{ $order->items->count() - 4 }}</div>
                                    @endif
                                </div>
                                <div class="d-flex gap-2 mt-3">
                                    <a href="{{ route('account.order.detail', $order) }}"
                                        class="btn btn-sm btn-outline-primary" style="font-size:12px;">
                                        <i class="fa fa-eye me-1"></i>View Details
                                    </a>
                                    <form action="{{ route('account.order.reorder', $order) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-secondary"
                                            style="font-size:12px;">
                                            <i class="fa fa-redo me-1"></i>Reorder
                                        </button>
                                    </form>
                                    @if (in_array($order->status, ['delivered']))
                                        <a href="{{ route('account.return.form', $order) }}"
                                            class="btn btn-sm btn-outline-secondary" style="font-size:12px;">
                                            <i class="fa fa-undo me-1"></i>Return
                                        </a>
                                    @endif
                                    @if ($order->tracking_number)
                                        <span
                                            style="font-size:12px;color:var(--text-muted);display:flex;align-items:center;gap:4px;">
                                            <i class="fa fa-truck" style="color:var(--accent);"></i>
                                            Tracking: <strong>{{ $order->tracking_number }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                        <div style="padding:16px 20px;">{{ $orders->links() }}</div>
                    @else
                        <div style="text-align:center;padding:60px 24px;color:var(--text-muted);">
                            <i class="fa fa-box-open"
                                style="font-size:3rem;margin-bottom:12px;display:block;color:var(--border);"></i>
                            <h5>No orders yet</h5>
                            <a href="{{ route('catalog.index') }}" class="btn btn-primary mt-2">Start Shopping</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
