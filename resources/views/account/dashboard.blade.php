@extends('layouts.app')
@section('title', 'My Account')

@section('content')
    <div class="breadcrumb-wrap">
        <div class="container-xl">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">My Account</li>
            </ol>
        </div>
    </div>

    <div class="container-xl" style="padding-top:32px;padding-bottom:56px;">
        <div class="row g-4">

            {{-- Sidebar nav --}}
            <div class="col-lg-3">
                @include('partials.account-nav')
            </div>

            {{-- Main content --}}
            <div class="col-lg-9">

                {{-- Welcome --}}
                <div
                    style="background:linear-gradient(135deg,var(--primary) 0%,#1e3a5f 100%);border-radius:12px;padding:28px;margin-bottom:24px;color:#fff;">
                    <h4 style="font-weight:700;margin-bottom:4px;">Welcome back, {{ $user->first_name }}!</h4>
                    <p style="color:rgba(255,255,255,.7);margin:0;font-size:14px;">Manage your orders, wishlist, and account
                        settings below.</p>
                </div>

                {{-- Stats --}}
                <div class="row g-3 mb-4">
                    @foreach ([['fa-shopping-bag', 'Total Orders', $orderCount, route('account.orders')], ['fa-dollar-sign', 'Total Spent', '$' . number_format($totalSpent, 2), route('account.orders')], ['fa-heart', 'Wishlist Items', $wishlistCount, route('account.wishlist')]] as [$icon, $label, $val, $link])
                        <div class="col-md-4">
                            <a href="{{ $link }}" class="text-decoration-none">
                                <div style="background:#fff;border:1px solid var(--border);border-radius:12px;padding:20px;transition:box-shadow .2s;"
                                    onmouseover="this.style.boxShadow='0 4px 16px rgba(0,0,0,.1)'"
                                    onmouseout="this.style.boxShadow='none'">
                                    <div style="display:flex;align-items:center;gap:14px;">
                                        <div
                                            style="width:44px;height:44px;background:var(--accent-light);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                                            <i class="fa {{ $icon }}"
                                                style="color:var(--accent);font-size:1.1rem;"></i>
                                        </div>
                                        <div>
                                            <div style="font-size:1.4rem;font-weight:800;color:var(--primary);">
                                                {{ $val }}</div>
                                            <div style="font-size:12px;color:var(--text-muted);">{{ $label }}</div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                {{-- Recent orders --}}
                <div class="card border-0 shadow-sm" style="border-radius:12px;overflow:hidden;">
                    <div
                        style="padding:16px 20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
                        <h6 style="margin:0;font-weight:700;">Recent Orders</h6>
                        <a href="{{ route('account.orders') }}" style="font-size:13px;color:var(--accent);">View all</a>
                    </div>
                    @if ($recentOrders->isNotEmpty())
                        <div style="overflow-x:auto;">
                            <table style="width:100%;border-collapse:collapse;font-size:13px;">
                                <thead>
                                    <tr style="background:var(--bg-light);">
                                        <th
                                            style="padding:10px 16px;font-weight:600;color:var(--text-muted);text-align:left;">
                                            Order #</th>
                                        <th
                                            style="padding:10px 16px;font-weight:600;color:var(--text-muted);text-align:left;">
                                            Date</th>
                                        <th
                                            style="padding:10px 16px;font-weight:600;color:var(--text-muted);text-align:left;">
                                            Items</th>
                                        <th
                                            style="padding:10px 16px;font-weight:600;color:var(--text-muted);text-align:right;">
                                            Total</th>
                                        <th
                                            style="padding:10px 16px;font-weight:600;color:var(--text-muted);text-align:left;">
                                            Status</th>
                                        <th style="padding:10px 16px;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentOrders as $order)
                                        <tr style="border-bottom:1px solid var(--border);">
                                            <td style="padding:12px 16px;font-family:monospace;font-weight:600;">
                                                {{ $order->order_number }}</td>
                                            <td style="padding:12px 16px;color:var(--text-muted);">
                                                {{ $order->created_at->format('M d, Y') }}</td>
                                            <td style="padding:12px 16px;color:var(--text-muted);">
                                                {{ $order->items->count() }}</td>
                                            <td style="padding:12px 16px;font-weight:700;text-align:right;">
                                                ${{ number_format($order->total, 2) }}</td>
                                            <td style="padding:12px 16px;">
                                                <span
                                                    class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                                            </td>
                                            <td style="padding:12px 16px;">
                                                <a href="{{ route('account.order.detail', $order) }}"
                                                    style="font-size:12px;color:var(--accent);">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div style="text-align:center;padding:40px;color:var(--text-muted);">
                            <i class="fa fa-box-open"
                                style="font-size:2.5rem;margin-bottom:12px;display:block;color:var(--border);"></i>
                            <p>No orders yet. <a href="{{ route('catalog.index') }}">Start shopping</a></p>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
@endsection
