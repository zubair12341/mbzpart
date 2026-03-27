@extends('layouts.app')
@section('title', 'Checkout')

@section('content')

    <div class="breadcrumb-wrap">
        <div class="container-xl">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('cart.index') }}">Cart</a></li>
                <li class="breadcrumb-item active">Checkout</li>
            </ol>
        </div>
    </div>

    <div class="container-xl" style="padding-top:32px;padding-bottom:56px;">

        {{-- Step indicators --}}
        <div class="d-flex justify-content-center mb-5">
            <div class="d-flex align-items-center gap-3">
                @foreach (['Cart', 'Checkout', 'Confirmation'] as $i => $step)
                    <div class="d-flex align-items-center gap-2">
                        <div
                            style="width:28px;height:28px;border-radius:50%;background:{{ $i == 1 ? 'var(--primary)' : ($i < 1 ? 'var(--accent)' : 'var(--border)') }};color:{{ $i <= 1 ? '#fff' : 'var(--text-muted)' }};display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0;">
                            {{ $i < 1 ? '<i class="fa fa-check" style="font-size:10px;"></i>' : $i + 1 }}
                        </div>
                        <span
                            style="font-size:13px;font-weight:{{ $i == 1 ? '700' : '400' }};color:{{ $i == 1 ? 'var(--primary)' : 'var(--text-muted)' }};">{{ $step }}</span>
                    </div>
                    @if (!$loop->last)
                        <div
                            style="width:40px;height:2px;background:{{ $i < 1 ? 'var(--accent)' : 'var(--border)' }};flex-shrink:0;">
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        <form method="POST" action="{{ route('checkout.place') }}" id="checkout-form">
            @csrf
            <div class="row g-4">

                {{-- ── Left: Shipping + Payment ── --}}
                <div class="col-lg-7">

                    {{-- Shipping Address --}}
                    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                        <div style="padding:18px 20px;border-bottom:1px solid var(--border);">
                            <h5 style="margin:0;font-weight:700;font-size:1rem;">
                                <i class="fa fa-map-marker-alt me-2 text-accent"></i>Shipping Address
                            </h5>
                        </div>
                        <div style="padding:20px;">

                            @if (isset($savedAddress))
                                <div
                                    style="background:var(--bg-light);border-radius:8px;padding:14px;margin-bottom:16px;font-size:13px;">
                                    <div style="font-weight:600;margin-bottom:4px;">{{ $savedAddress->full_name }}</div>
                                    <div style="color:var(--text-muted);">{{ $savedAddress->address_line1 }}</div>
                                    <div style="color:var(--text-muted);">{{ $savedAddress->city }},
                                        {{ $savedAddress->state }} {{ $savedAddress->zip_code }}</div>
                                    <button type="button" id="use-saved-addr" class="btn btn-sm btn-outline-primary mt-2"
                                        style="font-size:12px;">
                                        <i class="fa fa-check me-1"></i>Use this address
                                    </button>
                                </div>
                            @endif

                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="form-label">First Name <span class="text-danger">*</span></label>
                                    <input type="text" name="ship_first_name"
                                        value="{{ old('ship_first_name', $savedAddress->first_name ?? auth()->user()?->first_name) }}"
                                        class="form-control @error('ship_first_name') is-invalid @enderror" required>
                                    @error('ship_first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" name="ship_last_name"
                                        value="{{ old('ship_last_name', $savedAddress->last_name ?? auth()->user()?->last_name) }}"
                                        class="form-control @error('ship_last_name') is-invalid @enderror" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" name="ship_phone"
                                        value="{{ old('ship_phone', $savedAddress->phone ?? auth()->user()?->phone) }}"
                                        class="form-control" placeholder="555-0100">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Address Line 1 <span class="text-danger">*</span></label>
                                    <input type="text" name="ship_address_line1"
                                        value="{{ old('ship_address_line1', $savedAddress->address_line1 ?? '') }}"
                                        class="form-control @error('ship_address_line1') is-invalid @enderror"
                                        placeholder="Street address, P.O. box" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Address Line 2</label>
                                    <input type="text" name="ship_address_line2"
                                        value="{{ old('ship_address_line2', $savedAddress->address_line2 ?? '') }}"
                                        class="form-control" placeholder="Apartment, suite, unit, etc.">
                                </div>
                                <div class="col-5">
                                    <label class="form-label">City <span class="text-danger">*</span></label>
                                    <input type="text" name="ship_city"
                                        value="{{ old('ship_city', $savedAddress->city ?? '') }}"
                                        class="form-control @error('ship_city') is-invalid @enderror" required>
                                </div>
                                <div class="col-3">
                                    <label class="form-label">State</label>
                                    <input type="text" name="ship_state"
                                        value="{{ old('ship_state', $savedAddress->state ?? '') }}" class="form-control"
                                        maxlength="10">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">ZIP Code <span class="text-danger">*</span></label>
                                    <input type="text" name="ship_zip"
                                        value="{{ old('ship_zip', $savedAddress->zip_code ?? '') }}"
                                        class="form-control @error('ship_zip') is-invalid @enderror" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Country <span class="text-danger">*</span></label>
                                    <select name="ship_country" class="form-select">
                                        @foreach (['United States', 'Canada', 'United Kingdom', 'Australia', 'Germany', 'France', 'UAE', 'Other'] as $c)
                                            <option value="{{ $c }}"
                                                {{ old('ship_country', $savedAddress->country ?? 'United States') === $c ? 'selected' : '' }}>
                                                {{ $c }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                @auth
                                    <div class="col-12">
                                        <label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;">
                                            <input type="checkbox" name="save_address" value="1"
                                                class="form-check-input" style="margin:0;">
                                            Save this address to my account
                                        </label>
                                    </div>
                                @endauth

                                @guest
                                    <div class="col-12">
                                        <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                        <input type="email" name="guest_email" class="form-control" required
                                            placeholder="For order confirmation">
                                    </div>
                                @endguest
                            </div>
                        </div>
                    </div>

                    {{-- Shipping Method --}}
                    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                        <div style="padding:18px 20px;border-bottom:1px solid var(--border);">
                            <h5 style="margin:0;font-weight:700;font-size:1rem;">
                                <i class="fa fa-truck me-2 text-accent"></i>Shipping Method
                            </h5>
                        </div>
                        <div style="padding:20px;">
                            @foreach ($shippingRates as $rate)
                                <label
                                    style="display:flex;align-items:center;justify-content:space-between;padding:12px 14px;border:1.5px solid {{ $selectedRate && $selectedRate->id == $rate->id ? 'var(--accent)' : 'var(--border)' }};border-radius:8px;margin-bottom:8px;cursor:pointer;transition:.15s;">
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <input type="radio" name="shipping_rate_id" value="{{ $rate->id }}"
                                            {{ $selectedRate && $selectedRate->id == $rate->id ? 'checked' : '' }}
                                            style="accent-color:var(--accent);" required>
                                        <div>
                                            <div style="font-weight:600;font-size:14px;">{{ $rate->name }}</div>
                                            @if ($rate->estimated_days)
                                                <div style="font-size:12px;color:var(--text-muted);">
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
                    </div>

                    {{-- Payment Method --}}
                    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                        <div style="padding:18px 20px;border-bottom:1px solid var(--border);">
                            <h5 style="margin:0;font-weight:700;font-size:1rem;">
                                <i class="fa fa-credit-card me-2 text-accent"></i>Payment Method
                            </h5>
                        </div>
                        <div style="padding:20px;">
                            @foreach ([['credit_card', 'Credit / Debit Card', 'fa-credit-card'], ['paypal', 'PayPal', 'fa-paypal'], ['bank_transfer', 'Bank Transfer', 'fa-university'], ['cod', 'Cash on Delivery', 'fa-money-bill']] as [$val, $label, $icon])
                                <label
                                    style="display:flex;align-items:center;gap:10px;padding:12px 14px;border:1.5px solid var(--border);border-radius:8px;margin-bottom:8px;cursor:pointer;transition:.15s;">
                                    <input type="radio" name="payment_method" value="{{ $val }}"
                                        {{ $val === 'credit_card' ? 'checked' : '' }} class="js-payment-radio"
                                        style="accent-color:var(--accent);">
                                    <i class="fa {{ $icon }}"
                                        style="color:var(--accent);width:18px;text-align:center;"></i>
                                    <span style="font-weight:600;font-size:14px;">{{ $label }}</span>
                                </label>
                            @endforeach

                            {{-- Credit card info (demo) --}}
                            <div id="card-fields"
                                style="margin-top:16px;padding:16px;background:var(--bg-light);border-radius:8px;">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label" style="font-size:12px;">Card Number</label>
                                        <input type="text" class="form-control" placeholder="1234 5678 9012 3456"
                                            maxlength="19">
                                    </div>
                                    <div class="col-7">
                                        <label class="form-label" style="font-size:12px;">Cardholder Name</label>
                                        <input type="text" class="form-control" placeholder="John Smith">
                                    </div>
                                    <div class="col-3">
                                        <label class="form-label" style="font-size:12px;">Expiry</label>
                                        <input type="text" class="form-control" placeholder="MM/YY" maxlength="5">
                                    </div>
                                    <div class="col-2">
                                        <label class="form-label" style="font-size:12px;">CVV</label>
                                        <input type="text" class="form-control" placeholder="123" maxlength="4">
                                    </div>
                                </div>
                                <p style="font-size:11px;color:var(--text-muted);margin-top:10px;margin-bottom:0;">
                                    <i class="fa fa-lock me-1"></i>Your card details are encrypted and secure. (Demo mode —
                                    no real charges.)
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Order notes --}}
                    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                        <div style="padding:18px 20px;border-bottom:1px solid var(--border);">
                            <h5 style="margin:0;font-weight:700;font-size:1rem;">
                                <i class="fa fa-comment me-2 text-accent"></i>Order Notes <span
                                    style="font-weight:400;color:var(--text-muted);font-size:13px;">(optional)</span>
                            </h5>
                        </div>
                        <div style="padding:20px;">
                            <textarea name="customer_notes" rows="3" class="form-control" style="font-size:13px;"
                                placeholder="Special instructions, delivery notes, etc...">{{ old('customer_notes') }}</textarea>
                        </div>
                    </div>

                </div>

                {{-- ── Right: Order Review ── --}}
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm"
                        style="border-radius:12px;overflow:hidden;position:sticky;top:80px;">
                        <div style="padding:18px 20px;border-bottom:1px solid var(--border);background:var(--primary);">
                            <h5 style="margin:0;font-weight:700;font-size:1rem;color:#fff;">
                                <i class="fa fa-shopping-bag me-2"></i>Order Review
                            </h5>
                        </div>
                        <div style="padding:20px;max-height:320px;overflow-y:auto;">
                            @foreach ($items as $item)
                                <div
                                    style="display:flex;gap:12px;align-items:center;padding:10px 0;border-bottom:1px solid var(--border);">
                                    <div
                                        style="width:48px;height:48px;flex-shrink:0;background:var(--bg-light);border-radius:6px;overflow:hidden;display:flex;align-items:center;justify-content:center;">
                                        <img src="{{ $item['part']->primary_image_url }}" alt=""
                                            style="max-width:100%;max-height:100%;object-fit:contain;padding:4px;">
                                    </div>
                                    <div style="flex:1;min-width:0;">
                                        <div
                                            style="font-size:12px;font-weight:600;color:var(--text-dark);line-height:1.3;">
                                            {{ Str::limit($item['part']->name, 40) }}</div>
                                        <div style="font-size:11px;color:var(--text-muted);">Qty: {{ $item['quantity'] }}
                                        </div>
                                    </div>
                                    <div style="font-size:13px;font-weight:700;white-space:nowrap;">
                                        ${{ number_format($item['subtotal'], 2) }}</div>
                                </div>
                            @endforeach
                        </div>

                        <div style="padding:16px 20px;border-top:1px solid var(--border);">
                            <div class="d-flex justify-content-between mb-1" style="font-size:13px;">
                                <span style="color:var(--text-muted);">Subtotal</span>
                                <span>${{ number_format($summary['subtotal'], 2) }}</span>
                            </div>
                            @if ($summary['discount'] > 0)
                                <div class="d-flex justify-content-between mb-1" style="font-size:13px;color:#16a34a;">
                                    <span>Discount ({{ $coupon?->code }})</span>
                                    <span>-${{ number_format($summary['discount'], 2) }}</span>
                                </div>
                            @endif
                            <div class="d-flex justify-content-between mb-2" style="font-size:13px;">
                                <span style="color:var(--text-muted);">Shipping</span>
                                <span id="checkout-shipping">
                                    {{ $summary['shipping'] == 0 ? 'FREE' : '$' . number_format($summary['shipping'], 2) }}
                                </span>
                            </div>
                            <hr style="margin:10px 0;">
                            <div class="d-flex justify-content-between mb-4">
                                <span style="font-weight:700;font-size:1rem;">Total</span>
                                <span id="checkout-total" style="font-weight:800;font-size:1.25rem;color:var(--primary);">
                                    ${{ number_format($summary['total'], 2) }}
                                </span>
                            </div>

                            <button type="submit" class="btn btn-accent w-100 py-3"
                                style="font-size:15px;font-weight:700;letter-spacing:.01em;">
                                <i class="fa fa-lock me-2"></i>Place Order — ${{ number_format($summary['total'], 2) }}
                            </button>
                            <p
                                style="font-size:11px;color:var(--text-muted);text-align:center;margin-top:10px;margin-bottom:0;">
                                By placing your order you agree to our
                                <a href="{{ route('pages.show', 'terms-conditions') }}">Terms & Conditions</a>
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>

