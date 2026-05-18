@extends('layouts.user')
<base href="/public">

@section('content')

    <div class="container py-4">
        {{-- Page Content --}}
        <div id="page-content-wrapper" class="flex-grow-1">

            {{-- Fixed Top Navbar --}}
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm fixed-top">
                <div class="container-fluid">
                    <!-- Back Button -->
                    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary me-2">
                        ← Back
                    </a>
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
            <div
                class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-2">
                <h3 class="fw-bold text-primary mb-0">
                    🧠 Exam Attempts: {{ $exam->title }}
                </h3>
                <a href="{{ route('teacher.exams.index') }}" class="btn btn-outline-secondary">
                    ⬅️ Back to Exams
                </a>
            </div>

            {{-- Exam Info --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3 col-6">
                            <h6 class="text-muted mb-1">Course</h6>
                            <p class="mb-0 fw-semibold">{{ $exam->course->name ?? '-' }}</p>
                        </div>
                        <div class="col-md-3 col-6">
                            <h6 class="text-muted mb-1">Batch</h6>
                            <p class="mb-0 fw-semibold">{{ $exam->batch->name ?? '-' }}</p>
                        </div>
                        <div class="col-md-3 col-6">
                            <h6 class="text-muted mb-1">Date</h6>
                            <p class="mb-0 fw-semibold">{{ \Carbon\Carbon::parse($exam->exam_date)->format('d M Y') }}</p>
                        </div>
                        <div class="col-md-3 col-6">
                            <h6 class="text-muted mb-1">Total Marks</h6>
                            <p class="mb-0 fw-semibold">{{ $exam->total_marks }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Attempts Table --}}
            <div class="card shadow-sm border-0">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">👩‍🎓 Student / Guest Attempts</h5>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead class="table-secondary text-nowrap">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>ID / Email</th>
                                <th>Status</th>
                                <th>Written-Mark</th>
                                <th>Started At</th>
                                <th>Finished At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attempts as $index => $attempt)
                                @php
                                    $started = $attempt->started_at
                                        ? \Carbon\Carbon::parse($attempt->started_at)
                                        : null;
                                    $finished = $attempt->finished_at
                                        ? \Carbon\Carbon::parse($attempt->finished_at)
                                        : null;

                                    if ($finished) {
                                        $status = 'completed';
                                    } elseif ($started) {
                                        $status = 'in_progress';
                                    } else {
                                        $status = 'not_started';
                                    }
                                @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        {{ $attempt->student->name ?? ($attempt->guest_name ?? '-') }}
                                    </td>
                                    <td>
                                        {{ $attempt->student->stu_id ?? ($attempt->guest_email ?? '-') }}
                                    </td>
                                    <td>
                                        @if ($status == 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @elseif ($status == 'in_progress')
                                            <span class="badge bg-warning text-dark">In Progress</span>
                                        @else
                                            <span class="badge bg-danger">Not Started</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($attempt->marks_obtained !== null)
                                            <span class="badge bg-primary">{{ $attempt->marks_obtained }}</span>
                                        @else
                                            <span class="text-muted">--</span>
                                        @endif
                                    </td>
                                    <td>{{ $started ? $started->format('d M Y, h:i A') : '-' }}</td>
                                    <td>{{ $finished ? $finished->format('d M Y, h:i A') : '-' }}</td>
                                    <td class="text-nowrap">
                                        @if ($status === 'completed')
                                            @php
                                                $hasWritten = $attempt->answers()->where('is_correct', null)->exists();
                                            @endphp

                                            @if ($hasWritten)
                                                <a href="{{ route('teacher.exams.gradeWritten', $attempt->id) }}"
                                                    class="btn btn-warning btn-sm mb-1">
                                                    ✏️ Mark Written
                                                </a>
                                            @endif

                                            <form action="{{ route('teacher.exams.generateResults', $exam->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    🏆 Publish Results
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted">--</span>
                                        @endif

                                        <a href="javascript:void(0);" class="btn btn-danger btn-sm mb-1"
                                            onclick="if(confirm('Are you sure to delete this attempt?')) { document.getElementById('delete-attempt-{{ $attempt->id }}').submit(); }">
                                            🗑️ Delete
                                        </a>

                                        <form id="delete-attempt-{{ $attempt->id }}"
                                            action="{{ route('teacher.exams.deleteAttempt', $attempt->id) }}"
                                            method="POST" style="display:none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-3">
                                        No attempts yet 😅
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    @endsection
