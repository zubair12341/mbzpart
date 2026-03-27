@extends('layouts.app')
@section('title', 'Track Order')
@section('content')

    <div class="breadcrumb-wrap">
        <div class="container-xl">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Track Order</li>
            </ol>
        </div>
    </div>

    <section class="section-pad">
        <div class="container-xl" style="max-width:680px;">

            <div class="text-center mb-5">
                <h2 class="section-title center">Track Your Order</h2>
                <p class="text-muted mt-2">Enter your order number and email to check your order status.</p>
            </div>

            {{-- Search form --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div style="padding:24px;">
                    <form method="POST" action="{{ route('order.track.post') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="form-label">Order Number</label>
                                <input type="text" name="order_number" class="form-control" placeholder="MBP-2024XXXXX"
                                    value="{{ request()->isMethod('post') ? old('order_number') : '' }}"
                                    style="text-transform:uppercase;letter-spacing:.05em;" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="you@example.com"
                                    value="{{ request()->isMethod('post') ? old('email') : '' }}" required>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Results --}}
            @if ($searched)
                @if ($order)
                    <div class="card border-0 shadow-sm" style="border-radius:12px;overflow:hidden;">

                        {{-- Status header --}}
                        <div
                            style="background:var(--primary);padding:20px 24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
                            <div>
                                <div style="font-family:monospace;font-weight:700;color:#fff;font-size:1.1rem;">
                                    {{ $order->order_number }}</div>
                                <div style="font-size:12px;color:rgba(255,255,255,.6);">Placed
                                    {{ $order->created_at->format('M d, Y') }}</div>
                            </div>
                            <span class="status-badge status-{{ $order->status }}" style="font-size:13px;">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>

                        {{-- Tracking number --}}
                        @if ($order->tracking_number)
                            <div
                                style="background:var(--accent-light);padding:14px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px;">
                                <i class="fa fa-truck" style="color:var(--accent);"></i>
                                <span style="font-size:13px;font-weight:600;">
                                    Tracking Number: <span
                                        style="font-family:monospace;">{{ $order->tracking_number }}</span>
                                </span>
                            </div>
                        @endif

                        {{-- Timeline --}}
                        <div style="padding:24px;">
                            <h6
                                style="font-weight:700;font-size:13px;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);margin-bottom:20px;">
                                Order Timeline
                            </h6>

                            @php
                                $stages = ['pending', 'processing', 'shipped', 'delivered'];
                                $statuses = $order->statusHistories->pluck('status')->toArray();
                                $current = $order->status;
                                $ci = array_search($current, $stages) ?? 0;
                            @endphp

                            <div style="display:flex;justify-content:space-between;position:relative;margin-bottom:32px;">
                                {{-- Progress line --}}
                                <div
                                    style="position:absolute;top:16px;left:0;right:0;height:3px;background:var(--border);z-index:0;">
                                </div>
                                <div
                                    style="position:absolute;top:16px;left:0;height:3px;background:var(--accent);z-index:1;width:{{ ['pending' => '0%', 'processing' => '33%', 'shipped' => '66%', 'delivered' => '100%'][$current] ?? '0%' }};transition:width .5s;">
                                </div>

                                @foreach ($stages as $i => $stage)
                                    @php
                                        $done = $i <= $ci;
                                        $active = $i == $ci;
                                    @endphp
                                    <div style="text-align:center;flex:1;position:relative;z-index:2;">
                                        <div
                                            style="width:32px;height:32px;border-radius:50%;background:{{ $done ? 'var(--accent)' : 'var(--border)' }};display:flex;align-items:center;justify-content:center;margin:0 auto 8px;transition:.3s;">
                                            <i class="fa {{ $done ? 'fa-check' : 'fa-circle' }}"
                                                style="font-size:12px;color:{{ $done ? '#fff' : 'var(--text-muted)' }};"></i>
                                        </div>
                                        <div
                                            style="font-size:11px;font-weight:{{ $active ? '700' : '400' }};color:{{ $active ? 'var(--primary)' : 'var(--text-muted)' }};text-transform:capitalize;">
                                            {{ $stage }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Items --}}
                            <h6
                                style="font-weight:700;font-size:13px;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);margin-bottom:12px;">
                                Items Ordered</h6>
                            @foreach ($order->items as $item)
                                <div
                                    style="display:flex;gap:12px;align-items:center;padding:10px 0;border-bottom:1px solid var(--border);">
                                    <div
                                        style="width:44px;height:44px;flex-shrink:0;background:var(--bg-light);border-radius:6px;overflow:hidden;display:flex;align-items:center;justify-content:center;">
                                        <img src="{{ $item->part_image }}" alt=""
                                            style="max-width:100%;max-height:100%;object-fit:contain;padding:3px;"
                                            onerror="this.src='/images/part-placeholder.png'">
                                    </div>
                                    <div style="flex:1;min-width:0;">
                                        <div style="font-weight:600;font-size:13px;">{{ $item->part_name }}</div>
                                        <div style="font-size:11px;color:var(--text-muted);">Qty: {{ $item->quantity }}
                                        </div>
                                    </div>
                                    <div style="font-weight:700;font-size:13px;">${{ number_format($item->subtotal, 2) }}
                                    </div>
                                </div>
                            @endforeach

                            <div class="d-flex justify-content-between mt-3 pt-2" style="font-weight:700;">
                                <span>Total</span>
                                <span>${{ number_format($order->total, 2) }}</span>
                            </div>
                        </div>
                    </div>
                @else
                    <div style="text-align:center;padding:48px 24px;background:var(--bg-light);border-radius:12px;">
                        <i class="fa fa-search"
                            style="font-size:2.5rem;color:var(--border);margin-bottom:12px;display:block;"></i>
                        <h5 style="font-weight:600;">Order Not Found</h5>
                        <p style="font-size:14px;color:var(--text-muted);">
                            No order found with that number and email. Please double-check and try again.
                        </p>
                        <a href="{{ route('contact') }}" class="btn btn-outline-primary mt-2">Contact Support</a>
                    </div>
                @endif
            @endif

        </div>
    </section>
@endsection
