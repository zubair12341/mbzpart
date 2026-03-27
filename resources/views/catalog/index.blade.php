@extends('layouts.app')

@section('title', isset($category) ? $category->name . ' Parts' : 'All Parts')
@section('meta_description', 'Shop genuine OEM Mercedes-Benz ' . (isset($category) ? $category->name . ' ' : '') .
    'parts. Guaranteed fitment.')

@section('content')

    {{-- Breadcrumb --}}
    <div class="breadcrumb-wrap">
        <div class="container-xl">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                @if (isset($category))
                    <li class="breadcrumb-item {{ !isset($subcategory) ? 'active' : '' }}">
                        @if (isset($subcategory))
                            <a href="{{ route('catalog.category', $category->slug) }}">{{ $category->name }}</a>
                        @else
                            {{ $category->name }}
                        @endif
                    </li>
                @endif
                @if (isset($subcategory))
                    <li class="breadcrumb-item active">{{ $subcategory->name }}</li>
                @elseif(!isset($category))
                    <li class="breadcrumb-item active">All Parts</li>
                @endif
            </ol>
        </div>
    </div>

    <div class="container-xl" style="padding-top:28px;padding-bottom:48px;">
        <div class="row g-4">

            {{-- ============ SIDEBAR ============ --}}
            <div class="col-lg-3 d-none d-lg-block">
                <div class="filter-sidebar">

                    {{-- Vehicle filter status --}}
                    @if ($vehicle)
                        <div class="fit-confirmed mb-4" style="font-size:12px;">
                            <i class="fa fa-car me-1"></i>
                            Filtered for: <strong>{{ $vehicle['label'] }}</strong>
                            <br>
                            <a href="#" class="js-clear-vehicle"
                                style="color:#dc2626;font-size:11px;margin-top:4px;display:inline-block;">
                                <i class="fa fa-times me-1"></i>Clear vehicle
                            </a>
                        </div>
                    @endif

                    {{-- Categories --}}
                    <div class="filter-group">
                        <div class="filter-title">Categories</div>
                        <div>
                            <a href="{{ route('catalog.index') }}"
                                class="d-flex justify-content-between align-items-center py-2 text-decoration-none"
                                style="font-size:13px;color:{{ !isset($category) ? 'var(--accent)' : 'var(--text-dark)' }};font-weight:{{ !isset($category) ? '600' : '400' }};">
                                <span>All Parts</span>
                            </a>
                            @foreach ($allCategories as $cat)
                                <div>
                                    <a href="{{ route('catalog.category', $cat->slug) }}"
                                        class="d-flex justify-content-between align-items-center py-2 text-decoration-none"
                                        style="font-size:13px;color:{{ isset($category) && $category->id === $cat->id ? 'var(--accent)' : 'var(--text-dark)' }};font-weight:{{ isset($category) && $category->id === $cat->id ? '600' : '400' }};">
                                        <span><i class="fa {{ $cat->icon ?? 'fa-cog' }} me-2"
                                                style="width:14px;text-align:center;color:var(--accent);"></i>{{ $cat->name }}</span>
                                        <span
                                            style="font-size:11px;color:var(--text-muted);">{{ $cat->parts()->count() }}</span>
                                    </a>
                                    {{-- Sub-categories --}}
                                    @if (isset($category) && $category->id === $cat->id && $subcategories->isNotEmpty())
                                        <div style="padding-left:22px;border-left:2px solid var(--accent-light);">
                                            @foreach ($subcategories as $sub)
                                                <a href="{{ route('catalog.subcategory', [$cat->slug, $sub->slug]) }}"
                                                    class="d-block py-1 text-decoration-none"
                                                    style="font-size:12px;color:{{ isset($subcategory) && $subcategory->id === $sub->id ? 'var(--accent)' : 'var(--text-muted)' }};font-weight:{{ isset($subcategory) && $subcategory->id === $sub->id ? '600' : '400' }};">
                                                    {{ $sub->name }}
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <hr>

                    {{-- Price Range --}}
                    <form id="filter-form" method="GET">
                        @if (isset($category))
                            <input type="hidden" name="category" value="{{ $category->slug }}">
                        @endif
                        @if (request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif

                        <div class="filter-group">
                            <div class="filter-title">Price Range</div>
                            <div class="d-flex gap-2 align-items-center">
                                <input type="number" name="min_price" value="{{ request('min_price') }}"
                                    class="form-control form-control-sm" placeholder="Min $" min="0"
                                    style="font-size:12px;">
                                <span style="color:var(--text-muted);font-size:12px;">–</span>
                                <input type="number" name="max_price" value="{{ request('max_price') }}"
                                    class="form-control form-control-sm" placeholder="Max $" min="0"
                                    style="font-size:12px;">
                            </div>
                        </div>

                        {{-- In Stock --}}
                        <div class="filter-group">
                            <div class="filter-title">Availability</div>
                            <label class="d-flex align-items-center gap-2" style="font-size:13px;cursor:pointer;">
                                <input type="checkbox" name="in_stock" value="1"
                                    {{ request('in_stock') ? 'checked' : '' }} class="form-check-input" style="margin:0;">
                                In Stock Only
                            </label>
                        </div>

                        {{-- Manufacturer --}}
                        @if ($manufacturers->isNotEmpty())
                            <div class="filter-group">
                                <div class="filter-title">Manufacturer</div>
                                @foreach ($manufacturers->take(8) as $mfr)
                                    <label class="d-flex align-items-center gap-2 mb-1"
                                        style="font-size:13px;cursor:pointer;">
                                        <input type="radio" name="manufacturer" value="{{ $mfr }}"
                                            {{ request('manufacturer') === $mfr ? 'checked' : '' }}
                                            class="form-check-input" style="margin:0;">
                                        {{ $mfr }}
                                    </label>
                                @endforeach
                                @if (request('manufacturer'))
                                    <a href="#" id="clear-mfr" style="font-size:11px;color:var(--accent);">Clear</a>
                                @endif
                            </div>
                        @endif

                        <button type="submit" class="btn btn-primary w-100 mt-2" style="font-size:13px;">
                            <i class="fa fa-filter me-1"></i>Apply Filters
                        </button>
                        <a href="{{ request()->url() }}" class="btn btn-outline-secondary w-100 mt-2"
                            style="font-size:13px;">
                            <i class="fa fa-times me-1"></i>Clear Filters
                        </a>
                    </form>

                </div>
            </div>

            {{-- ============ MAIN GRID ============ --}}
            <div class="col-lg-9">

                {{-- Toolbar --}}
                <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                    <div>
                        <h1 style="font-size:1.2rem;font-weight:700;margin:0;color:var(--primary);">
                            {{ isset($subcategory) ? $subcategory->name : (isset($category) ? $category->name : 'All Parts') }}
                        </h1>
                        <p style="font-size:13px;color:var(--text-muted);margin:2px 0 0;">
                            {{ $parts->total() }} {{ Str::plural('part', $parts->total()) }} found
                            @if ($vehicle)
                                <span class="ms-1">· filtered for <strong>{{ $vehicle['label'] }}</strong></span>
                            @endif
                        </p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        {{-- Mobile filter toggle --}}
                        <button class="btn btn-outline-secondary btn-sm d-lg-none" data-bs-toggle="offcanvas"
                            data-bs-target="#mobileFilters">
                            <i class="fa fa-filter me-1"></i>Filters
                        </button>
                        {{-- Sort --}}
                        <select id="sort-select" class="form-select form-select-sm" style="width:auto;font-size:13px;">
                            @foreach (['newest' => 'Newest', 'price_asc' => 'Price: Low–High', 'price_desc' => 'Price: High–Low', 'name_asc' => 'Name A–Z', 'popular' => 'Most Popular'] as $val => $label)
                                <option value="{{ $val }}" {{ $sort === $val ? 'selected' : '' }}>
                                    {{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Parts Grid --}}
                @if ($parts->isNotEmpty())
                    <div class="row g-3">
                        @foreach ($parts as $part)
                            <div class="col-6 col-md-4 col-xl-4">
                                @include('partials.part-card', ['part' => $part])
                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="d-flex justify-content-center mt-5">
                        {{ $parts->links() }}
                    </div>
                @else
                    <div style="text-align:center;padding:80px 24px;">
                        <div style="font-size:3rem;color:var(--border);margin-bottom:16px;"><i class="fa fa-search"></i>
                        </div>
                        <h5 style="font-weight:600;color:var(--text-dark);">No parts found</h5>
                        <p style="font-size:14px;color:var(--text-muted);">
                            @if ($vehicle)
                                No parts found for your <strong>{{ $vehicle['label'] }}</strong>.
                                <a href="#" class="js-clear-vehicle">Clear vehicle filter</a> to see all parts.
                            @else
                                Try adjusting your filters or <a href="{{ route('catalog.index') }}">browse all parts</a>.
                            @endif
                        </p>
                    </div>
                @endif

            </div>
        </div>
    </div>

    {{-- Mobile Filter Offcanvas --}}
    <div class="offcanvas offcanvas-start" id="mobileFilters" tabindex="-1">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Filters</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            {{-- Same filter form for mobile --}}
            <form method="GET" action="{{ request()->url() }}">
                @if (isset($category))
                    <input type="hidden" name="category" value="{{ $category->slug }}">
                @endif
                <div class="mb-3">
                    <label class="form-label">Min Price ($)</label>
                    <input type="number" name="min_price" value="{{ request('min_price') }}" class="form-control"
                        min="0">
                </div>
                <div class="mb-3">
                    <label class="form-label">Max Price ($)</label>
                    <input type="number" name="max_price" value="{{ request('max_price') }}" class="form-control"
                        min="0">
                </div>
                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="in_stock" value="1" id="mob-in-stock"
                            class="form-check-input" {{ request('in_stock') ? 'checked' : '' }}>
                        <label for="mob-in-stock" class="form-check-label" style="font-size:14px;">In Stock Only</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                <a href="{{ request()->url() }}" class="btn btn-outline-secondary w-100 mt-2">Clear All</a>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // Sort change → submit with sort param
        $('#sort-select').on('change', function() {
            const url = new URL(window.location.href);
            url.searchParams.set('sort', $(this).val());
            url.searchParams.delete('page');
            window.location = url.toString();
        });

        // Clear manufacturer radio
        $('#clear-mfr').on('click', function(e) {
            e.preventDefault();
            $('input[name="manufacturer"]').prop('checked', false);
            $('#filter-form').submit();
        });
    </script>
@endpush
