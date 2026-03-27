@extends('layouts.app')

@section('title', 'Contact Us')
@section('meta_description', 'Get in touch with MB Parts Store. We\'re here to help with parts, orders, and fitment
    questions.')

@section('content')

    {{-- Breadcrumb --}}
    <div class="breadcrumb-wrap">
        <div class="container-xl">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Contact Us</li>
            </ol>
        </div>
    </div>

    <section class="section-pad">
        <div class="container-xl">

            <div class="row g-5">

                {{-- Contact Form --}}
                <div class="col-lg-7">
                    <h2 class="section-title">Get In Touch</h2>
                    <p class="text-muted mt-2 mb-4">Have a question about a part, an order, or fitment? We typically respond
                        within 1–2 business days.</p>

                    @if (session('success'))
                        <div class="alert alert-success">
                            <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.send') }}">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Your Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{ old('name', auth()->user()?->full_name) }}"
                                    class="form-control @error('name') is-invalid @enderror" placeholder="John Smith"
                                    required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}"
                                    class="form-control @error('email') is-invalid @enderror" placeholder="you@example.com"
                                    required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number <span class="text-muted"
                                        style="font-weight:400;">(optional)</span></label>
                                <input type="tel" name="phone" value="{{ old('phone') }}" class="form-control"
                                    placeholder="555-0100">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Subject</label>
                                <select name="subject" class="form-select">
                                    <option value="">Select a topic...</option>
                                    @foreach (['Order Status & Tracking', 'Part Fitment Question', 'Return Request', 'Wrong Part Received', 'Technical Support', 'General Inquiry'] as $opt)
                                        <option value="{{ $opt }}" {{ old('subject') === $opt ? 'selected' : '' }}>
                                            {{ $opt }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Message <span class="text-danger">*</span></label>
                                <textarea name="message" rows="6" class="form-control @error('message') is-invalid @enderror"
                                    placeholder="Please include your order number, part number, or vehicle information if relevant..." required>{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary px-5 py-2">
                                    <i class="fa fa-paper-plane me-2"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Contact Info --}}
                <div class="col-lg-5">
                    <h2 class="section-title">Contact Information</h2>
                    <p class="text-muted mt-2 mb-4">Reach us through any of the channels below.</p>

                    @foreach ([['icon' => 'fa-phone', 'label' => 'Phone', 'value' => config('site.phone', '1-800-MB-PARTS'), 'sub' => 'Mon–Fri 8:00 AM – 6:00 PM EST'], ['icon' => 'fa-envelope', 'label' => 'Email', 'value' => config('site.email', 'support@mbparts.com'), 'sub' => 'We respond within 1–2 business days'], ['icon' => 'fa-map-marker-alt', 'label' => 'Address', 'value' => '123 Parts Avenue', 'sub' => 'Auto City, CA 90210, USA']] as $info)
                        <div
                            style="display:flex;gap:16px;padding:18px;border:1px solid var(--border);border-radius:10px;margin-bottom:14px;">
                            <div
                                style="width:44px;height:44px;background:var(--accent-light);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="fa {{ $info['icon'] }}" style="color:var(--accent);"></i>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);font-weight:600;">
                                    {{ $info['label'] }}</div>
                                <div style="font-weight:600;color:var(--text-dark);margin-top:2px;">{{ $info['value'] }}
                                </div>
                                <div style="font-size:12px;color:var(--text-muted);">{{ $info['sub'] }}</div>
                            </div>
                        </div>
                    @endforeach

                    {{-- Order Status box --}}
                    <div style="background:var(--primary);border-radius:12px;padding:24px;margin-top:24px;color:#fff;">
                        <div style="font-size:1rem;font-weight:700;margin-bottom:8px;">
                            <i class="fa fa-box me-2" style="color:var(--accent);"></i>Track Your Order
                        </div>
                        <p style="font-size:13px;color:rgba(255,255,255,.7);margin-bottom:16px;">
                            Check your order status anytime — no login required.
                        </p>
                        <a href="{{ route('order.track') }}" class="btn btn-accent btn-sm px-4">
                            Track Order <i class="fa fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
