@extends('layouts.user')
<base href="/public">
@section('title', 'Student Dashboard')

@section('content')

    <div class="d-flex" id="wrapper">

        {{-- Sidebar --}}
        <div class="bg-dark border-end text-white" id="sidebar-wrapper">
            <div class="sidebar-heading text-center py-3 border-bottom bg-primary">
                <h5 class="mb-0">🎓 Student Panel</h5>
            </div>
            <div class="list-group list-group-flush">
                <a href="{{ route('student.dashboard') }}"
                    class="list-group-item list-group-item-action bg-dark text-white">🏠 Dashboard</a>
                <a href="{{ route('student.result.index') }}"
                    class="list-group-item list-group-item-action bg-dark text-white">📊 Results</a>
                <a href="{{ route('student.class.index') }}"
                    class="list-group-item list-group-item-action bg-dark text-white">📊 My-Online Live Class</a>
                <a href="{{ route('student.attendance.index') }}"
                    class="list-group-item list-group-item-action bg-dark text-white">🕒 Attendance</a>
                <a href="{{ route('student.notices.index') }}"
                    class="list-group-item list-group-item-action bg-dark text-white">📢 Notices</a>
            </div>
        </div>

        {{-- Page Content --}}
        <div id="page-content-wrapper" class="flex-grow-1">

            {{-- Fixed Top Navbar --}}
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm fixed-top">
                <div class="container-fluid">
                    <button class="btn btn-outline-primary me-2" id="menu-toggle">☰</button>
                    <h5 class="mb-0 fw-bold d-none d-md-block">Student Dashboard</h5>

                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item dropdown me-3">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ $student->image ? asset('storage/' . $student->image) : asset('images/profile.jpg') }}"
                                    class="rounded-circle border me-2" style="width:35px; height:35px; object-fit:cover;">
                                {{ $student->name ?? 'Student' }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="{{ route('student.profile') }}">Profile</a></li>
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


            {{-- Main Content --}}
            <div class="container-fluid py-4" style="margin-top: 70px;">

                {{-- Student Info --}}
                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-body d-flex flex-column flex-md-row align-items-center justify-content-between">
                        <div>
                            <h4 class="mb-0 text-primary">{{ $student->name ?? '-' }}</h4>
                            <p class="mb-0"><strong>Student ID:</strong> {{ $student->stu_id ?? '-' }}</p>
                            <p class="mb-0"><strong>Batch:</strong> {{ $myBatch->name ?? '-' }}</p>
                            <p class="mb-0">
                                <strong>Courses:</strong> {{ $myCourses->pluck('name')->filter()->join(', ') ?: '-' }}
                            </p>
                        </div>

                        <img src="{{ $student->image ? asset('storage/' . $student->image) : asset('images/profile.jpg') }}"
                            class="rounded-circle border mt-3 mt-md-0" style="width:70px;height:70px;object-fit:cover;">
                    </div>
                </div>

                {{-- Summary Cards --}}
                <div class="row g-3 mb-4 text-center">
                    @php
                        $summary = [
                            ['title' => 'Course Access', 'value' => $myCourses->count(), 'color' => 'primary'],
                            ['title' => 'Batch Access', 'value' => $myBatch->count(), 'color' => 'warning text-dark'],
                            ['title' => 'Total Exam', 'value' => $exams->count(), 'color' => 'info'],
                            [
                                'title' => 'Total Attendance',
                                'value' => $attendances->count(),
                                'color' => 'warning text-dark',
                            ],
                        ];
                    @endphp

                    @foreach ($summary as $item)
                        <div class="col-6 col-md-3">
                            <div
                                class="card shadow-sm border-0 bg-{{ Str::before($item['color'], ' ') }} text-white h-100">
                                <div class="card-body">
                                    <h6 class="fw-semibold text-capitalize">{{ $item['title'] }}</h6>
                                    <h3
                                        class="fw-bold mb-0 {{ Str::contains($item['color'], 'text-dark') ? 'text-dark' : '' }}">
                                        {{ $item['value'] }}
                                    </h3>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>



                {{-- Exam Exams --}}
                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">📊 Exam All-Online</h5>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-striped align-middle text-center">
                            <thead class="table-primary">
                                <tr>
                                    <th>Title</th>

                                    <th>Total Marks</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($exams as $exam)
                                    <tr>
                                        <td>{{ $exam->title ?? '-' }}</td>

                                        <td>{{ $exam->total_marks ?? '-' }}</td>
                                        <td>{{ $exam->exam_date ? \Carbon\Carbon::parse($exam->exam_date)->format('d M Y') : '-' }}
                                        </td>
                                        <td>
                                            <a href="{{ route('student.exam.take', $exam->id) }}"
                                                class="btn btn-sm btn-primary">Take Exam</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No exams found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>


                {{-- offline exam --}}
                {{-- Exam Exams --}}
                {{-- <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">📊 Exam All-Offline</h5>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-striped align-middle text-center">
                            <thead class="table-primary">
                                <tr>
                                    <th>Title</th>

                                    <th>Total Marks</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($offlineExams as $exam)
                                    <tr>
                                        <td>{{ $exam->title ?? '-' }}</td>

                                        <td>{{ $exam->total_marks ?? '-' }}</td>
                                        <td>{{ $exam->exam_date ? \Carbon\Carbon::parse($exam->exam_date)->format('d M Y') : '-' }}
                                        </td>
                                        <td>
                                            <a href="{{ route('student.exam.take', $exam->id) }}"
                                                class="btn btn-sm btn-primary">Take Exam</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No exams found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div> --}}

                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">📊 Offline Academic Exams</h5>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-striped align-middle text-center">
                            <thead class="table-primary">
                                <tr>
                                    <th>Title</th>
                                    <th>Total Marks</th>
                                    <th>Exam Fee</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($offlineExams as $exam) {{-- এখানে $exam ডিফাইন হচ্ছে --}}
                                    <tr>
                                        <td>{{ $exam->title ?? '-' }}</td>
                                        <td>{{ $exam->total_marks ?? '-' }}</td>
                                        <td>{{ $exam->fee ?? '-' }}</td>
                                        <td>
                                            {{ $exam->exam_date ? \Carbon\Carbon::parse($exam->exam_date)->format('d M Y') : '-' }}
                                        </td>
                                        @php
                                            // এই স্টুডেন্টের মেইন এনরোলমেন্ট রেকর্ডটি একবার খুঁজে নেওয়া
                                            $mainEnrollment = \App\Models\GuestExam::where(
                                                'admit_code',
                                                Auth::user()->student_id,
                                            )->first();

                                            // বর্তমান লুপের এক্সামটি এই রেকর্ডের ভেতর আছে কি না চেক করা
                                            $isAlreadyInThisExam =
                                                $mainEnrollment &&
                                                in_array((string) $exam->id, $mainEnrollment->exam_ids);
                                        @endphp

                                        <td class="d-flex justify-content-center gap-2">
                                            @if ($isAlreadyInThisExam)
                                                {{-- যদি এই নির্দিষ্ট পরীক্ষা পেইড হয় অথবা ফি ০ হয় --}}
                                                @if ($mainEnrollment->status == 'paid' || $exam->fee == 0)
                                                    <a href="{{ route('student.admit.pdf', ['code' => $mainEnrollment->admit_code]) }}"
                                                        class="btn btn-sm btn-success">
                                                        <i class="fas fa-download"></i> Admit Card
                                                    </a>
                                                @else
                                                    <a href="{{ route('student.payment', ['id' => $mainEnrollment->id]) }}"
                                                        class="btn btn-sm btn-warning">
                                                        <i class="fas fa-money-bill"></i> Pay Fee
                                                    </a>
                                                @endif
                                            @else
                                                {{-- নতুন কোনো পরীক্ষায় এনরোল করার জন্য --}}
                                                <form action="{{ route('student.offline.enroll') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="exam_id" value="{{ $exam->id }}">
                                                    <button type="submit" class="btn btn-sm btn-primary">
                                                        Add to Admit Card
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No offline exams found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection
