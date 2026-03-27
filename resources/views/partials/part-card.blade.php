{{--
    Partial: partials/part-card.blade.php
    Variables: $part (App\Models\Part), $showFitBadge (bool, default true)
--}}
@php
    $vehicle = session('selected_vehicle');
    $showFit = $showFitBadge ?? true;
    $fits = false;
    $fitChecked = false;

    if ($showFit && $vehicle && isset($vehicle['model_id']) && isset($vehicle['year_id'])) {
        $fits = $part->fitsVehicle($vehicle['model_id'], $vehicle['year_id']);
        $fitChecked = true;
    }

    $currentPrice = $part->current_price;
    $isOnSale = $part->is_on_sale;
    $stockStatus = $part->stock_status;
    $imageUrl = $part->primary_image_url;
@endphp

<div class="product-card h-100" data-part-id="{{ $part->id }}">

    {{-- Image --}}
    <a href="{{ route('product.show', $part->slug) }}" class="d-block card-img-wrap">
        <img src="{{ $imageUrl }}" alt="{{ $part->name }}" loading="lazy">

        {{-- Badges --}}
        <div style="position:absolute;top:10px;left:10px;display:flex;flex-direction:column;gap:4px;">
            @if ($isOnSale)
                <span class="badge-oem badge-sale">-{{ $part->discount_percent }}%</span>
            @endif
            @if ($part->is_oem)
                <span class="badge-oem"
                    style="background:var(--primary);color:#fff;font-size:9px;font-weight:700;padding:2px 6px;border-radius:4px;text-transform:uppercase;">OEM</span>
            @endif
        </div>

        {{-- Fit badge --}}
        @if ($fitChecked)
            <div style="position:absolute;top:10px;right:10px;">
                @if ($fits)
                    <span class="badge-fits"
                        style="font-size:9px;font-weight:700;padding:3px 7px;border-radius:4px;text-transform:uppercase;">
                        <i class="fa fa-check me-1"></i>Fits
                    </span>
                @else
                    <span class="badge-no-fit"
                        style="font-size:9px;font-weight:700;padding:3px 7px;border-radius:4px;text-transform:uppercase;">
                        <i class="fa fa-times me-1"></i>No Fit
                    </span>
                @endif
            </div>
        @endif

        {{-- Wishlist button --}}
        @auth
            <button class="btn-wishlist {{ auth()->user()->wishlistParts->contains($part->id) ? 'active' : '' }}"
                data-part-id="{{ $part->id }}"
                title="{{ auth()->user()->wishlistParts->contains($part->id) ? 'Remove from Wishlist' : 'Add to Wishlist' }}"
                style="position:absolute;bottom:10px;right:10px;width:30px;height:30px;border-radius:50%;border:none;background:rgba(255,255,255,.9);display:flex;align-items:center;justify-content:center;cursor:pointer;color:{{ auth()->user()->wishlistParts->contains($part->id) ? '#dc2626' : '#94a3b8' }};font-size:13px;transition:.2s;box-shadow:0 1px 4px rgba(0,0,0,.1);">
                <i class="fa{{ auth()->user()->wishlistParts->contains($part->id) ? 's' : 'r' }} fa-heart"></i>
            </button>
        @endauth
    </a>

    {{-- Body --}}
    <div class="card-body">
        <div class="part-number">{{ $part->part_number }}</div>
        @if ($part->oem_number)
            <div class="part-number" style="color:var(--text-muted);opacity:.7;">OEM: {{ $part->oem_number }}</div>
        @endif
        <a href="{{ route('product.show', $part->slug) }}" class="text-decoration-none">
            <div class="part-name">{{ $part->name }}</div>
        </a>

        {{-- Price --}}
        <div class="price-wrap">
            <span class="price">${{ number_format($currentPrice, 2) }}</span>
            @if ($isOnSale)
                <span class="price-old">${{ number_format($part->price, 2) }}</span>
            @endif
        </div>

        {{-- Stock --}}
        <div class="mt-1">
            @if ($stockStatus === 'in_stock')
                <span class="stock-badge stock-in"><i class="fa fa-circle"
                        style="font-size:7px;vertical-align:middle;"></i> In Stock</span>
            @elseif($stockStatus === 'low_stock')
                <span class="stock-badge stock-low"><i class="fa fa-circle"
                        style="font-size:7px;vertical-align:middle;"></i> Low Stock ({{ $part->stock_quantity }}
                    left)</span>
            @else
                <span class="stock-badge stock-out"><i class="fa fa-circle"
                        style="font-size:7px;vertical-align:middle;"></i> Out of Stock</span>
            @endif
        </div>

        {{-- Add to Cart --}}
        <button class="btn-add-cart" data-part-id="{{ $part->id }}"
            {{ $stockStatus === 'out_of_stock' ? 'disabled' : '' }}
            style="{{ $stockStatus === 'out_of_stock' ? 'opacity:.5;cursor:not-allowed;' : '' }}">
            @if ($stockStatus === 'out_of_stock')
                <i class="fa fa-times me-1"></i>Out of Stock
            @else
                <i class="fa fa-cart-plus me-1"></i>Add to Cart
            @endif
        </button>
    </div>
</div>
