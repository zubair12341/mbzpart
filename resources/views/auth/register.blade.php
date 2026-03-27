@extends('layouts.auth')

@section('title', 'Create Account')

@section('content')
    <div style="background:#fff;border-radius:12px;box-shadow:0 4px 24px rgba(0,0,0,.08);padding:36px 32px;">

        <h4 style="font-weight:700;color:#1a1a2e;margin-bottom:6px;font-size:1.3rem;">Create Your Account</h4>
        <p style="font-size:13px;color:#64748b;margin-bottom:24px;">
            Already have an account?
            <a href="{{ route('login') }}" style="color:#c8960c;font-weight:600;">Sign in</a>
        </p>

        @if ($errors->any())
            <div class="alert alert-danger py-2 mb-3" style="font-size:13px;">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label class="form-label">First Name <span style="color:#dc2626;">*</span></label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}"
                        class="form-control @error('first_name') is-invalid @enderror" placeholder="John" required
                        autofocus>
                </div>
                <div class="col-6">
                    <label class="form-label">Last Name <span style="color:#dc2626;">*</span></label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}"
                        class="form-control @error('last_name') is-invalid @enderror" placeholder="Smith" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address <span style="color:#dc2626;">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror" placeholder="you@example.com" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Phone Number <span
                        style="color:#94a3b8;font-weight:400;">(optional)</span></label>
                <input type="tel" name="phone" value="{{ old('phone') }}" class="form-control"
                    placeholder="555-0100">
            </div>

            <div class="mb-3">
                <label class="form-label">Password <span style="color:#dc2626;">*</span></label>
                <div style="position:relative;">
                    <input type="password" name="password" id="password"
                        class="form-control @error('password') is-invalid @enderror" placeholder="Min. 8 characters"
                        required>
                    <button type="button" onclick="togglePwd('password')"
                        style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;">
                        <i class="fa fa-eye" id="pwd-icon"></i>
                    </button>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Confirm Password <span style="color:#dc2626;">*</span></label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password"
                    required>
            </div>

            {{-- Password strength bar --}}
            <div class="mb-4">
                <div id="pwd-strength-bar" style="height:4px;background:#e5e7eb;border-radius:2px;overflow:hidden;">
                    <div id="pwd-strength-fill"
                        style="height:100%;width:0%;background:#dc2626;transition:width .3s,background .3s;"></div>
                </div>
                <div id="pwd-strength-label" style="font-size:11px;color:#94a3b8;margin-top:4px;"></div>
            </div>

            <div class="mb-4 d-flex align-items-start gap-2">
                <input type="checkbox" name="agree_terms" id="agree_terms" class="form-check-input mt-1"
                    style="min-width:16px;height:16px;" required>
                <label for="agree_terms" style="font-size:12px;color:#64748b;cursor:pointer;margin:0;line-height:1.5;">
                    I agree to the
                    <a href="{{ route('pages.show', 'terms-conditions') }}" target="_blank" style="color:#c8960c;">Terms &
                        Conditions</a>
                    and
                    <a href="{{ route('pages.show', 'privacy-policy') }}" target="_blank" style="color:#c8960c;">Privacy
                        Policy</a>
                </label>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2" style="font-size:15px;font-weight:600;">
                Create Account <i class="fa fa-arrow-right ms-2"></i>
            </button>
        </form>

        <div style="margin-top:20px;padding-top:20px;border-top:1px solid #e5e7eb;text-align:center;">
            <p style="font-size:12px;color:#94a3b8;margin:0;">
                <i class="fa fa-lock me-1"></i> Your information is encrypted and secure
            </p>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function togglePwd(id) {
            const inp = document.getElementById(id);
            const icon = document.getElementById('pwd-icon');
            inp.type = inp.type === 'password' ? 'text' : 'password';
            icon.className = inp.type === 'password' ? 'fa fa-eye' : 'fa fa-eye-slash';
        }

        // Password strength meter
        document.getElementById('password').addEventListener('input', function() {
            const val = this.value;
            let score = 0;
            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            const fill = document.getElementById('pwd-strength-fill');
            const label = document.getElementById('pwd-strength-label');
            const map = {
                0: {
                    w: '0%',
                    c: '#dc2626',
                    l: ''
                },
                1: {
                    w: '25%',
                    c: '#dc2626',
                    l: 'Weak'
                },
                2: {
                    w: '50%',
                    c: '#d97706',
                    l: 'Fair'
                },
                3: {
                    w: '75%',
                    c: '#2563eb',
                    l: 'Good'
                },
                4: {
                    w: '100%',
                    c: '#16a34a',
                    l: 'Strong'
                },
            };
            const s = map[score] || map[0];
            fill.style.width = s.w;
            fill.style.background = s.c;
            label.textContent = s.l;
            label.style.color = s.c;
        });
    </script>
@endpush