@endsection

@push('scripts')
    <script>
        // Show/hide card fields
        $('input[name="payment_method"]').on('change', function() {
            $('#card-fields').toggle($(this).val() === 'credit_card');
            $('label:has(.js-payment-radio)').css('border-color', 'var(--border)');
            $(this).closest('label').css('border-color', 'var(--accent)');
        });

        // Highlight selected shipping label
        $('input[name="shipping_rate_id"]').on('change', function() {
            $('label:has(input[name="shipping_rate_id"])').css('border-color', 'var(--border)');
            $(this).closest('label').css('border-color', 'var(--accent)');
        });

        // Use saved address
        $('#use-saved-addr').on('click', function() {
            @if (isset($savedAddress))
                $('[name="ship_first_name"]').val('{{ $savedAddress->first_name }}');
                $('[name="ship_last_name"]').val('{{ $savedAddress->last_name }}');
                $('[name="ship_phone"]').val('{{ $savedAddress->phone }}');
                $('[name="ship_address_line1"]').val('{{ $savedAddress->address_line1 }}');
                $('[name="ship_address_line2"]').val('{{ $savedAddress->address_line2 }}');
                $('[name="ship_city"]').val('{{ $savedAddress->city }}');
                $('[name="ship_state"]').val('{{ $savedAddress->state }}');
                $('[name="ship_zip"]').val('{{ $savedAddress->zip_code }}');
                $('[name="ship_country"]').val('{{ $savedAddress->country }}').trigger('change');
                showToast('Address pre-filled.', 'success');
            @endif
        });

        // Format card number
        $('input[placeholder="1234 5678 9012 3456"]').on('input', function() {
            let v = $(this).val().replace(/\D/g, '').substring(0, 16);
            $(this).val(v.replace(/(.{4})/g, '$1 ').trim());
        });

        // Prevent double submit
        $('#checkout-form').on('submit', function() {
            const btn = $(this).find('[type=submit]');
            btn.prop('disabled', true).html(
                '<span class="spinner-border spinner-border-sm me-2"></span>Placing Order...');
        });
    </script>
@endpush
