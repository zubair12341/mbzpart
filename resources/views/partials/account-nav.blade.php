@php
    $navItems = [
        ['route' => 'account.dashboard', 'icon' => 'fa-th-large', 'label' => 'Dashboard'],
        ['route' => 'account.orders', 'icon' => 'fa-box', 'label' => 'My Orders'],
        ['route' => 'account.wishlist', 'icon' => 'fa-heart', 'label' => 'Wishlist'],
        ['route' => 'account.profile', 'icon' => 'fa-user', 'label' => 'Profile & Addresses'],
        ['route' => 'account.password', 'icon' => 'fa-lock', 'label' => 'Change Password'],
    ];
@endphp

<div class="card border-0 shadow-sm" style="border-radius:12px;overflow:hidden;">
    <div style="padding:16px 20px;background:var(--primary);">
        <div style="display:flex;align-items:center;gap:12px;">
            <div
                style="width:42px;height:42px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;font-size:1.1rem;font-weight:700;color:#fff;flex-shrink:0;">
                {{ strtoupper(substr(auth()->user()->first_name, 0, 1)) }}
            </div>
            <div>
                <div style="font-weight:700;color:#fff;font-size:14px;">{{ auth()->user()->full_name }}</div>
                <div style="font-size:11px;color:rgba(255,255,255,.6);">{{ auth()->user()->email }}</div>
            </div>
        </div>
    </div>
    <nav style="padding:8px 0;">
        @foreach ($navItems as $nav)
            <a href="{{ route($nav['route']) }}"
                style="display:flex;align-items:center;gap:10px;padding:11px 18px;font-size:13px;font-weight:{{ request()->routeIs($nav['route']) ? '700' : '500' }};color:{{ request()->routeIs($nav['route']) ? 'var(--accent)' : 'var(--text-dark)' }};background:{{ request()->routeIs($nav['route']) ? 'var(--accent-light)' : 'transparent' }};border-right:{{ request()->routeIs($nav['route']) ? '3px solid var(--accent)' : '3px solid transparent' }};text-decoration:none;transition:.15s;">
                <i class="fa {{ $nav['icon'] }}" style="width:16px;text-align:center;"></i>
                {{ $nav['label'] }}
            </a>
        @endforeach
        <hr style="margin:8px 16px;">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                style="display:flex;align-items:center;gap:10px;padding:11px 18px;font-size:13px;font-weight:500;color:#dc2626;background:transparent;border:none;width:100%;cursor:pointer;">
                <i class="fa fa-sign-out-alt" style="width:16px;text-align:center;"></i>Logout
            </button>
        </form>
    </nav>
</div>
