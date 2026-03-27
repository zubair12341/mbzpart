<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Account') — MB Parts Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body style="background: #f1f5f9; min-height:100vh; display:flex; align-items:center; justify-content:center;">

    <div style="width:100%;max-width:460px;padding:20px;">

        {{-- Logo --}}
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" class="navbar-brand-text"
                style="font-size:1.8rem;text-decoration:none;color:#1a1a2e;font-weight:700;">
                MB<span style="color:#c8960c;">Parts</span>
            </a>
            <div style="font-size:13px;color:#64748b;margin-top:4px;">Genuine OEM Mercedes-Benz Parts</div>
        </div>

        @foreach (['success', 'danger', 'warning', 'info'] as $type)
            @if (session($type))
                <div class="alert alert-{{ $type }} alert-dismissible fade show mb-3" role="alert"
                    style="font-size:13px;">
                    {{ session($type) }}
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
                </div>
            @endif
        @endforeach

        @yield('content')

        <div class="text-center mt-4" style="font-size:12px;color:#94a3b8;">
            &copy; {{ date('Y') }} MB Parts Store. All rights reserved.
        </div>
    </div>

</body>

</html>
