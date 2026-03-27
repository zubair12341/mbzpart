@extends('layouts.app')

@section('title', 'Home')
@section('meta_description', 'Shop genuine OEM Mercedes-Benz parts. Guaranteed fitment by Year, Make and Model. Fast
    shipping, 30-day returns.')

@section('content')

    {{-- ============================================================
     HERO SECTION
     ============================================================ --}}
    <section class="hero-section">
        <div class="container-xl position-relative" style="z-index:2;">
            <div class="row align-items-center gy-5">

                {{-- Left: headline + CTAs --}}
                <div class="col-lg-6">
                    @if ($banners->isNotEmpty())
                        @php $banner = $banners->first(); @endphp
                        <div class="mb-3">
                            <span
                                style="background:rgba(200,150,12,.18);color:#f5c842;font-size:12px;font-weight:600;padding:5px 14px;border-radius:30px;letter-spacing:.05em;text-transform:uppercase;">
                                <i class="fa fa-star me-1"></i>{{ $banner->subtitle ?? 'Genuine OEM Parts' }}
                            </span>
                        </div>
                        <h1 class="hero-title">{!! nl2br(e($banner->title)) !!}</h1>
                        <p class="hero-subtitle">Find the exact part for your vehicle. Guaranteed fitment, authentic OEM
                            quality, and fast worldwide shipping.</p>
                        <div class="d-flex gap-3 flex-wrap">
                            <a href="{{ $banner->button_url ?? route('catalog.index') }}"
                                class="btn btn-accent btn-lg px-4">
                                <i class="fa fa-search me-2"></i>{{ $banner->button_text ?? 'Shop All Parts' }}
                            </a>
                            <a href="{{ route('order.track') }}" class="btn btn-outline-light btn-lg px-4">
                                <i class="fa fa-box me-2"></i>Track Order
                            </a>
                        </div>
                    @else
                        <div class="mb-3">
                            <span
                                style="background:rgba(200,150,12,.18);color:#f5c842;font-size:12px;font-weight:600;padding:5px 14px;border-radius:30px;letter-spacing:.05em;text-transform:uppercase;">
                                <i class="fa fa-star me-1"></i>Genuine OEM Parts
                            </span>
                        </div>
                        <h1 class="hero-title">Genuine OEM<br><span>Mercedes-Benz</span> Parts</h1>
                        <p class="hero-subtitle">Find the exact part for your vehicle. Guaranteed fitment, authentic OEM
                            quality, and fast worldwide shipping.</p>
                        <div class="d-flex gap-3 flex-wrap">
                            <a href="{{ route('catalog.index') }}" class="btn btn-accent btn-lg px-4">
                                <i class="fa fa-search me-2"></i>Shop All Parts
                            </a>
                            <a href="{{ route('order.track') }}" class="btn btn-outline-light btn-lg px-4">
                                <i class="fa fa-box me-2"></i>Track Order
                            </a>
                        </div>
                    @endif

                    <div class="d-flex gap-4 mt-5 flex-wrap">
                        @foreach ([['50K+', 'Parts in Catalog'], ['1990–2024', 'Model Years'], ['100%', 'Genuine OEM'], ['30-Day', 'Returns']] as [$num, $label])
                            <div>
                                <div style="font-size:1.4rem;font-weight:700;color:#fff;">{{ $num }}</div>
                                <div
                                    style="font-size:11px;color:rgba(255,255,255,.55);text-transform:uppercase;letter-spacing:.05em;">
                                    {{ $label }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Right: Vehicle Selector --}}
                <div class="col-lg-6">
                    <div class="vehicle-selector-widget">
                        <h5><i class="fa fa-car me-2 text-accent"></i>Find Parts for Your Vehicle</h5>

                        @if (session('selected_vehicle'))
                            <div class="fit-confirmed mb-3">
                                <i class="fa fa-check-circle"></i>
                                Currently: <strong>{{ session('selected_vehicle.label') }}</strong>
                            </div>
                            <div class="d-flex gap-2 mb-3">
                                <a href="{{ route('catalog.index') }}" class="btn btn-primary flex-fill">
                                    <i class="fa fa-list me-2"></i>View My Parts
                                </a>
                                <a href="#" class="btn btn-outline-secondary js-clear-vehicle">
                                    <i class="fa fa-times me-1"></i>Clear
                                </a>
                            </div>
                            <hr style="margin:12px 0;">
                            <p style="font-size:12px;color:var(--text-muted);margin-bottom:12px;">Select a different
                                vehicle:</p>
                        @endif

                        <form id="form-vehicle-select" autocomplete="off">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Year</label>
                                <select id="sel-year" name="year" class="form-select">
                                    <option value="">— Select Year —</option>
                                    @foreach ($years as $year)
                                        <option value="{{ $year }}"
                                            {{ session('selected_vehicle.year') == $year ? 'selected' : '' }}>
                                            {{ $year }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Make</label>
                                <select id="sel-make" name="make_id" class="form-select" disabled>
                                    <option value="">— Select Make —</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Model</label>
                                <select id="sel-model" name="vehicle_model_id" class="form-select" disabled>
                                    <option value="">— Select Model —</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2"
                                style="font-size:15px;font-weight:600;">
                                <i class="fa fa-search me-2"></i>Find My Parts
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ============================================================
     TRUST BAR
     ============================================================ --}}
    <div class="trust-bar">
        <div class="container-xl">
            <div class="row g-3">
                @foreach ([['fa-check-circle', 'Guaranteed Fitment', 'Matched to your exact vehicle'], ['fa-shipping-fast', 'Fast Shipping', 'Ships in 1–2 business days'], ['fa-certificate', 'Genuine OEM', '100% authentic MB parts'], ['fa-undo-alt', '30-Day Returns', 'Hassle-free return policy'], ['fa-headset', 'Expert Support', 'MB specialists available']] as [$icon, $title, $desc])
                    <div class="col-6 col-md-4 col-lg">
                        <div class="trust-item">
                            <div class="trust-icon"><i class="fa {{ $icon }}"></i></div>
                            <div class="trust-title">{{ $title }}</div>
                            <div class="trust-desc">{{ $desc }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ============================================================
     SHOP BY CATEGORY
     ============================================================ --}}
    <section class="section-pad" style="background:var(--bg-light);">
        <div class="container-xl">
            <div class="d-flex align-items-end justify-content-between mb-4 flex-wrap gap-3">
                <div>
                    <h2 class="section-title mb-0">Shop by Category</h2>
                    <p class="text-muted mt-2 mb-0">Browse our complete range of genuine MB parts</p>
                </div>
                <a href="{{ route('catalog.index') }}"
                    class="btn btn-outline-primary d-none d-md-inline-flex align-items-center gap-2">
                    View All <i class="fa fa-arrow-right"></i>
                </a>
            </div>
            <div class="row g-3">
                @foreach ($categories as $category)
                    <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                        <a href="{{ route('catalog.category', $category->slug) }}"
                            class="category-card text-decoration-none d-block">
                            <div class="cat-icon"><i class="fa {{ $category->icon ?? 'fa-cog' }}"></i></div>
                            <div class="cat-name">{{ $category->name }}</div>
                            <div class="cat-count">{{ $category->parts()->count() }} parts</div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================================================
     FEATURED PARTS
     ============================================================ --}}
    @if ($featuredParts->isNotEmpty())
        <section class="section-pad">
            <div class="container-xl">
                <div class="d-flex align-items-end justify-content-between mb-4 flex-wrap gap-3">
                    <div>
                        <h2 class="section-title mb-0">Featured Parts</h2>
                        <p class="text-muted mt-2 mb-0">
                            @if (session('selected_vehicle'))
                                Compatible with your <strong>{{ session('selected_vehicle.label') }}</strong>
                            @else
                                Popular OEM parts across all models
                            @endif
                        </p>
                    </div>
                    <a href="{{ route('catalog.index') }}"
                        class="btn btn-outline-primary d-none d-md-inline-flex align-items-center gap-2">
                        View All <i class="fa fa-arrow-right"></i>
                    </a>
                </div>
                <div class="row g-3">
                    @foreach ($featuredParts as $part)
                        <div class="col-6 col-md-4 col-xl-3">
                            @include('partials.part-card', ['part' => $part])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============================================================
     PROMO STRIP
     ============================================================ --}}
    <section style="background:var(--primary);padding:48px 0;">
        <div class="container-xl">
            <div class="row align-items-center gy-4">
                <div class="col-lg-8">
                    <h3 style="color:#fff;font-size:1.5rem;font-weight:700;margin-bottom:8px;">
                        Not sure which part fits your Mercedes?
                    </h3>
                    <p style="color:rgba(255,255,255,.7);margin:0;">
                        Use our Vehicle Selector or search by OEM part number. Our database covers every MB model from
                        1990–2024.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="{{ route('contact') }}" class="btn btn-accent btn-lg px-4">
                        <i class="fa fa-headset me-2"></i>Ask an Expert
                    </a>
                    <a href="{{ route('catalog.index') }}" class="btn btn-outline-light btn-lg px-4">Browse Parts</a>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
     WHY CHOOSE US
     ============================================================ --}}
    <section class="section-pad" style="background:var(--bg-light);">
        <div class="container-xl">
            <div class="text-center mb-5">
                <h2 class="section-title center">Why Choose MB Parts Store?</h2>
                <p class="text-muted mt-3">The trusted source for genuine OEM Mercedes-Benz parts</p>
            </div>
            <div class="row g-4">
                @foreach ([['fa-shield-alt', '#1a1a2e', 'Guaranteed Authentic', 'Every part is 100% genuine OEM, sourced from Mercedes-Benz and authorized suppliers including Bosch, Bilstein, and Mann-Filter.'], ['fa-car', '#c8960c', 'Precise Fitment Match', 'Our vehicle database covers 75+ models from 1990 to 2024. Every part is verified against your exact Year, Make, and Model.'], ['fa-shipping-fast', '#1d4ed8', 'Fast, Reliable Shipping', 'In-stock orders ship within 1–2 business days. Free standard shipping on all orders over $150.'], ['fa-undo', '#16a34a', 'Hassle-Free Returns', '30-day return policy on all unused parts. Defective parts replaced at no charge.']] as [$icon, $color, $title, $desc])
                    <div class="col-md-6 col-lg-3">
                        <div class="card border-0 h-100 p-4">
                            <div
                                style="width:52px;height:52px;background:{{ $color }}1a;border-radius:12px;display:flex;align-items:center;justify-content:center;margin-bottom:16px;">
                                <i class="fa {{ $icon }}"
                                    style="font-size:1.3rem;color:{{ $color }};"></i>
                            </div>
                            <h5 style="font-weight:700;font-size:1rem;margin-bottom:8px;">{{ $title }}</h5>
                            <p style="font-size:13px;color:var(--text-muted);margin:0;line-height:1.7;">
                                {{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================================================
     SHOP BY MODEL
     ============================================================ --}}
    <section class="section-pad">
        <div class="container-xl">
            <div class="text-center mb-4">
                <h2 class="section-title center">Shop by Model</h2>
                <p class="text-muted mt-2">Find parts for your specific Mercedes-Benz model</p>
            </div>
            <div class="d-flex flex-wrap gap-2 justify-content-center">
                @foreach (['C-Class', 'E-Class', 'S-Class', 'GLC', 'GLE', 'GLS', 'G-Class', 'CLA', 'GLA', 'GLB', 'CLS', 'AMG GT', 'Sprinter', 'Metris', 'SL', 'A-Class'] as $model)
                    <a href="{{ route('search') }}?q={{ urlencode($model) }}"
                        class="model-pill">{{ $model }}</a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================================================
     NEWSLETTER
     ============================================================ --}}
    <section style="background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 100%);padding:56px 0;">
        <div class="container-xl">
            <div class="row align-items-center gy-4">
                <div class="col-lg-6">
                    <h3 style="color:#fff;font-weight:700;font-size:1.35rem;margin-bottom:8px;">
                        <i class="fa fa-envelope-open-text me-2" style="color:var(--accent);"></i>
                        Stay Updated on New Parts & Deals
                    </h3>
                    <p style="color:rgba(255,255,255,.65);margin:0;font-size:14px;">
                        Exclusive discounts, new arrivals, and MB maintenance tips — straight to your inbox.
                    </p>
                </div>
                <div class="col-lg-6">
                    @if (session('success') && str_contains(session('success'), 'subscribed'))
                        <div class="alert alert-success py-2 mb-2" style="font-size:13px;">{{ session('success') }}</div>
                    @endif
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="d-flex gap-2">
                        @csrf
                        <input type="email" name="email" class="form-control" placeholder="Enter your email address"
                            style="background:rgba(255,255,255,.1);border:1.5px solid rgba(255,255,255,.2);color:#fff;border-radius:8px;"
                            required>
                        <button type="submit" class="btn btn-accent px-4" style="white-space:nowrap;font-weight:600;">
                            Subscribe <i class="fa fa-arrow-right ms-1"></i>
                        </button>
                    </form>
                    <p style="font-size:11px;color:rgba(255,255,255,.3);margin-top:8px;margin-bottom:0;">
                        No spam. Unsubscribe at any time.
                    </p>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('styles')
    <style>
        .model-pill {
            display: inline-block;
            padding: 8px 20px;
            border: 1.5px solid var(--border);
            border-radius: 30px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-dark);
            text-decoration: none;
            transition: all .2s;
        }

        .model-pill:hover {
            border-color: var(--accent);
            color: var(--accent);
            background: var(--accent-light);
        }
    </style>
