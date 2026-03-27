@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
    <div style="background:#fff;border-radius:12px;box-shadow:0 4px 24px rgba(0,0,0,.08);padding:36px 32px;">

        <div style="text-align:center;margin-bottom:24px;">
            <div
                style="width:56px;height:56px;background:#fdf3dc;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                <i class="fa fa-key" style="font-size:1.4rem;color:#c8960c;"></i>
            </div>
            <h4 style="font-weight:700;color:#1a1a2e;margin-bottom:6px;font-size:1.2rem;">Forgot Your Password?</h4>
            <p style="font-size:13px;color:#64748b;margin:0;">
                Enter your email and we'll send you a reset link.
            </p>
        </div>

        @if (session('success'))
            <div class="alert alert-success py-3 text-center mb-3" style="font-size:13px;">
                <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2 mb-3" style="font-size:13px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-4">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control"
                    placeholder="you@example.com" required autofocus>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2" style="font-size:15px;font-weight:600;">
                Send Reset Link <i class="fa fa-paper-plane ms-2"></i>
            </button>
        </form>

        <div style="text-align:center;margin-top:20px;">
            <a href="{{ route('login') }}" style="font-size:13px;color:#c8960c;font-weight:500;">
                <i class="fa fa-arrow-left me-1"></i> Back to Sign In
            </a>
        </div>
    </div>
@endsection
