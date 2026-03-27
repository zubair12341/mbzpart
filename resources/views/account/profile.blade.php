@extends('layouts.app')
@section('title', 'Profile')
@section('content')
    <div class="breadcrumb-wrap">
        <div class="container-xl">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('account.dashboard') }}">Account</a></li>
                <li class="breadcrumb-item active">Profile</li>
            </ol>
        </div>
    </div>
    <div class="container-xl" style="padding-top:32px;padding-bottom:56px;">
        <div class="row g-4">
            <div class="col-lg-3">@include('partials.account-nav')</div>
            <div class="col-lg-9">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible mb-4" style="font-size:13px;">
                        {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                    <div style="padding:16px 20px;border-bottom:1px solid var(--border);">
                        <h5 style="margin:0;font-weight:700;font-size:1rem;"><i
                                class="fa fa-user me-2 text-accent"></i>Personal Information</h5>
                    </div>
                    <div style="padding:24px;">
                        <form method="POST" action="{{ route('account.profile.update') }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label">First Name</label><input type="text"
                                        name="first_name" value="{{ old('first_name', $user->first_name) }}"
                                        class="form-control" required></div>
                                <div class="col-md-6"><label class="form-label">Last Name</label><input type="text"
                                        name="last_name" value="{{ old('last_name', $user->last_name) }}"
                                        class="form-control" required></div>
                                <div class="col-md-6"><label class="form-label">Email Address</label><input type="email"
                                        name="email" value="{{ old('email', $user->email) }}" class="form-control"
                                        required></div>
                                <div class="col-md-6"><label class="form-label">Phone Number</label><input type="tel"
                                        name="phone" value="{{ old('phone', $user->phone) }}" class="form-control"></div>
                                <div class="col-12"><button type="submit" class="btn btn-primary px-4">Save
                                        Changes</button></div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Addresses --}}
                <div class="card border-0 shadow-sm" style="border-radius:12px;">
                    <div
                        style="padding:16px 20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
                        <h5 style="margin:0;font-weight:700;font-size:1rem;"><i
                                class="fa fa-map-marker-alt me-2 text-accent"></i>Saved Addresses</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                            data-bs-target="#addAddressModal">
                            <i class="fa fa-plus me-1"></i>Add Address
                        </button>
                    </div>
                    <div style="padding:20px;">
                        @forelse($addresses as $addr)
                            <div
                                style="border:1px solid var(--border);border-radius:8px;padding:14px;margin-bottom:12px;position:relative;">
                                @if ($addr->is_default)
                                    <span
                                        style="position:absolute;top:10px;right:10px;background:var(--accent);color:#fff;font-size:10px;font-weight:700;padding:2px 8px;border-radius:4px;">Default</span>
                                @endif
                                <div style="font-weight:600;font-size:13px;">{{ $addr->full_name }}</div>
                                <div style="font-size:13px;color:var(--text-muted);line-height:1.6;">
                                    {{ $addr->address_line1 }}, {{ $addr->city }}, {{ $addr->state }}
                                    {{ $addr->zip_code }}, {{ $addr->country }}
                                </div>
                            </div>
                        @empty
                            <p class="text-muted" style="font-size:13px;">No saved addresses yet.</p>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Add Address Modal --}}
    <div class="modal fade" id="addAddressModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Address</h5><button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('account.address.save') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-6"><label class="form-label">First Name</label><input type="text"
                                    name="first_name" class="form-control" required></div>
                            <div class="col-6"><label class="form-label">Last Name</label><input type="text"
                                    name="last_name" class="form-control" required></div>
                            <div class="col-12"><label class="form-label">Address Line 1</label><input type="text"
                                    name="address_line1" class="form-control" required></div>
                            <div class="col-12"><label class="form-label">Address Line 2</label><input type="text"
                                    name="address_line2" class="form-control"></div>
                            <div class="col-5"><label class="form-label">City</label><input type="text"
                                    name="city" class="form-control" required></div>
                            <div class="col-3"><label class="form-label">State</label><input type="text"
                                    name="state" class="form-control"></div>
                            <div class="col-4"><label class="form-label">ZIP</label><input type="text"
                                    name="zip_code" class="form-control" required></div>
                            <div class="col-12"><label class="form-label">Country</label><input type="text"
                                    name="country" class="form-control" value="United States" required></div>
                            <div class="col-12">
                                <label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;">
                                    <input type="checkbox" name="is_default" value="1" class="form-check-input"
                                        style="margin:0;">
                                    Set as default address
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm">Save Address</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