@endpush

@push('scripts')
    <script>
        // If vehicle already in session, pre-populate selectors on page load
        @if (session('selected_vehicle'))
            $(function() {
                const sv = @json(session('selected_vehicle'));
                if (!sv || !sv.year) return;
                $('#sel-year').val(sv.year);
                $.get('/api/vehicles/makes', {
                    year: sv.year
                }, function(makes) {
                    let opts = '<option value="">— Select Make —</option>';
                    makes.forEach(m => opts += `<option value="${m.id}">${m.name}</option>`);
                    $('#sel-make').html(opts).prop('disabled', false);
                    $('#sel-make option').each(function() {
                        if ($(this).text().trim() === sv.make) $(this).prop('selected', true);
                    });
                    const makeId = $('#sel-make').val();
                    if (!makeId) return;
                    $.get('/api/vehicles/models', {
                        year: sv.year,
                        make_id: makeId
                    }, function(models) {
                        let mopts = '<option value="">— Select Model —</option>';
                        models.forEach(m => mopts += `<option value="${m.id}">${m.name}</option>`);
                        $('#sel-model').html(mopts).prop('disabled', false);
                        const fullName = (sv.model + (sv.trim ? ' ' + sv.trim : '')).trim();
                        $('#sel-model option').each(function() {
                            if ($(this).text().trim() === fullName) $(this).prop('selected',
                                true);
                        });
                    });
                });
            });
        @endif
    </script>
@endpush
