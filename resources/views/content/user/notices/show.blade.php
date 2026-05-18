@extends('layouts.user')
<base href="/public">

@section('content')
    @include('content.user.section.header')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb bg-transparent p-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Notice Details</li>
                    </ol>
                </nav>

                <div class="card shadow-sm border-0 rounded-lg overflow-hidden">
                    <div class="card-header bg-white border-bottom py-4 px-4">
                        <div class="d-md-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge bg-primary mb-2">Official Notice</span>
                                <h2 class="fw-bold text-dark mb-1">{{ $notice->title }}</h2>
                                <p class="text-muted small mb-0">
                                    <i class="bi bi-calendar-event me-1"></i> Published on:
                                    {{ $notice->created_at->format('d M, Y') }}
                                </p>
                            </div>
                            <div class="mt-3 mt-md-0">
                                @if ($notice->file_path)
                                    <a href="{{ route('notices.download', $notice) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        Download
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0 bg-light">
                        @if ($notice->description)
                            <div class="p-4 bg-white border-bottom">
                                <h5 class="fw-bold">Description:</h5>
                                <div class="text-secondary">
                                    {!! $notice->description !!}
                                </div>
                            </div>
                        @endif

                        <div class="notice-viewer p-3">
                            @if ($notice->file_path)
                                <div class="ratio ratio-16x9 shadow-sm rounded" style="min-height: 600px;">
                                    <iframe src="{{ asset('storage/' . $notice->file_path) }}#toolbar=0" title="Notice PDF"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="bi bi-file-earmark-pdf text-muted display-1"></i>
                                    <p class="mt-3 text-muted">Sorry, no PDF file is available for this notice.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="card-footer bg-white py-3 text-center">
                        <small class="text-muted italic">
                            If you have any trouble viewing the PDF, please use the download button above.
                        </small>
                    </div>
                </div>

                <div class="mt-5">
                    <h4 class="fw-bold mb-4">Recent Notices</h4>
                    <div class="list-group shadow-sm">
                        @foreach ($recentNotices as $recent)
                            <a href="{{ route('notice.show', $recent->id) }}"
                                class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                                <span><i class="bi bi-megaphone me-2 text-primary"></i> {{ $recent->title }}</span>
                                <small class="text-muted">{{ $recent->created_at->diffForHumans() }}</small>
                            </a>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        .notice-viewer {
            background: #f8f9fa;
        }

        .card-header {
            border-top: 4px solid #0d6efd;
            /* একটি প্রফেশনাল ব্লু টপ বর্ডার */
        }

        .breadcrumb-item+.breadcrumb-item::before {
            content: "›";
            font-size: 1.2rem;
            vertical-align: middle;
        }
    </style>
@endsection
