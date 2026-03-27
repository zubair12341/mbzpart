@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="row g-4 mb-4">

        {{-- Stat Cards --}}
        @foreach ([['icon' => 'fa-shopping-bag', 'class' => 'orders', 'label' => 'Total Orders', 'value' => number_format($stats['total_orders'])], ['icon' => 'fa-dollar-sign', 'class' => 'revenue', 'label' => 'Total Revenue', 'value' => '$' . number_format($stats['total_revenue'], 2)], ['icon' => 'fa-cogs', 'class' => 'parts', 'label' => 'Total Parts', 'value' => number_format($stats['total_parts'])], ['icon' => 'fa-users', 'class' => 'customers', 'label' => 'Total Customers', 'value' => number_format($stats['total_customers'])]] as $card)
            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon {{ $card['class'] }}">
                        <i class="fa {{ $card['icon'] }}"></i>
                    </div>
                    <div class="stat-body">
                        <div class="stat-value">{{ $card['value'] }}</div>
                        <div class="stat-label">{{ $card['label'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">

        {{-- Recent Orders --}}
        <div class="col-lg-8">
            <div class="adm-card">
                <div class="adm-card-header">
                    <div class="card-title">Recent Orders</div>
                    <a href="{{ route('admin.orders.index') }}" class="btn-adm-ghost"
                        style="font-size:12px;padding:5px 12px;">
                        View All
                    </a>
                </div>
                <div style="overflow-x:auto;">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td><span
                                            style="font-family:monospace;font-size:12px;font-weight:600;">{{ $order->order_number }}</span>
                                    </td>
                                    <td>{{ $order->customer_name }}</td>
                                    <td style="font-weight:600;">${{ number_format($order->total, 2) }}</td>
                                    <td><span
                                            class="status-badge {{ $order->status_badge_class }}">{{ ucfirst($order->status) }}</span>
                                    </td>
                                    <td style="font-size:12px;color:var(--adm-text-muted);">
                                        {{ $order->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order) }}" class="btn-sm-icon view">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align:center;color:var(--adm-text-muted);padding:24px;">
                                        No orders yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Low Stock --}}
        <div class="col-lg-4">
            <div class="adm-card">
                <div class="adm-card-header">
                    <div class="card-title">
                        <i class="fa fa-exclamation-triangle text-warning me-2"></i>
                        Low Stock Parts
                    </div>
                    <a href="{{ route('admin.parts.index', ['filter' => 'low_stock']) }}" class="btn-adm-ghost"
                        style="font-size:12px;padding:5px 12px;">View All</a>
                </div>
                <div class="adm-card-body" style="padding:0;">
                    @forelse($lowStockParts as $part)
                        <div
                            style="display:flex;align-items:center;justify-content:space-between;padding:10px 16px;border-bottom:1px solid var(--adm-border);">
                            <div>
                                <div style="font-size:13px;font-weight:500;">{{ Str::limit($part->name, 32) }}</div>
                                <div style="font-size:11px;color:var(--adm-text-muted);font-family:monospace;">
                                    {{ $part->part_number }}</div>
                            </div>
                            <span class="low-stock-pill">{{ $part->stock_quantity }} left</span>
                        </div>
                    @empty
                        <div style="padding:20px;text-align:center;font-size:13px;color:var(--adm-text-muted);">All parts
                            are well stocked.</div>
                    @endforelse
                </div>
            </div>

            {{-- Quick Stats --}}
            <div class="adm-card mt-4">
                <div class="adm-card-header">
                    <div class="card-title">Quick Stats</div>
                </div>
                <div class="adm-card-body">
                    @foreach ([['label' => 'Pending Orders', 'value' => $stats['pending_orders'], 'color' => 'var(--adm-warning)'], ['label' => 'Low Stock Parts', 'value' => $stats['low_stock_parts'], 'color' => 'var(--adm-danger)'], ['label' => 'Unread Messages', 'value' => $stats['new_messages'], 'color' => 'var(--adm-info)']] as $stat)
                        <div
                            style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid var(--adm-border);">
                            <span style="font-size:13px;color:var(--adm-text-muted);">{{ $stat['label'] }}</span>
                            <span
                                style="font-size:15px;font-weight:700;color:{{ $stat['color'] }};">{{ $stat['value'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
