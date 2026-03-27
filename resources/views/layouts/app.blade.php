<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'MB Parts Store')) — Genuine Mercedes-Benz Parts</title>
    <meta name="description" content="@yield('meta_description', 'Shop genuine OEM Mercedes-Benz parts. Fast shipping, guaranteed fitment.')">
    <meta name="keywords" content="@yield('meta_keywords', 'Mercedes-Benz parts, OEM parts, MB parts, genuine parts')">

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body>

    {{-- ======== ANNOUNCEMENT BAR ======== --}}
    @if (config('site.announcement'))
        <div class="announcement-bar">
            <i class="fa fa-truck me-2"></i>
            {{ config('site.announcement') }}
            <button type="button"
                style="background:none;border:none;color:#fff;float:right;line-height:1;cursor:pointer;"
                onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    {{-- ======== HEADER ======== --}}
    <header class="site-header">
        <div class="header-top d-none d-md-block">
            <div class="container-xl">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="fa fa-phone me-1"></i> {{ config('site.phone', '1-800-MB-PARTS') }}</span>
                    <span>
                        <a href="{{ route('pages.show', 'shipping-policy') }}">Shipping Info</a>
                        &nbsp;·&nbsp;
                        <a href="{{ route('pages.show', 'return-policy') }}">Returns</a>
                        &nbsp;·&nbsp;
                        <a href="{{ route('contact') }}">Contact Us</a>
                    </span>
                </div>
            </div>
        </div>

        <nav class="navbar navbar-expand-lg py-2">
            <div class="container-xl">

                {{-- Brand --}}
                <a class="navbar-brand navbar-brand-text me-3" href="{{ route('home') }}">
                    MB<span>Parts</span>
                </a>

                {{-- Search bar --}}
                <div class="navbar-search me-3 d-none d-lg-block">
                    <form action="{{ route('search') }}" method="GET" style="position:relative;">
                        <input type="text" id="global-search" name="q" value="{{ request('q') }}"
                            placeholder="Search by part name, number or OEM..." autocomplete="off">
                        <button type="submit" class="search-btn"><i class="fa fa-search"></i></button>
                        <div id="search-suggestions" class="search-suggestions"></div>
                    </form>
                </div>

                {{-- Right icons --}}
                <div class="d-flex align-items-center gap-3 ms-auto">
                    {{-- Cart --}}
                    <a href="{{ route('cart.index') }}" class="cart-icon">
                        <i class="fa fa-shopping-cart"></i>
                        <span class="cart-badge" style="{{ session('cart_count', 0) == 0 ? 'display:none;' : '' }}">
                            {{ session('cart_count', 0) }}
                        </span>
                    </a>

                    {{-- Account --}}
                    @auth
                        <div class="dropdown">
                            <a class="nav-link text-white dropdown-toggle p-0" href="#" data-bs-toggle="dropdown">
                                <i class="fa fa-user-circle fa-lg me-1"></i>
                                {{ auth()->user()->first_name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('account.dashboard') }}"><i
                                            class="fa fa-th-large me-2"></i>My Account</a></li>
                                <li><a class="dropdown-item" href="{{ route('account.orders') }}"><i
                                            class="fa fa-box me-2"></i>My Orders</a></li>
                                <li><a class="dropdown-item" href="{{ route('account.wishlist') }}"><i
                                            class="fa fa-heart me-2"></i>Wishlist</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button class="dropdown-item text-danger"><i
                                                class="fa fa-sign-out-alt me-2"></i>Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="nav-link text-white" style="font-size:14px;font-weight:500;">
                            <i class="fa fa-sign-in-alt me-1"></i> Login
                        </a>
                    @endauth

                    {{-- Mobile hamburger --}}
                    <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse"
                        data-bs-target="#mainNav">
                        <i class="fa fa-bars"></i>
                    </button>
                </div>

                {{-- Main nav --}}
                <div class="collapse navbar-collapse ms-3" id="mainNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                                href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('catalog.*') ? 'active' : '' }}"
                                href="#" data-bs-toggle="dropdown">
                                Shop Parts
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('catalog.index') }}">All Parts</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                @foreach (\App\Models\Category::whereNull('parent_id')->where('is_active', true)->take(8)->get() as $cat)
                                    <li><a class="dropdown-item"
                                            href="{{ route('catalog.category', $cat->slug) }}">{{ $cat->name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pages.show', ['slug' => 'about']) ? 'active' : '' }}"
                                href="{{ route('pages.show', 'about-us') }}">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                                href="{{ route('contact') }}">Contact</a>
                        </li>
                    </ul>

                    {{-- Mobile search --}}
                    <form action="{{ route('search') }}" method="GET" class="d-lg-none mt-2">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control form-control-sm"
                                placeholder="Search parts...">
                            <button class="btn btn-accent btn-sm" type="submit"><i
                                    class="fa fa-search"></i></button>
                        </div>
                    </form>
                </div>

            </div>
        </nav>
    </header>

    {{-- ======== VEHICLE BAR ======== --}}
    @if (session('selected_vehicle'))
        <div class="vehicle-selector-bar">
            <div class="container-xl d-flex align-items-center justify-content-between">
                <div class="selected-vehicle">
                    <i class="fa fa-car me-2 text-accent"></i>
                    Showing parts for:
                    <strong>{{ session('selected_vehicle.label') }}</strong>
                </div>
                <a href="#" class="change-vehicle js-clear-vehicle">
                    <i class="fa fa-times me-1"></i>Clear Vehicle
                </a>
            </div>
        </div>
    @endif

    {{-- ======== FLASH MESSAGES ======== --}}
    {{-- I remove this from the below div to remove white space mt-3 --}}
    <div class="container-xl">
        @foreach (['success', 'danger', 'warning', 'info'] as $type)
            @if (session($type))
                <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
                    {{ session($type) }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        @endforeach
    </div>

    {{-- ======== PAGE CONTENT ======== --}}
    @yield('content')

    {{-- ======== FOOTER ======== --}}
    <footer class="site-footer">
        <div class="container-xl">
            <div class="row g-4">
                {{-- Brand col --}}
                <div class="col-lg-3 col-md-6">
                    <div class="footer-brand">MB<span>Parts</span></div>
                    <p style="font-size:13px;color:rgba(255,255,255,.55);line-height:1.7;">
                        Your trusted source for genuine OEM Mercedes-Benz parts. Quality guaranteed, fast worldwide
                        shipping.
                    </p>
                    <div class="d-flex gap-3 mt-3">
                        @foreach (['facebook-f', 'twitter', 'instagram', 'youtube'] as $soc)
                            <a href="#"
                                style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.6);font-size:13px;transition:.2s;"
                                onmouseover="this.style.background='#c8960c'"
                                onmouseout="this.style.background='rgba(255,255,255,.08)'">
                                <i class="fab fa-{{ $soc }}"></i>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Quick Links --}}
                <div class="col-lg-2 col-md-6">
                    <div class="footer-heading">Quick Links</div>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('catalog.index') }}">Shop All Parts</a></li>
                        <li><a href="{{ route('pages.show', 'about-us') }}">About Us</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                        <li><a href="{{ route('order.track') }}">Track Order</a></li>
                    </ul>
                </div>

                {{-- Customer Service --}}
                <div class="col-lg-2 col-md-6">
                    <div class="footer-heading">Customer Service</div>
                    <ul class="footer-links">
                        <li><a href="{{ route('pages.show', 'return-policy') }}">Return Policy</a></li>
                        <li><a href="{{ route('pages.show', 'shipping-policy') }}">Shipping Policy</a></li>
                        <li><a href="{{ route('pages.show', 'privacy-policy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('pages.show', 'terms-conditions') }}">Terms & Conditions</a></li>
                        <li><a href="{{ route('pages.show', 'faq') }}">FAQ</a></li>
                    </ul>
                </div>

                {{-- Categories --}}
                <div class="col-lg-2 col-md-6">
                    <div class="footer-heading">Part Categories</div>
                    <ul class="footer-links">
                        @foreach (\App\Models\Category::whereNull('parent_id')->where('is_active', true)->take(6)->get() as $cat)
                            <li><a href="{{ route('catalog.category', $cat->slug) }}">{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </div>

                {{-- Contact / Newsletter --}}
                <div class="col-lg-3">
                    <div class="footer-heading">Stay Updated</div>
                    <p style="font-size:12px;color:rgba(255,255,255,.5);">Subscribe for deals and new arrivals.</p>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="d-flex gap-2 mt-2">
                        @csrf
                        <input type="email" name="email" class="form-control form-control-sm"
                            placeholder="Your email"
                            style="border-radius:6px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);color:#fff;">
                        <button class="btn btn-accent btn-sm px-3" type="submit">Go</button>
                    </form>
                    <div class="mt-3" style="font-size:12px;color:rgba(255,255,255,.5);">
                        <div><i class="fa fa-phone me-2"></i>{{ config('site.phone', '1-800-MB-PARTS') }}</div>
                        <div class="mt-1"><i
                                class="fa fa-envelope me-2"></i>{{ config('site.email', 'support@mbparts.com') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container-xl d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span>&copy; {{ date('Y') }} MB Parts Store. All rights reserved.</span>
                <span>
                    <img src="https://cdn.jsdelivr.net/npm/simple-icons@v11/icons/visa.svg" height="16"
                        alt="Visa" class="me-2 opacity-50">
                    <img src="https://cdn.jsdelivr.net/npm/simple-icons@11.15.0/icons/mastercard.svg" height="18"
                        alt="MC" class="me-2 opacity-50">
                    <img src="https://cdn.jsdelivr.net/npm/simple-icons@11.15.0/icons/paypal.svg" height="16"
                        alt="PayPal" class="opacity-50">
                </span>
            </div>
        </div>
    </footer>

    @stack('scripts')

</body>

</html>
