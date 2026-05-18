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

            <div class="container mt-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $exam->title }}</h4>
                            <p class="mb-0">{{ $exam->instructions }}</p>
                            <small>
                                {{-- Course: {{ $exam->course->name ?? '-' }} | --}}
                                Date: {{ \Carbon\Carbon::parse($exam->exam_date)->format('d M Y') }}
                            </small>
                        </div>
                        <span id="timer" class="fw-bold text-warning"></span>
                    </div>

                    <div class="card-body">
                        <div id="exam-container">

                            @if ($questions->isNotEmpty())
                                <form id="studentExamForm" action="{{ route('student.exam.submit', $exam->id) }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf

                                    {{-- ✅ Questions --}}
                                    @foreach ($questions as $index => $q)
                                        <div class="mb-4 p-3 border rounded question" data-time="{{ $q->time ?? 1 }}">
                                            <p><strong>Q{{ $index + 1 }}:</strong> {{ $q->question }}</p>

                                            @if ($q->type === 'mcq')
                                                @php $options = json_decode($q->options, true) ?? []; @endphp
                                                @foreach ($options as $opt)
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio"
                                                            name="answers[{{ $q->id }}][text]"
                                                            value="{{ $opt }}"
                                                            id="q{{ $q->id }}_{{ $loop->index }}" required>
                                                        <label class="form-check-label"
                                                            for="q{{ $q->id }}_{{ $loop->index }}">
                                                            {{ $opt }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            @else
                                                <textarea name="answers[{{ $q->id }}][text]" class="form-control mb-2" rows="3"
                                                    placeholder="Write your answer here..."></textarea>

                                                <input type="file" name="answers[{{ $q->id }}][images][]"
                                                    class="form-control" multiple accept="image/*">
                                            @endif
                                        </div>
                                    @endforeach

                                    <button type="submit" class="btn btn-success mt-3">Submit Exam</button>
                                </form>
                            @else
                                <div class="p-3 text-center text-muted border rounded">
                                    <strong>No Questions Found</strong>
                                    <p>এখনো কোনো প্রশ্ন আপলোড করা হয়নি।</p>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const examId = "{{ $exam->id }}";
                    const storageKey = `exam_${examId}_end_time`;
                    const container = document.getElementById("exam-container");
                    const timerEl = document.getElementById("timer");

                    // Calculate total exam time (sum of all question times)
                    let totalMinutes = 0;
                    document.querySelectorAll('.question').forEach(q => {
                        const t = parseInt(q.dataset.time);
                        totalMinutes += (!isNaN(t) && t > 0) ? t : 1;
                    });

                    if (totalMinutes <= 0) return;

                    let endTime = localStorage.getItem(storageKey);
                    if (!endTime) {
                        endTime = Date.now() + (totalMinutes * 60 * 1000);
                        localStorage.setItem(storageKey, endTime);
                    } else {
                        endTime = parseInt(endTime);
                    }

                    const checkExpired = () => {
                        if (Date.now() >= endTime) {
                            container.innerHTML = `
                <div class="text-center text-danger py-5">
                    <h4>⏰ Exam Time Expired</h4>
                    <p>এই পরীক্ষার জন্য আপনার নির্ধারিত সময় শেষ হয়ে গেছে। সিস্টেমটি স্বয়ংক্রিয়ভাবে আপনার উত্তর জমা দিয়েছে।</p>
                </div>`;
                            localStorage.removeItem(storageKey);
                            return true;
                        }
                        return false;
                    };

                    if (checkExpired()) return;

                    const countdown = setInterval(() => {
                        const remaining = Math.floor((endTime - Date.now()) / 1000);
                        if (remaining <= 0) {
                            clearInterval(countdown);
                            localStorage.removeItem(storageKey);
                            Swal.fire({
                                icon: 'info',
                                title: 'Time is Up!',
                                html: '<p>Your allocated time for this exam has ended.<br>The system is now submitting your answers automatically.</p>',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                showConfirmButton: true,
                            }).then(() => {
                                document.getElementById("studentExamForm").submit();
                            });
                        } else {
                            const m = Math.floor(remaining / 60);
                            const s = remaining % 60;
                            timerEl.textContent = `${m}m ${s < 10 ? '0' : ''}${s}s`;
                        }
                    }, 1000);
                });
            </script>
        </div>
    </div>

@endsection
