<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — MB Parts Admin</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    @stack('styles')
</head>

<body class="admin-body">

    <div class="sidebar-overlay" id="sidebar-overlay"></div>

    <div class="admin-wrapper">

        {{-- ======== SIDEBAR ======== --}}
        <aside class="admin-sidebar scrollbar-thin" id="admin-sidebar">

            <div class="sidebar-brand">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-brand-text text-decoration-none">
                    MB<span>Parts</span>
                </a>
                <span class="sidebar-brand-sub">Admin Panel</span>
            </div>

            <nav class="sidebar-nav">

                {{-- Overview --}}
                <span class="nav-section-label">Overview</span>

                <div class="sidebar-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="icon fa fa-th-large"></i> Dashboard
                    </a>
                </div>

                {{-- Catalog --}}
                <span class="nav-section-label">Catalog</span>

                <div class="sidebar-item">
                    <a href="{{ route('admin.parts.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.parts.*') ? 'active' : '' }}">
                        <i class="icon fa fa-cogs"></i> Parts
                    </a>
                </div>
                <div class="sidebar-item">
                    <a href="#"
                        class="sidebar-link has-sub {{ request()->routeIs('admin.categories.*', 'admin.subcategories.*') ? 'open active' : '' }}">
                        <i class="icon fa fa-tags"></i> Categories
                        <i class="sidebar-toggle-arrow fa fa-chevron-right"></i>
                    </a>
                    <div
                        class="sidebar-submenu {{ request()->routeIs('admin.categories.*', 'admin.subcategories.*') ? 'open' : '' }}">
                        <a href="{{ route('admin.categories.index') }}"
                            class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                            <i class="icon fa fa-folder"></i> Categories
                        </a>
                        <a href="{{ route('admin.subcategories.index') }}"
                            class="sidebar-link {{ request()->routeIs('admin.subcategories.*') ? 'active' : '' }}">
                            <i class="icon fa fa-folder-open"></i> Sub-Categories
                        </a>
                    </div>
                </div>
                <div class="sidebar-item">
                    <a href="#"
                        class="sidebar-link has-sub {{ request()->routeIs('admin.vehicles.*') ? 'open active' : '' }}">
                        <i class="icon fa fa-car"></i> Vehicles
                        <i class="sidebar-toggle-arrow fa fa-chevron-right"></i>
                    </a>
                    <div class="sidebar-submenu {{ request()->routeIs('admin.vehicles.*') ? 'open' : '' }}">
                        <a href="{{ route('admin.vehicles.years') }}" class="sidebar-link">
                            <i class="icon fa fa-calendar"></i> Years
                        </a>
                        <a href="{{ route('admin.vehicles.makes') }}" class="sidebar-link">
                            <i class="icon fa fa-industry"></i> Makes
                        </a>
                        <a href="{{ route('admin.vehicles.models') }}" class="sidebar-link">
                            <i class="icon fa fa-car-side"></i> Models
                        </a>
                    </div>
                </div>

                {{-- Orders --}}
                <span class="nav-section-label">Orders</span>

                <div class="sidebar-item">
                    <a href="{{ route('admin.orders.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <i class="icon fa fa-shopping-bag"></i> All Orders
                        @php $pendingOrders = \App\Models\Order::where('status','pending')->count(); @endphp
                        @if ($pendingOrders > 0)
                            <span class="badge-count">{{ $pendingOrders }}</span>
                        @endif
                    </a>
                </div>
                <div class="sidebar-item">
                    <a href="{{ route('admin.returns.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.returns.*') ? 'active' : '' }}">
                        <i class="icon fa fa-undo"></i> Return Requests
                    </a>
                </div>

                {{-- Customers --}}
                <span class="nav-section-label">Customers</span>

                <div class="sidebar-item">
                    <a href="{{ route('admin.customers.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                        <i class="icon fa fa-users"></i> Customers
                    </a>
                </div>

                {{-- Marketing --}}
                <span class="nav-section-label">Marketing</span>

                <div class="sidebar-item">
                    <a href="{{ route('admin.coupons.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                        <i class="icon fa fa-ticket-alt"></i> Coupons
                    </a>
                </div>
                <div class="sidebar-item">
                    <a href="{{ route('admin.newsletters.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.newsletters.*') ? 'active' : '' }}">
                        <i class="icon fa fa-envelope-open-text"></i> Newsletter
                    </a>
                </div>

                {{-- Shipping --}}
                <span class="nav-section-label">Shipping</span>

                <div class="sidebar-item">
                    <a href="{{ route('admin.shipping.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.shipping.*') ? 'active' : '' }}">
                        <i class="icon fa fa-truck"></i> Shipping Rates
                    </a>
                </div>

                {{-- Content --}}
                <span class="nav-section-label">Content</span>

                <div class="sidebar-item">
                    <a href="{{ route('admin.pages.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
                        <i class="icon fa fa-file-alt"></i> Pages
                    </a>
                </div>
                <div class="sidebar-item">
                    <a href="{{ route('admin.banners.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
                        <i class="icon fa fa-image"></i> Banners
                    </a>
                </div>
                <div class="sidebar-item">
                    <a href="{{ route('admin.contacts.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                        <i class="icon fa fa-inbox"></i> Contact Messages
                        @php $newContacts = \App\Models\ContactMessage::where('is_read', false)->count(); @endphp
                        @if ($newContacts > 0)
                            <span class="badge-count">{{ $newContacts }}</span>
                        @endif
                    </a>
                </div>

                {{-- Settings --}}
                <span class="nav-section-label">System</span>

                <div class="sidebar-item">
                    <a href="{{ route('admin.settings.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                        <i class="icon fa fa-sliders-h"></i> Site Settings
                    </a>
                </div>

                {{-- Logout --}}
                <div class="sidebar-item mt-2">
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button class="sidebar-link w-100 border-0 text-start" style="background:none;">
                            <i class="icon fa fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>

            </nav>
        </aside>

        {{-- ======== MAIN ======== --}}
        <div class="admin-main">

            {{-- Header --}}
            <header class="admin-header">
                <button id="sidebar-toggle" class="header-btn d-lg-none border-0 bg-transparent"
                    style="color:#374151;font-size:18px;">
                    <i class="fa fa-bars"></i>
                </button>

                <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>

                <div class="header-actions">
                    {{-- Notifications --}}
                    <div class="dropdown">
                        <a href="#" class="header-btn" data-bs-toggle="dropdown">
                            <i class="fa fa-bell"></i>
                            @php $lowStock = \App\Models\Part::whereColumn('stock_quantity','<=','low_stock_threshold')->count(); @endphp
                            @if ($lowStock > 0)
                                <span class="notif-dot"></span>
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-end"
                            style="min-width:280px;padding:0;border-radius:10px;overflow:hidden;">
                            <div
                                style="padding:12px 16px;border-bottom:1px solid #e2e8f0;font-size:13px;font-weight:600;">
                                Notifications
                            </div>
                            @if ($lowStock > 0)
                                <a class="dropdown-item"
                                    href="{{ route('admin.parts.index', ['filter' => 'low_stock']) }}"
                                    style="font-size:13px;padding:12px 16px;">
                                    <i class="fa fa-exclamation-triangle text-warning me-2"></i>
                                    {{ $lowStock }} part(s) low on stock
                                </a>
                            @else
                                <div style="padding:16px;font-size:13px;color:#64748b;text-align:center;">No new
                                    notifications</div>
                            @endif
                        </div>
                    </div>

                    {{-- View Site --}}
                    <a href="{{ route('home') }}" target="_blank" class="header-btn" title="View Site">
                        <i class="fa fa-external-link-alt"></i>
                    </a>

                    {{-- Admin user --}}
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center gap-2 text-decoration-none"
                            data-bs-toggle="dropdown">
                            <div class="admin-avatar">
                                {{ strtoupper(substr(auth('admin')->user()->first_name ?? 'A', 0, 1)) }}</div>
                            <div class="d-none d-md-block">
                                <div style="font-size:13px;font-weight:600;color:#1e293b;line-height:1.2;">
                                    {{ auth('admin')->user()->first_name ?? 'Admin' }}</div>
                                <div style="font-size:11px;color:#64748b;">Administrator</div>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('admin.settings.index') }}"><i
                                        class="fa fa-cog me-2"></i>Settings</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form action="{{ route('admin.logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger"><i
                                            class="fa fa-sign-out-alt me-2"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            {{-- Flash messages --}}
            <div class="px-4 pt-3">
                @foreach (['success', 'danger', 'warning', 'info'] as $type)
                    @if (session($type))
                        <div class="alert alert-{{ $type }} alert-dismissible fade show py-2 mb-2"
                            role="alert" style="font-size:13px;">
                            {{ session($type) }}
                            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                @endforeach
            </div>

            {{-- ======== PAGE CONTENT ======== --}}
            <main class="admin-content">
                @yield('content')
            </main>

        </div>
    </div>

    @stack('scripts')
</body>

</html>
