@extends('layouts.user')
<base href="/public">

@section('title', 'Teacher Exam Management')

@section('content')

    <div class="container-fluid py-4">
        <div id="page-content-wrapper" class="flex-grow-1">

            {{-- Navbar --}}
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm fixed-top">
                <div class="container-fluid">
                    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary me-2">← Back</a>
                    <h5 class="mb-0 fw-bold d-none d-md-block"><a href="{{ route('teacher.dashboard') }}">Teacher
                            Dashboard</a></h5>

                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item dropdown me-3">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ $teacher->image ? asset('storage/' . $teacher->image) : asset('assets/images/default-avatar.png') }}"
                                    alt="Profile" class="rounded-circle border me-2"
                                    style="width:35px; height:35px; object-fit:cover;">
                                {{ $teacher->name ?? 'teacher' }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="{{ route('teacher.profile') }}">Profile</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>

            {{-- Header --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4" style="margin-top: 70px;">
                <h3 class="fw-bold text-primary mb-2 mb-md-0">📘 Manage Exams</h3>
                <a href="{{ route('teacher.exams.create') }}" class="btn btn-primary btn-sm">➕ Create New Exam</a>
            </div>

            {{-- Success message --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Exam Table --}}
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center flex-wrap">
                    <h5 class="mb-0">📋 All Exams</h5>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th class="d-none d-sm-table-cell">Batches</th>
                                    <th class="d-none d-md-table-cell">Type</th>
                                    <th class="d-none d-lg-table-cell">Total Marks</th>
                                    <th class="d-none d-lg-table-cell">Fee</th>
                                    <th>Exam Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($exams as $key => $exam)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td class="fw-semibold">{{ $exam->title }}</td>

                                        <td class="d-none d-sm-table-cell">
                                            @php
                                                $batchIds = $exam->batch_ids;

                                                // যদি array হয়, 그대로 নিন, না হলে decode করুন
                                                if (is_string($batchIds)) {
                                                    $batchIdsArray = json_decode($batchIds, true) ?? [];
                                                } elseif (is_array($batchIds)) {
                                                    $batchIdsArray = $batchIds;
                                                } else {
                                                    $batchIdsArray = [];
                                                }

                                                // Batch label logic
                                                if (empty($batchIdsArray)) {
                                                    $batchLabel = 'Public';
                                                } elseif (in_array('private', $batchIdsArray)) {
                                                    $batchLabel = 'Private';
                                                } else {
                                                    $batchLabel = $exam->batchNames
                                                        ? implode(', ', $exam->batchNames)
                                                        : '-';
                                                }
                                            @endphp

                                            {{ $batchLabel }}
                                        </td>


                                        <td class="d-none d-md-table-cell">
                                            <span class="badge bg-info text-dark text-uppercase">{{ $exam->type }}</span>
                                        </td>
                                        <td class="d-none d-lg-table-cell">{{ $exam->total_marks }}</td>
                                        <td class="d-none d-lg-table-cell">{{ $exam->fee }}</td>
                                        <td>{{ \Carbon\Carbon::parse($exam->exam_date)->format('d M Y') }}</td>
                                        <td>
                                            @if ($exam->online)
                                                <span class="badge bg-success">Online</span>
                                            @else
                                                <span class="badge bg-secondary">Offline</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm flex-wrap">
                                                <a href="{{ route('teacher.exams.show', $exam->id) }}"
                                                    class="btn btn-info text-white mb-1">View</a>
                                                <a href="{{ route('teacher.exams.edit', $exam->id) }}"
                                                    class="btn btn-warning text-white mb-1">Edit</a>
                                                {{-- <a href="{{ route('teacher.exams.results', $exam->id) }}" class="btn btn-success text-white mb-1">Results</a> --}}
                                                <a href="{{ route('teacher.exams.attempts', $exam->id) }}"
                                                    class="btn btn-secondary mb-1">Attempts</a>
                                                <form action="{{ route('teacher.exams.destroy', $exam->id) }}"
                                                    method="POST" onsubmit="return confirm('Are you sure?')"
                                                    class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button class="btn btn-danger mb-1">Del</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">No exams found for you yet 😔
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <style>
            @media (max-width: 768px) {
                h3.fw-bold {
                    font-size: 1.2rem;
                }

                .table th,
                .table td {
                    font-size: 13px;
                    padding: 6px 8px;
                    white-space: nowrap;
                }

                .btn-group .btn {
                    font-size: 12px;
                    padding: 3px 6px;
                }

                .table-responsive {
                    overflow-x: auto;
                    -webkit-overflow-scrolling: touch;
                }
            }

            @media (max-width: 480px) {
                .btn-group {
                    display: flex;
                    flex-direction: column;
                    align-items: stretch;
                }

                .btn-group .btn {
                    width: 100%;
                    margin-bottom: 4px;
                }

                .table th:nth-child(1),
                .table td:nth-child(1) {
                    display: none;
                }
            }
        </style>

    @endsection
