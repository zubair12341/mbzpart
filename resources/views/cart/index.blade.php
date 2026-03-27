@extends('layouts.app')
@section('title', 'Shopping Cart')

@section('content')

    <div class="breadcrumb-wrap">
        <div class="container-xl">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Shopping Cart</li>
            </ol>
        </div>
    </div>

    <div class="container-xl" style="padding-top:32px;padding-bottom:56px;">

        @if ($items->isEmpty())
            {{-- Empty cart --}}
            <div style="text-align:center;padding:80px 24px;">
                <div style="font-size:5rem;color:var(--border);margin-bottom:20px;"><i class="fa fa-shopping-cart"></i></div>
                <h3 style="font-weight:700;margin-bottom:10px;">Your cart is empty</h3>
                <p class="text-muted mb-4">Add some genuine OEM parts to get started.</p>
                <a href="{{ route('catalog.index') }}" class="btn btn-primary btn-lg px-5">
                    <i class="fa fa-search me-2"></i>Shop Parts
                </a>
            </div>
        @else
            <div class="row g-4">

                {{-- ── Cart items ── --}}
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm" style="border-radius:12px;overflow:hidden;">

                        {{-- Header --}}
                        <div
                            style="padding:16px 20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
                            <h5 style="margin:0;font-weight:700;font-size:1rem;">
                                Cart ({{ $items->count() }} {{ Str::plural('item', $items->count()) }})
                            </h5>
                            <form action="{{ route('cart.clear') }}" method="POST">
                                @csrf
                                <button type="submit"
                                    style="background:none;border:none;font-size:12px;color:var(--text-muted);cursor:pointer;">
                                    <i class="fa fa-trash me-1"></i>Clear cart
                                </button>
                            </form>
                        </div>

                        {{-- Items --}}
                        @foreach ($items as $item)
                            <div class="cart-row" data-item-id="{{ $item['key'] }}"
                                style="padding:18px 20px;border-bottom:1px solid var(--border);display:flex;gap:16px;align-items:flex-start;">

                                {{-- Image --}}
                                <a href="{{ route('product.show', $item['part']->slug) }}"
                                    style="width:80px;height:80px;flex-shrink:0;background:var(--bg-light);border-radius:8px;overflow:hidden;display:flex;align-items:center;justify-content:center;">
                                    <img src="{{ $item['part']->primary_image_url }}" alt=""
                                        style="max-width:100%;max-height:100%;object-fit:contain;padding:6px;">
                                </a>

                                {{-- Details --}}
                                <div style="flex:1;min-width:0;">
                                    <a href="{{ route('product.show', $item['part']->slug) }}"
                                        style="font-weight:600;font-size:14px;color:var(--text-dark);text-decoration:none;display:block;margin-bottom:4px;line-height:1.4;">
                                        {{ $item['part']->name }}
                                    </a>
                                    <div
                                        style="font-size:12px;color:var(--text-muted);font-family:monospace;margin-bottom:4px;">
                                        {{ $item['part']->part_number }}
                                        @if ($item['part']->oem_number)
                                            · OEM: {{ $item['part']->oem_number }}
                                        @endif
                                    </div>
                                    <div style="font-size:12px;color:var(--text-muted);margin-bottom:10px;">
                                        @if ($item['part']->stock_status === 'in_stock')
                                            <span style="color:#16a34a;"><i class="fa fa-circle"
                                                    style="font-size:7px;vertical-align:middle;"></i> In Stock</span>
                                        @elseif($item['part']->stock_status === 'low_stock')
                                            <span style="color:#d97706;"><i class="fa fa-circle"
                                                    style="font-size:7px;vertical-align:middle;"></i> Low Stock</span>
                                        @else
                                            <span style="color:#dc2626;"><i class="fa fa-circle"
                                                    style="font-size:7px;vertical-align:middle;"></i> Out of Stock</span>
                                        @endif
                                    </div>

                                    {{-- Qty + remove --}}
                                    <div class="d-flex align-items-center gap-3 flex-wrap">
                                        <div
                                            style="display:flex;align-items:center;border:1.5px solid var(--border);border-radius:8px;overflow:hidden;">
                                            <button class="qty-down-cart"
                                                style="width:34px;height:34px;border:none;background:var(--bg-light);cursor:pointer;font-size:14px;"
                                                data-key="{{ $item['key'] }}">−</button>
                                            <input type="number" class="cart-qty-input" value="{{ $item['quantity'] }}"
                                                min="1" max="{{ $item['part']->stock_quantity }}"
                                                style="width:48px;height:34px;border:none;text-align:center;font-size:14px;font-weight:600;outline:none;background:#fff;">
                                            <button class="qty-up-cart"
                                                style="width:34px;height:34px;border:none;background:var(--bg-light);cursor:pointer;font-size:14px;"
                                                data-key="{{ $item['key'] }}"
                                                data-max="{{ $item['part']->stock_quantity }}">+</button>
                                        </div>
                                        <button class="btn-cart-remove"
                                            style="background:none;border:none;font-size:12px;color:#dc2626;cursor:pointer;display:flex;align-items:center;gap:4px;">
                                            <i class="fa fa-times"></i>Remove
                                        </button>
                                    </div>
                                </div>

                                {{-- Price --}}
                                <div style="text-align:right;flex-shrink:0;">
                                    <div class="cart-item-subtotal"
                                        style="font-size:1.05rem;font-weight:700;color:var(--primary);">
                                        ${{ number_format($item['subtotal'], 2) }}
                                    </div>
                                    <div style="font-size:12px;color:var(--text-muted);">
                                        ${{ number_format($item['unit_price'], 2) }} each
                                    </div>
                                    @if ($item['part']->is_on_sale)
                                        <div style="font-size:11px;color:#dc2626;font-weight:600;">
                                            -{{ $item['part']->discount_percent }}% OFF
                                        </div>
                                    @endif
                                </div>

                            </div>
                        @endforeach

                        {{-- Footer: continue shopping --}}
                        <div style="padding:14px 20px;">
                            <a href="{{ route('catalog.index') }}" style="font-size:13px;color:var(--accent);">
                                <i class="fa fa-arrow-left me-1"></i>Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>

                {{-- ── Order summary ── --}}
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm"
                        style="border-radius:12px;overflow:hidden;position:sticky;top:80px;">
                        <div style="padding:18px 20px;border-bottom:1px solid var(--border);">
                            <h5 style="margin:0;font-weight:700;font-size:1rem;">Order Summary</h5>
                        </div>
                        <div style="padding:20px;">

                            {{-- Subtotal row --}}
                            <div class="d-flex justify-content-between mb-2" style="font-size:14px;">
                                <span style="color:var(--text-muted);">Subtotal</span>
                                <span style="font-weight:600;">${{ number_format($summary['subtotal'], 2) }}</span>
                            </div>

                            {{-- Coupon row --}}
                            @if ($coupon)
                                <div class="d-flex justify-content-between mb-2 align-items-center" style="font-size:14px;">
                                    <span style="color:#16a34a;display:flex;align-items:center;gap:6px;">
                                        <i class="fa fa-ticket-alt"></i>{{ $coupon->code }}
                                        <form action="{{ route('cart.coupon.remove') }}" method="POST"
                                            style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                style="background:none;border:none;color:#dc2626;font-size:11px;cursor:pointer;padding:0;">(remove)</button>
                                        </form>
                                    </span>
                                    <span
                                        style="color:#16a34a;font-weight:600;">-${{ number_format($summary['discount'], 2) }}</span>
                                </div>
                            @endif

                            {{-- Shipping row --}}
                            <div class="d-flex justify-content-between mb-3" style="font-size:14px;">
                                <span style="color:var(--text-muted);">Shipping</span>
                                <span style="font-weight:600;">
                                    @if ($summary['shipping'] == 0)
                                        <span style="color:#16a34a;">FREE</span>
                                    @else
                                        ${{ number_format($summary['shipping'], 2) }}
                                    @endif
                                </span>
                            </div>

                            <hr style="margin:12px 0;">

                            {{-- Total --}}
                            <div class="d-flex justify-content-between mb-4">
                                <span style="font-size:1rem;font-weight:700;">Total</span>
                                <span class="cart-total-price"
                                    style="font-size:1.3rem;font-weight:800;color:var(--primary);">
                                    ${{ number_format($summary['total'], 2) }}
                                </span>
                            </div>

                            {{-- Shipping selector --}}
                            @if ($shippingRates->isNotEmpty())
                                <div class="mb-3">
                                    <label
                                        style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:.05em;display:block;margin-bottom:8px;">
                                        Shipping Method
                                    </label>
                                    @foreach ($shippingRates as $rate)
                                        <label
                                            style="display:flex;align-items:center;justify-content:space-between;padding:9px 12px;border:1.5px solid {{ $selectedRate && $selectedRate->id === $rate->id ? 'var(--accent)' : 'var(--border)' }};border-radius:8px;margin-bottom:6px;cursor:pointer;font-size:13px;transition:.15s;">
                                            <div style="display:flex;align-items:center;gap:8px;">
                                                <input type="radio" name="shipping_rate" value="{{ $rate->id }}"
                                                    class="js-shipping-rate"
                                                    {{ $selectedRate && $selectedRate->id === $rate->id ? 'checked' : '' }}
                                                    style="accent-color:var(--accent);">
                                                <div>
                                                    <div style="font-weight:600;">{{ $rate->name }}</div>
                                                    @if ($rate->estimated_days)
                                                        <div style="font-size:11px;color:var(--text-muted);">
                                                            {{ $rate->estimated_days }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                            <span style="font-weight:700;color:var(--primary);">
                                                {{ $rate->type === 'free' ? 'FREE' : '$' . number_format($rate->rate, 2) }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Coupon input --}}
                            @if (!$coupon)
                                <div class="mb-4">
                                    <label
                                        style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:.05em;display:block;margin-bottom:8px;">
                                        Promo Code
                                    </label>
                                    <div class="d-flex gap-2">
                                        <input type="text" id="coupon-input" placeholder="Enter code"
                                            class="form-control form-control-sm"
                                            style="text-transform:uppercase;letter-spacing:.05em;">
                                        <button id="btn-apply-coupon" class="btn btn-outline-secondary btn-sm"
                                            style="white-space:nowrap;">Apply</button>
                                    </div>
                                    <div id="coupon-msg" style="font-size:12px;margin-top:6px;"></div>
                                </div>
                            @endif

                            {{-- Checkout CTA --}}
                            @auth
                                <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 py-3"
                                    style="font-size:15px;font-weight:700;letter-spacing:.01em;">
                                    <i class="fa fa-lock me-2"></i>Proceed to Checkout
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary w-100 py-3 mb-2"
                                    style="font-size:15px;font-weight:700;">
                                    <i class="fa fa-sign-in-alt me-2"></i>Login to Checkout
                                </a>
                                <a href="{{ route('checkout.index') }}" class="btn btn-outline-secondary w-100"
                                    style="font-size:13px;">
                                    Continue as Guest
                                </a>
                            @endauth

                            {{-- Secure badge --}}
                            <div
                                style="text-align:center;margin-top:14px;font-size:12px;color:var(--text-muted);display:flex;align-items:center;justify-content:center;gap:6px;">
                                <i class="fa fa-lock" style="color:var(--accent);"></i>Secure 256-bit SSL checkout
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        @endif

    </div>
