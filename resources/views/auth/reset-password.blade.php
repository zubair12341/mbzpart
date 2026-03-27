@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
    <div style="background:#fff;border-radius:12px;box-shadow:0 4px 24px rgba(0,0,0,.08);padding:36px 32px;">

        <div style="text-align:center;margin-bottom:24px;">
            <div
                style="width:56px;height:56px;background:#dcfce7;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                <i class="fa fa-lock-open" style="font-size:1.4rem;color:#16a34a;"></i>
            </div>
            <h4 style="font-weight:700;color:#1a1a2e;margin-bottom:6px;font-size:1.2rem;">Reset Your Password</h4>
            <p style="font-size:13px;color:#64748b;margin:0;">Enter and confirm your new password below.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 mb-3" style="font-size:13px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" value="{{ old('email', $email ?? '') }}"
                    class="form-control @error('email') is-invalid @enderror" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label">New Password</label>
                <div style="position:relative;">
                    <input type="password" name="password" id="password"
                        class="form-control @error('password') is-invalid @enderror" placeholder="Min. 8 characters"
                        required>
                    <button type="button" onclick="togglePwd('password','pi')"
                        style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;">
                        <i class="fa fa-eye" id="pi"></i>
                    </button>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Confirm New Password</label>
                <div style="position:relative;">
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                        placeholder="Repeat new password" required>
                    <button type="button" onclick="togglePwd('password_confirmation','pci')"
                        style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;">
                        <i class="fa fa-eye" id="pci"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2" style="font-size:15px;font-weight:600;">
                Reset Password <i class="fa fa-check ms-2"></i>
            </button>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function togglePwd(inputId, iconId) {
            const inp = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            inp.type = inp.type === 'password' ? 'text' : 'password';
            icon.className = inp.type === 'password' ? 'fa fa-eye' : 'fa fa-eye-slash';
        }
    </script>
@endpush
