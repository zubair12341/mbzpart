#!/bin/bash
# Run from your Laravel project root.
# Creates all missing stub Blade views so no route throws a missing-view error.
# Real implementations replace these in Chunks 5–17.

BASE="resources/views"

stub_admin() {
    local path="$BASE/admin/$1"
    mkdir -p "$(dirname "$path")"
    if [ ! -f "$path" ]; then
        cat > "$path" << 'BLADE'
@extends('layouts.admin')
@section('title', 'Admin')
@section('page-title', 'Admin')
@section('content')
<div class="adm-card"><div class="adm-card-body adm-empty-state">
    <div class="empty-icon"><i class="fa fa-hammer"></i></div>
    <p>Full implementation coming in upcoming chunks.</p>
</div></div>
@endsection
BLADE
        echo "  created: admin/$1"
    else
        echo "  exists:  admin/$1"
    fi
}

stub_front() {
    local path="$BASE/$1"
    mkdir -p "$(dirname "$path")"
    if [ ! -f "$path" ]; then
        cat > "$path" << 'BLADE'
@extends('layouts.app')
@section('title', 'Coming Soon')
@section('content')
<div class="container-xl section-pad text-center">
    <h2 class="section-title center">Coming Soon</h2>
    <p class="text-muted mt-3">This page will be built in an upcoming chunk.</p>
</div>
@endsection
BLADE
        echo "  created: $1"
    else
        echo "  exists:  $1"
    fi
}

echo ""
echo "=== Generating admin stub views ==="
stub_admin "parts/index.blade.php"
stub_admin "parts/create.blade.php"
stub_admin "parts/edit.blade.php"
stub_admin "parts/show.blade.php"
stub_admin "parts/import.blade.php"
stub_admin "categories/index.blade.php"
stub_admin "categories/create.blade.php"
stub_admin "categories/edit.blade.php"
stub_admin "subcategories/index.blade.php"
stub_admin "subcategories/create.blade.php"
stub_admin "subcategories/edit.blade.php"
stub_admin "vehicles/years.blade.php"
stub_admin "vehicles/makes.blade.php"
stub_admin "vehicles/models.blade.php"
stub_admin "vehicles/create.blade.php"
stub_admin "vehicles/edit.blade.php"
stub_admin "orders/index.blade.php"
stub_admin "orders/show.blade.php"
stub_admin "orders/invoice.blade.php"
stub_admin "orders/packing-slip.blade.php"
stub_admin "returns/index.blade.php"
stub_admin "returns/show.blade.php"
stub_admin "customers/index.blade.php"
stub_admin "customers/show.blade.php"
stub_admin "coupons/index.blade.php"
stub_admin "coupons/create.blade.php"
stub_admin "coupons/edit.blade.php"
stub_admin "shipping/index.blade.php"
stub_admin "pages/index.blade.php"
stub_admin "pages/create.blade.php"
stub_admin "pages/edit.blade.php"
stub_admin "banners/index.blade.php"
stub_admin "banners/create.blade.php"
stub_admin "banners/edit.blade.php"
stub_admin "contacts/index.blade.php"
stub_admin "contacts/show.blade.php"
stub_admin "newsletters/index.blade.php"
stub_admin "settings/index.blade.php"

echo ""
echo "=== Generating frontend stub views ==="
stub_front "catalog/index.blade.php"
stub_front "product/show.blade.php"
stub_front "cart/index.blade.php"
stub_front "checkout/index.blade.php"
stub_front "checkout/confirmation.blade.php"
stub_front "order/track.blade.php"
stub_front "search/index.blade.php"
stub_front "pages/show.blade.php"
stub_front "pages/contact.blade.php"
stub_front "account/dashboard.blade.php"
stub_front "account/profile.blade.php"
stub_front "account/password.blade.php"
stub_front "account/orders.blade.php"
stub_front "account/order-detail.blade.php"
stub_front "account/wishlist.blade.php"
stub_front "account/return-form.blade.php"

echo ""
echo "=== Done. All stub views created. ==="
echo ""
echo "Next: php artisan config:clear && php artisan cache:clear && php artisan serve"
