@extends('layouts.app')

@section('title', $q ? 'Search: ' . $q : 'Search Parts')
@section('meta_description', 'Search results for "' . $q . '" — Genuine OEM Mercedes-Benz parts.')

@section('content')

    {{-- Breadcrumb --}}
    <div class="breadcrumb-wrap">
        <div class="container-xl">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Search</li>
            </ol>
        </div>
    </div>

    <div class="container-xl" style="padding-top:28px;padding-bottom:48px;">

        {{-- Search bar (large) --}}
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8">
                <form action="{{ route('search') }}" method="GET">
                    <div class="input-group input-group-lg">
                        <input type="text" name="q" value="{{ $q }}" class="form-control"
                            placeholder="Search by part name, part number, or OEM number..." style="border-right:none;">
                        <button class="btn btn-primary px-4" type="submit">
                            <i class="fa fa-search me-2"></i>Search
                        </button>
                    </div>
                    @if ($vehicle)
                        <div class="d-flex align-items-center gap-3 mt-2" style="font-size:13px;">
                            <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
                                <input type="checkbox" name="vehicle_filter" value="1" class="form-check-input"
                                    style="margin:0;" {{ request('vehicle_filter', '1') == '1' ? 'checked' : '' }}>
                                Filter for <strong>{{ $vehicle['label'] }}</strong>
                            </label>
                            <a href="#" class="js-clear-vehicle text-danger" style="font-size:12px;">
                                <i class="fa fa-times me-1"></i>Clear vehicle
                            </a>
                        </div>
                    @endif
                </form>
            </div>
        </div>

        @if (!$q)
            {{-- Empty state --}}
            <div class="text-center py-5">
                <div style="font-size:4rem;color:var(--border);margin-bottom:16px;"><i class="fa fa-search"></i></div>
                <h4 style="font-weight:600;">Search for MB Parts</h4>
                <p class="text-muted">Enter a part name, part number, or OEM number above.</p>
                <a href="{{ route('catalog.index') }}" class="btn btn-primary px-4 mt-2">
                    <i class="fa fa-list me-2"></i>Browse All Parts
                </a>
            </div>
        @else
            <div class="row g-4">

                {{-- Sidebar filters --}}
                <div class="col-lg-3 d-none d-lg-block">
                    <div class="filter-sidebar">
                        <form method="GET" action="{{ route('search') }}" id="search-filter-form">
                            <input type="hidden" name="q" value="{{ $q }}">
                            @if (request('vehicle_filter'))
                                <input type="hidden" name="vehicle_filter" value="1">
                            @endif

                            {{-- Categories --}}
                            @if ($categories->isNotEmpty())
                                <div class="filter-group">
                                    <div class="filter-title">Category</div>
                                    @foreach ($categories as $cat)
                                        <label class="d-flex align-items-center gap-2 mb-1"
                                            style="font-size:13px;cursor:pointer;">
                                            <input type="radio" name="category_id" value="{{ $cat->id }}"
                                                class="form-check-input" style="margin:0;"
                                                {{ request('category_id') == $cat->id ? 'checked' : '' }}>
                                            {{ $cat->name }}
                                        </label>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Price --}}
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

                            {{-- Stock --}}
                            <div class="filter-group">
                                <div class="filter-title">Availability</div>
                                <label class="d-flex align-items-center gap-2" style="font-size:13px;cursor:pointer;">
                                    <input type="checkbox" name="in_stock" value="1" class="form-check-input"
                                        style="margin:0;" {{ request('in_stock') ? 'checked' : '' }}>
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
                                                class="form-check-input" style="margin:0;"
                                                {{ request('manufacturer') === $mfr ? 'checked' : '' }}>
                                            {{ $mfr }}
                                        </label>
                                    @endforeach
                                </div>
                            @endif

                            <button type="submit" class="btn btn-primary w-100 mt-2" style="font-size:13px;">
                                <i class="fa fa-filter me-1"></i>Apply Filters
                            </button>
                            <a href="{{ route('search', ['q' => $q]) }}" class="btn btn-outline-secondary w-100 mt-2"
                                style="font-size:13px;">
                                <i class="fa fa-times me-1"></i>Clear Filters
                            </a>
                        </form>
                    </div>
                </div>

                {{-- Results --}}
                <div class="col-lg-9">

                    {{-- Toolbar --}}
                    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                        <div>
                            <h5 style="font-weight:700;margin:0;font-size:1.1rem;">
                                Results for &ldquo;{{ $q }}&rdquo;
                            </h5>
                            <p style="font-size:13px;color:var(--text-muted);margin:2px 0 0;">
                                {{ $parts->total() }} {{ Str::plural('part', $parts->total()) }} found
                            </p>
                        </div>
                        <select id="search-sort" class="form-select form-select-sm" style="width:auto;font-size:13px;">
                            @foreach (['relevant' => 'Most Relevant', 'newest' => 'Newest', 'price_asc' => 'Price: Low–High', 'price_desc' => 'Price: High–Low', 'name_asc' => 'Name A–Z'] as $val => $label)
                                <option value="{{ $val }}" {{ $sort === $val ? 'selected' : '' }}>
                                    {{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    @if ($parts->isNotEmpty())
                        <div class="row g-3">
                            @foreach ($parts as $part)
                                <div class="col-6 col-md-4">
                                    @include('partials.part-card', ['part' => $part])
                                </div>
                            @endforeach
                        </div>
                        <div class="d-flex justify-content-center mt-5">
                            {{ $parts->links() }}
                        </div>
                    @else
                        <div style="text-align:center;padding:60px 24px;background:var(--bg-light);border-radius:12px;">
                            <div style="font-size:3rem;color:var(--border);margin-bottom:16px;"><i
                                    class="fa fa-box-open"></i></div>
                            <h5 style="font-weight:600;">No parts found for &ldquo;{{ $q }}&rdquo;</h5>
                            <p style="font-size:14px;color:var(--text-muted);margin-bottom:20px;">
                                @if ($vehicle && request('vehicle_filter', '1') == '1')
                                    No matching parts for your <strong>{{ $vehicle['label'] }}</strong>.
                                    Try <a href="{{ route('search', ['q' => $q]) }}">searching all vehicles</a>.
                                @else
                                    Try a different search term or browse all parts.
                                @endif
                            </p>
                            <a href="{{ route('catalog.index') }}" class="btn btn-primary px-4">
                                <i class="fa fa-list me-2"></i>Browse All Parts
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        @endif
    </div>

@endsection

@push('scripts')
    <script>
        $('#search-sort').on('change', function() {
            const url = new URL(window.location.href);
            url.searchParams.set('sort', $(this).val());
            url.searchParams.delete('page');
            window.location = url.toString();
        });
    </script>
@endpush