@endsection

@push('scripts')
    <script>
        // Cart qty up/down buttons
        $(document).on('click', '.qty-up-cart', function() {
            const inp = $(this).siblings('input');
            const max = parseInt($(this).data('max')) || 99;
            const val = parseInt(inp.val()) || 1;
            if (val < max) {
                inp.val(val + 1).trigger('change');
            }
        });

        $(document).on('click', '.qty-down-cart', function() {
            const inp = $(this).siblings('input');
            const val = parseInt(inp.val()) || 1;
            if (val > 1) {
                inp.val(val - 1).trigger('change');
            }
        });

        // Shipping rate selection
        $(document).on('change', '.js-shipping-rate', function() {
            const rateId = $(this).val();
            $.post('{{ route('cart.shipping') }}', {
                rate_id: rateId
            }, function(res) {
                if (res.success) {
                    $('[data-bs-target="#shippingCollapse"] span').text('$' + res.shipping);
                    $('.cart-total-price').text('$' + res.total);
                }
            });
            // Update border style
            $('label:has(.js-shipping-rate)').css('border-color', 'var(--border)');
            $(this).closest('label').css('border-color', 'var(--accent)');
        });

        // Coupon apply
        $('#btn-apply-coupon').on('click', function() {
            const code = $('#coupon-input').val().trim();
            if (!code) return;
            $(this).prop('disabled', true).text('Applying...');
            $.post('{{ route('cart.coupon') }}', {
                code
            }, function(res) {
                $('#btn-apply-coupon').prop('disabled', false).text('Apply');
                if (res.success) {
                    showToast('Coupon applied: ' + res.discount, 'success');
                    setTimeout(() => location.reload(), 600);
                } else {
                    $('#coupon-msg').html('<span style="color:#dc2626;">' + res.message + '</span>');
                    showToast(res.message, 'danger');
                }
            });
        });
    </script>
@endpush
