@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <div style="background:#fff;border-radius:12px;box-shadow:0 4px 24px rgba(0,0,0,.08);padding:36px 32px;">

        <h4 style="font-weight:700;color:#1a1a2e;margin-bottom:6px;font-size:1.3rem;">Sign In</h4>
        <p style="font-size:13px;color:#64748b;margin-bottom:24px;">
            New customer?
            <a href="{{ route('register') }}" style="color:#c8960c;font-weight:600;">Create an account</a>
        </p>

        @if ($errors->any())
            <div class="alert alert-danger py-2 mb-3" style="font-size:13px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror" placeholder="you@example.com" required
                    autofocus>
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label mb-0">Password</label>
                    <a href="{{ route('password.request') }}" style="font-size:12px;color:#c8960c;">Forgot password?</a>
                </div>
                <div style="position:relative;">
                    <input type="password" name="password" id="password"
                        class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                    <button type="button" onclick="togglePwd('password', this)"
                        style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;font-size:14px;">
                        <i class="fa fa-eye" id="password-icon"></i>
                    </button>
                </div>
            </div>

            <div class="mb-4 d-flex align-items-center gap-2">
                <input type="checkbox" name="remember" id="remember" class="form-check-input"
                    style="margin:0;width:16px;height:16px;">
                <label for="remember" style="font-size:13px;color:#64748b;cursor:pointer;margin:0;">Remember me</label>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2" style="font-size:15px;font-weight:600;">
                Sign In <i class="fa fa-arrow-right ms-2"></i>
            </button>
        </form>

        <div style="margin-top:20px;padding-top:20px;border-top:1px solid #e5e7eb;text-align:center;">
            <p style="font-size:13px;color:#94a3b8;margin:0;">
                <i class="fa fa-lock me-1"></i> Secured with 256-bit SSL encryption
            </p>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function togglePwd(inputId, btn) {
            const inp = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (inp.type === 'password') {
                inp.type = 'text';
                icon.className = 'fa fa-eye-slash';
            } else {
                inp.type = 'password';
                icon.className = 'fa fa-eye';
            }
        }
    </script>
@endpush
