@extends('layouts.app')
@section('title', 'Change Password')
@section('content')
    <div class="breadcrumb-wrap">
        <div class="container-xl">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('account.dashboard') }}">Account</a></li>
                <li class="breadcrumb-item active">Change Password</li>
            </ol>
        </div>
    </div>
    <div class="container-xl" style="padding-top:32px;padding-bottom:56px;">
        <div class="row g-4">
            <div class="col-lg-3">@include('partials.account-nav')</div>
            <div class="col-lg-9">
                @if (session('success'))
                    <div class="alert alert-success mb-4" style="font-size:13px;">{{ session('success') }}</div>
                @endif
                <div class="card border-0 shadow-sm" style="border-radius:12px;">
                    <div style="padding:16px 20px;border-bottom:1px solid var(--border);">
                        <h5 style="margin:0;font-weight:700;font-size:1rem;"><i
                                class="fa fa-lock me-2 text-accent"></i>Change Password</h5>
                    </div>
                    <div style="padding:24px;max-width:440px;">
                        <form method="POST" action="{{ route('account.password.update') }}">
                            @csrf
                            <div class="mb-3"><label class="form-label">Current Password</label><input type="password"
                                    name="current_password"
                                    class="form-control @error('current_password') is-invalid @enderror" required>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3"><label class="form-label">New Password</label><input type="password"
                                    name="password" class="form-control @error('password') is-invalid @enderror" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4"><label class="form-label">Confirm New Password</label><input type="password"
                                    name="password_confirmation" class="form-control" required></div>
                            <button type="submit" class="btn btn-primary px-4">Update Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
