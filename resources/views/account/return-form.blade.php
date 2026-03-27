@extends('layouts.app')
@section('title', 'Request Return')
@section('content')
    <div class="breadcrumb-wrap">
        <div class="container-xl">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('account.orders') }}">Orders</a></li>
                <li class="breadcrumb-item active">Return Request</li>
            </ol>
        </div>
    </div>
    <div class="container-xl" style="padding-top:32px;padding-bottom:56px;">
        <div class="row g-4">
            <div class="col-lg-3">@include('partials.account-nav')</div>
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm" style="border-radius:12px;">
                    <div style="padding:16px 20px;border-bottom:1px solid var(--border);">
                        <h5 style="margin:0;font-weight:700;font-size:1rem;"><i
                                class="fa fa-undo me-2 text-accent"></i>Request Return — {{ $order->order_number }}</h5>
                    </div>
                    <div style="padding:24px;">
                        <form method="POST" action="{{ route('account.return.submit') }}">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}">

                            <div class="mb-4">
                                <label class="form-label">Select Item to Return</label>
                                @foreach ($order->items as $item)
                                    <label
                                        style="display:flex;align-items:center;gap:12px;padding:12px;border:1.5px solid var(--border);border-radius:8px;margin-bottom:8px;cursor:pointer;">
                                        <input type="radio" name="order_item_id" value="{{ $item->id }}"
                                            style="accent-color:var(--accent);" required>
                                        <div>
                                            <div style="font-weight:600;font-size:13px;">{{ $item->part_name }}</div>
                                            <div style="font-size:12px;color:var(--text-muted);">Qty: {{ $item->quantity }}
                                                · ${{ number_format($item->subtotal, 2) }}</div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Reason for Return <span class="text-danger">*</span></label>
                                <select name="reason" class="form-select" required>
                                    <option value="">Select a reason...</option>
                                    <option value="wrong_part">Wrong Part Received</option>
                                    <option value="defective">Defective / Damaged</option>
                                    <option value="not_as_described">Not as Described</option>
                                    <option value="no_longer_needed">No Longer Needed</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Additional Details</label>
                                <textarea name="description" rows="4" class="form-control" placeholder="Please describe the issue in detail..."></textarea>
                            </div>

                            <div
                                style="background:var(--bg-light);border-radius:8px;padding:14px;font-size:13px;color:var(--text-muted);margin-bottom:20px;">
                                <i class="fa fa-info-circle me-2 text-accent"></i>
                                Returns are accepted within 30 days of delivery. Items must be in original, unused
                                condition.
                                We will review your request within 1–2 business days and send instructions.
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">Submit Return Request</button>
                                <a href="{{ route('account.orders') }}" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
