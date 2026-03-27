@extends('layouts.app')

@section('title', $part->meta_title ?? $part->name)
@section('meta_description', $part->meta_description ?? Str::limit(strip_tags($part->description), 155))

@section('content')

    {{-- Breadcrumb --}}
    <div class="breadcrumb-wrap">
        <div class="container-xl">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                @if ($part->category)
                    <li class="breadcrumb-item">
                        <a href="{{ route('catalog.category', $part->category->slug) }}">{{ $part->category->name }}</a>
                    </li>
                @endif
                @if ($part->subCategory)
                    <li class="breadcrumb-item">
                        <a href="{{ route('catalog.subcategory', [$part->category->slug, $part->subCategory->slug]) }}">
                            {{ $part->subCategory->name }}
                        </a>
                    </li>
                @endif
                <li class="breadcrumb-item active">{{ Str::limit($part->name, 45) }}</li>
            </ol>
        </div>
    </div>

    <div class="container-xl" style="padding-top:32px;padding-bottom:48px;">
        <div class="row g-5">

            {{-- ============================================================
         LEFT: Image Gallery
         ============================================================ --}}
            <div class="col-lg-5">

                {{-- Main image --}}
                <div
                    style="background:var(--bg-light);border-radius:12px;border:1px solid var(--border);overflow:hidden;aspect-ratio:1/1;display:flex;align-items:center;justify-content:center;margin-bottom:12px;position:relative;">
                    <img id="main-product-image" src="{{ $part->primary_image_url }}" alt="{{ $part->name }}"
                        style="max-width:100%;max-height:100%;object-fit:contain;padding:20px;transition:opacity .2s;">

                    {{-- Sale badge on main image --}}
                    @if ($part->is_on_sale)
                        <div style="position:absolute;top:16px;left:16px;">
                            <span
                                style="background:var(--accent);color:#fff;font-size:12px;font-weight:700;padding:4px 10px;border-radius:6px;">
                                -{{ $part->discount_percent }}% OFF
                            </span>
                        </div>
                    @endif
                </div>

                {{-- Thumbnail strip --}}
                @if ($part->images->count() > 1)
                    <div class="d-flex gap-2 flex-wrap">
                        @foreach ($part->images as $img)
                            <div class="thumb-img {{ $loop->first ? 'active' : '' }}"
                                data-full="{{ asset('storage/' . $img->image_path) }}"
                                style="width:68px;height:68px;border-radius:8px;border:2px solid {{ $loop->first ? 'var(--accent)' : 'var(--border)' }};overflow:hidden;cursor:pointer;background:var(--bg-light);display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:border-color .15s;"
                                onclick="selectThumb(this)">
                                <img src="{{ asset('storage/' . $img->image_path) }}" alt=""
                                    style="max-width:100%;max-height:100%;object-fit:contain;padding:4px;">
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Share / print --}}
                <div class="d-flex gap-2 mt-3">
                    <button onclick="copyLink()" class="btn btn-outline-secondary btn-sm" style="font-size:12px;">
                        <i class="fa fa-link me-1"></i>Copy Link
                    </button>
                    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm" style="font-size:12px;">
                        <i class="fa fa-print me-1"></i>Print
                    </button>
                </div>

            </div>

            {{-- ============================================================
         RIGHT: Product Info
         ============================================================ --}}
            <div class="col-lg-7">

                {{-- Badges row --}}
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @if ($part->is_oem)
                        <span
                            style="background:var(--primary);color:#fff;font-size:10px;font-weight:700;padding:3px 10px;border-radius:4px;text-transform:uppercase;letter-spacing:.06em;">
                            Genuine OEM
                        </span>
                    @endif
                    @if ($part->manufacturer)
                        <span
                            style="background:var(--accent-light);color:var(--accent);font-size:10px;font-weight:700;padding:3px 10px;border-radius:4px;text-transform:uppercase;letter-spacing:.06em;">
                            {{ $part->manufacturer }}
                        </span>
                    @endif
                    <span
                        style="background:var(--bg-light);color:var(--text-muted);font-size:10px;padding:3px 10px;border-radius:4px;font-family:monospace;">
                        {{ $part->part_number }}
                    </span>
                </div>

                {{-- Title --}}
                <h1 style="font-size:1.5rem;font-weight:700;color:var(--primary);line-height:1.3;margin-bottom:8px;">
                    {{ $part->name }}
                </h1>

                {{-- OEM number --}}
                @if ($part->oem_number)
                    <p style="font-size:13px;color:var(--text-muted);margin-bottom:16px;">
                        OEM Part Number: <span
                            style="font-family:monospace;font-weight:600;color:var(--text-dark);">{{ $part->oem_number }}</span>
                    </p>
                @endif

                {{-- Fitment Banner --}}
                @if ($fitChecked)
                    @if ($fits)
                        <div class="fit-confirmed mb-4">
                            <i class="fa fa-check-circle"></i>
                            <span>This part <strong>fits</strong> your {{ $vehicle['label'] }}</span>
                        </div>
                    @else
                        <div class="fit-not-confirmed mb-4">
                            <i class="fa fa-times-circle"></i>
                            <span>This part may <strong>not fit</strong> your {{ $vehicle['label'] }}</span>
                        </div>
                    @endif
                @elseif(!session('selected_vehicle'))
                    <div
                        style="background:#fffbeb;border:1px solid #fcd34d;border-radius:8px;padding:10px 16px;font-size:13px;color:#92400e;margin-bottom:16px;display:flex;align-items:center;gap:8px;">
                        <i class="fa fa-exclamation-triangle"></i>
                        <span>Select your vehicle to confirm fitment.
                            <a href="{{ route('home') }}" style="color:var(--accent);font-weight:600;">Choose vehicle</a>
                        </span>
                    </div>
                @endif

                {{-- Price block --}}
                <div style="background:var(--bg-light);border-radius:12px;padding:20px;margin-bottom:24px;">
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <div style="font-size:2rem;font-weight:800;color:var(--primary);">
                            ${{ number_format($part->current_price, 2) }}
                        </div>
                        @if ($part->is_on_sale)
                            <div>
                                <span
                                    style="font-size:1.1rem;color:var(--text-muted);text-decoration:line-through;">${{ number_format($part->price, 2) }}</span>
                                <span style="font-size:13px;font-weight:700;color:#dc2626;margin-left:6px;">
                                    Save ${{ number_format($part->price - $part->current_price, 2) }}
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Stock status --}}
                    <div class="mt-2">
                        @if ($part->stock_status === 'in_stock')
                            <span style="color:#16a34a;font-size:13px;font-weight:600;">
                                <i class="fa fa-check-circle me-1"></i>In Stock — Ready to Ship
                            </span>
                        @elseif($part->stock_status === 'low_stock')
                            <span style="color:#d97706;font-size:13px;font-weight:600;">
                                <i class="fa fa-exclamation-circle me-1"></i>Low Stock — Only {{ $part->stock_quantity }}
                                left
                            </span>
                        @else
                            <span style="color:#dc2626;font-size:13px;font-weight:600;">
                                <i class="fa fa-times-circle me-1"></i>Out of Stock
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Add to Cart block --}}
                @if ($part->stock_status !== 'out_of_stock')
                    <div class="d-flex gap-3 align-items-center mb-4 flex-wrap">

                        {{-- Qty stepper --}}
                        <div
                            style="display:flex;align-items:center;border:1.5px solid var(--border);border-radius:8px;overflow:hidden;">
                            <button class="qty-down"
                                style="width:40px;height:44px;border:none;background:var(--bg-light);cursor:pointer;font-size:16px;color:var(--text-dark);">−</button>
                            <input type="number" id="part-qty" value="1" min="1"
                                max="{{ $part->stock_quantity }}"
                                style="width:56px;height:44px;border:none;text-align:center;font-size:15px;font-weight:600;outline:none;background:#fff;">
                            <button class="qty-up"
                                style="width:40px;height:44px;border:none;background:var(--bg-light);cursor:pointer;font-size:16px;color:var(--text-dark);">+</button>
                        </div>

                        {{-- Add to cart button --}}
                        <button class="btn btn-primary btn-add-cart flex-fill" data-part-id="{{ $part->id }}"
                            style="height:44px;font-size:15px;font-weight:600;min-width:180px;">
                            <i class="fa fa-cart-plus me-2"></i>Add to Cart
                        </button>

                        {{-- Wishlist button --}}
                        @auth
                            <button class="btn-wishlist {{ $inWishlist ? 'active' : '' }}" data-part-id="{{ $part->id }}"
                                style="width:44px;height:44px;border:1.5px solid var(--border);border-radius:8px;background:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:18px;color:{{ $inWishlist ? '#dc2626' : '#94a3b8' }};transition:.2s;flex-shrink:0;">
                                <i class="fa{{ $inWishlist ? 's' : 'r' }} fa-heart"></i>
                            </button>
                        @endauth
                    </div>

                    {{-- Trust mini badges --}}
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        @foreach ([['fa-shipping-fast', 'Ships in 1–2 days'], ['fa-shield-alt', 'Genuine OEM'], ['fa-undo', '30-Day Returns']] as [$icon, $label])
                            <span style="font-size:12px;color:var(--text-muted);display:flex;align-items:center;gap:5px;">
                                <i class="fa {{ $icon }}" style="color:var(--accent);"></i>{{ $label }}
                            </span>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-danger mb-4" style="font-size:14px;">
                        <i class="fa fa-times-circle me-2"></i>This part is currently out of stock.
                        <a href="{{ route('contact') }}" class="ms-2">Contact us</a> to be notified.
                    </div>
                @endif

                {{-- Tabbed info section --}}
                <ul class="nav nav-tabs" id="part-tabs" style="border-bottom:2px solid var(--border);">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-description"
                            style="font-size:13px;font-weight:600;">Description</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-fitment"
                            style="font-size:13px;font-weight:600;">
                            Fitment
                            <span
                                style="background:var(--accent);color:#fff;font-size:10px;padding:1px 6px;border-radius:10px;margin-left:4px;">
                                {{ $part->fitments->count() }}
                            </span>
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-specs"
                            style="font-size:13px;font-weight:600;">Specs</button>
                    </li>
                    @if ($part->notes)
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-notes"
                                style="font-size:13px;font-weight:600;">Notes</button>
                        </li>
                    @endif
                </ul>

                <div class="tab-content pt-3">

                    {{-- Description tab --}}
                    <div class="tab-pane fade show active" id="tab-description">
                        @if ($part->description)
                            <div style="font-size:14px;line-height:1.8;color:#374151;">
                                {!! nl2br(e($part->description)) !!}
                            </div>
                        @else
                            <p class="text-muted" style="font-size:14px;">No description available for this part.</p>
                        @endif
                    </div>

                    {{-- Fitment tab --}}
                    <div class="tab-pane fade" id="tab-fitment">
                        @if (!empty($fitmentTable))
                            @foreach ($fitmentTable as $make => $models)
                                <div class="mb-4">
                                    <h6
                                        style="font-weight:700;color:var(--primary);margin-bottom:12px;font-size:13px;text-transform:uppercase;letter-spacing:.06em;">
                                        {{ $make }}
                                    </h6>
                                    <div style="overflow-x:auto;">
                                        <table style="width:100%;border-collapse:collapse;font-size:13px;">
                                            <thead>
                                                <tr style="background:var(--bg-light);">
                                                    <th
                                                        style="padding:8px 12px;border:1px solid var(--border);font-weight:600;text-align:left;">
                                                        Model</th>
                                                    <th
                                                        style="padding:8px 12px;border:1px solid var(--border);font-weight:600;text-align:left;">
                                                        Years</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($models as $model => $years)
                                                    <tr>
                                                        <td
                                                            style="padding:8px 12px;border:1px solid var(--border);font-weight:500;">
                                                            {{ $model }}</td>
                                                        <td
                                                            style="padding:8px 12px;border:1px solid var(--border);color:var(--text-muted);">
                                                            @php
                                                                // Collapse consecutive years into ranges
                                                                $ranges = [];
                                                                $start = null;
                                                                $prev = null;
                                                                foreach ($years as $yr) {
                                                                    if ($start === null) {
                                                                        $start = $prev = $yr;
                                                                    } elseif ($yr == $prev + 1) {
                                                                        $prev = $yr;
                                                                    } else {
                                                                        $ranges[] =
                                                                            $start === $prev
                                                                                ? $start
                                                                                : "{$start}–{$prev}";
                                                                        $start = $prev = $yr;
                                                                    }
                                                                }
                                                                if ($start !== null) {
                                                                    $ranges[] =
                                                                        $start === $prev ? $start : "{$start}–{$prev}";
                                                                }
                                                            @endphp
                                                            {{ implode(', ', $ranges) }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-muted" style="font-size:14px;">No fitment data available for this part.</p>
                        @endif
                    </div>

                    {{-- Specs tab --}}
                    <div class="tab-pane fade" id="tab-specs">
                        <table style="width:100%;font-size:13px;border-collapse:collapse;">
                            @foreach ([['Part Number', $part->part_number], ['OEM Number', $part->oem_number], ['Manufacturer', $part->manufacturer], ['Category', $part->category?->name], ['Sub-Category', $part->subCategory?->name], ['Weight', $part->weight ? $part->weight . ' kg' : null], ['Dimensions', $part->dimensions], ['Condition', 'New'], ['Genuine OEM', $part->is_oem ? 'Yes' : 'No']] as [$label, $value])
                                @if ($value)
                                    <tr>
                                        <td
                                            style="padding:9px 12px;border-bottom:1px solid var(--border);font-weight:600;color:var(--primary);width:40%;background:var(--bg-light);">
                                            {{ $label }}</td>
                                        <td
                                            style="padding:9px 12px;border-bottom:1px solid var(--border);color:var(--text-dark);">
                                            {{ $value }}</td>
                                    </tr>
                                @endif
                            @endforeach
                        </table>
                    </div>

                    {{-- Notes tab --}}
                    @if ($part->notes)
                        <div class="tab-pane fade" id="tab-notes">
                            <div
                                style="background:#fffbeb;border:1px solid #fcd34d;border-radius:8px;padding:16px;font-size:14px;color:#78350f;line-height:1.7;">
                                <i class="fa fa-exclamation-triangle me-2"></i>
                                {!! nl2br(e($part->notes)) !!}
                            </div>
                        </div>
                    @endif

                </div>

            </div>
        </div>

        {{-- ============================================================
     RELATED PARTS
     ============================================================ --}}
        @if ($relatedParts->isNotEmpty())
            <div style="margin-top:56px;padding-top:40px;border-top:1px solid var(--border);">
                <h3 style="font-size:1.2rem;font-weight:700;margin-bottom:20px;">Related Parts</h3>
                <div class="row g-3">
                    @foreach ($relatedParts as $relPart)
                        <div class="col-6 col-md-3">
                            @include('partials.part-card', ['part' => $relPart, 'showFitBadge' => true])
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>{{-- /container --}}

@endsection

@push('styles')
    <style>
        .thumb-img.active {
            border-color: var(--accent) !important;
        }

        .thumb-img:hover {
            border-color: var(--accent) !important;
            opacity: .85;
        }

        .nav-tabs .nav-link {
            color: var(--text-muted);
            border: none;
            padding: 10px 16px;
        }

        .nav-tabs .nav-link.active {
            color: var(--primary);
            border-bottom: 2px solid var(--accent) !important;
            font-weight: 700;
        }

        .nav-tabs .nav-link:hover {
            color: var(--accent);
        }

        @media print {

            .site-header,
            .site-footer,
            .breadcrumb-wrap,
            .btn,
            .related-parts {
                display: none !important;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        function selectThumb(el) {
            document.getElementById('main-product-image').style.opacity = '0';
            setTimeout(() => {
                document.getElementById('main-product-image').src = el.dataset.full;
                document.getElementById('main-product-image').style.opacity = '1';
            }, 150);
            document.querySelectorAll('.thumb-img').forEach(t => {
                t.classList.remove('active');
                t.style.borderColor = 'var(--border)';
            });
            el.classList.add('active');
            el.style.borderColor = 'var(--accent)';
        }

        function copyLink() {
            navigator.clipboard.writeText(window.location.href).then(() => {
                showToast('Link copied to clipboard!', 'success');
            });
        }

        // Wishlist heart color update on toggle
        $(document).on('click', '.btn-wishlist', function() {
            const btn = $(this);
            const icon = btn.find('i');
            // Optimistic UI update
            const isActive = btn.hasClass('active');
            btn.toggleClass('active');
            icon.toggleClass('far fas');
            btn.css('color', btn.hasClass('active') ? '#dc2626' : '#94a3b8');
        });
    </script>
@endpush
