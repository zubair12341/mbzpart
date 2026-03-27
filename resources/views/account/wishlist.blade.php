@extends('layouts.app')
@section('title', 'My Wishlist')
@section('content')
    <div class="breadcrumb-wrap">
        <div class="container-xl">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('account.dashboard') }}">Account</a></li>
                <li class="breadcrumb-item active">Wishlist</li>
            </ol>
        </div>
    </div>
    <div class="container-xl" style="padding-top:32px;padding-bottom:56px;">
        <div class="row g-4">
            <div class="col-lg-3">@include('partials.account-nav')</div>
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm" style="border-radius:12px;overflow:hidden;">
                    <div style="padding:16px 20px;border-bottom:1px solid var(--border);">
                        <h5 style="margin:0;font-weight:700;font-size:1rem;"><i class="fa fa-heart me-2 text-accent"></i>My
                            Wishlist ({{ $items->total() }})</h5>
                    </div>
                    @if ($items->isNotEmpty())
                        <div style="padding:20px;">
                            <div class="row g-3">
                                @foreach ($items as $part)
                                    <div class="col-6 col-md-4">
                                        @include('partials.part-card', [
                                            'part' => $part,
                                            'showFitBadge' => false,
                                        ])
                                    </div>
                                @endforeach
                            </div>
                            <div class="d-flex justify-content-center mt-4">{{ $items->links() }}</div>
                        </div>
                    @else
                        <div style="text-align:center;padding:60px 24px;color:var(--text-muted);">
                            <i class="fa fa-heart"
                                style="font-size:3rem;margin-bottom:12px;display:block;color:var(--border);"></i>
                            <h5>Your wishlist is empty</h5>
                            <a href="{{ route('catalog.index') }}" class="btn btn-primary mt-2">Browse Parts</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
