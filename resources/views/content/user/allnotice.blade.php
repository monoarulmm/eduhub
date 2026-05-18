@extends('layouts.user') {{-- আপনার দেওয়া layout --}}

@section('title', 'All Notices')
<base href="/public">

@section('content')
    @include('content.user.section.header')

    <div class="container mt-4 pt-4">

        <h3 class="mb-4">All Notices</h3>



        <!-- Notices Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>File</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notices as $notice)
                        <tr>
                            <td>
                                <a href="{{ route('notices.show', $notice) }}" class="text-decoration-none text-primary">
                                    {{ $notice->title }}
                                </a>
                            </td>
                            <td>{{ ucfirst($notice->type) }}</td>
                            <td>{{ $notice->created_at->format('d M, Y') }}</td>
                            <td>
                                @if ($notice->file_path)
                                    <a href="{{ route('notices.download', $notice) }}" class="btn btn-sm btn-outline-primary">
                                        Download
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No notices found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-3">
            {{ $notices->links('pagination::bootstrap-5') }}
        </div>

    </div>




    <!-- Optional CSS for better responsive spacing -->
    <style>
        /* Mobile adjustments */
        @media(max-width: 576px) {
            table thead {
                font-size: 0.85rem;
            }

            table td {
                font-size: 0.85rem;
                word-break: break-word;
            }

            .btn {
                font-size: 0.75rem;
                padding: 0.25rem 0.5rem;
            }

            .container h3 {
                font-size: 1.25rem;
            }

            form.d-flex input {
                margin-bottom: 0.5rem;
            }
        }

        /* Tablet adjustments */
        @media(min-width: 577px) and (max-width: 992px) {
            table td {
                font-size: 0.9rem;
            }
        }
    </style>
@endsection
