@extends('layouts.app')

@section('title', $page->meta_title ?? $page->title)
@section('meta_description', $page->meta_description)

@section('content')

    {{-- Breadcrumb --}}
    <div class="breadcrumb-wrap">
        <div class="container-xl">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">{{ $page->title }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <section class="section-pad">
        <div class="container-xl">
            <div class="row justify-content-center">
                <div class="col-lg-9">

                    <div class="card border-0 shadow-sm" style="border-radius:12px;">
                        <div class="card-body p-4 p-md-5">

                            <h1
                                style="font-size:1.8rem;font-weight:700;color:var(--primary);margin-bottom:28px;padding-bottom:16px;border-bottom:2px solid var(--accent);">
                                {{ $page->title }}
                            </h1>

                            <div class="page-content" style="line-height:1.85;color:#374151;">
                                {!! $page->content !!}
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

@endsection

@push('styles')
    <style>
        .page-content h2 {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary);
            margin: 28px 0 12px;
        }

        .page-content h3 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary);
            margin: 22px 0 10px;
        }

        .page-content p {
            margin-bottom: 14px;
        }

        .page-content ul,
        .page-content ol {
            padding-left: 22px;
            margin-bottom: 14px;
        }

        .page-content li {
            margin-bottom: 6px;
        }

        .page-content table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .page-content table th {
            background: var(--primary);
            color: #fff;
            padding: 10px 12px;
            text-align: left;
        }

        .page-content table td {
            padding: 10px 12px;
            border-bottom: 1px solid var(--border);
        }

        .page-content table tr:hover td {
            background: var(--bg-light);
        }

        .page-content a {
            color: var(--accent);
        }

        .page-content strong {
            font-weight: 600;
        }
    </style>
@endpush
