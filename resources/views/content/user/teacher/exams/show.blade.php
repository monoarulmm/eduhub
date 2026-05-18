@extends('layouts.user')
<base href="/public">

@section('title','Exam-show')

@section('content')

<div class="d-flex" id="wrapper">

    {{-- Sidebar --}}
    <div class="bg-dark border-end text-white" id="sidebar-wrapper">
        <div class="sidebar-heading text-center py-3 border-bottom bg-primary">
            <h5 class="mb-0">🎓 Teacher Panel</h5>
        </div>
        <div class="list-group list-group-flush">
            <a href="{{ route('teacher.dashboard') }}" class="list-group-item list-group-item-action bg-dark text-white">🏠 Dashboard</a>
            <a href="{{ url('/teacher/exams/teacher') }}" class="list-group-item list-group-item-action bg-dark text-white">📝 Exams</a>
            <a href="{{ route('education.index') }}" class="list-group-item list-group-item-action bg-dark text-white">📊 Education</a>
            <a href="{{ route('admin.attendance.create') }}" class="list-group-item list-group-item-action bg-dark text-white">🕒 Attendance</a>
            <a href="{{ route('notices.index') }}" class="list-group-item list-group-item-action bg-dark text-white">📢 Notices</a>
        </div>
    </div>

    {{-- Page Content --}}
    <div id="page-content-wrapper" class="flex-grow-1">

        {{-- Fixed Top Navbar --}}
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm fixed-top">
            <div class="container-fluid">
                <button class="btn btn-outline-primary me-2" id="menu-toggle">☰</button>
                <h5 class="mb-0 fw-bold d-none d-md-block">teacher Dashboard</h5>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown me-3">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ $teacher->image ? asset('storage/'.$teacher->image) : asset('assets/images/default-avatar.png') }}" alt="Profile"
                                 class="rounded-circle border me-2" style="width:35px; height:35px; object-fit:cover;">
                            {{ $teacher->name ?? 'teacher' }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="{{ route('teacher.profile') }}">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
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
    <div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary mb-3 mb-md-0">📘 Exam Details: {{ $exam->title }}</h3>
        <a href="{{ route('teacher.exams.index') }}" class="btn btn-outline-secondary">
            ⬅️ Back to Exams
        </a>
    </div>

    {{-- Exam Info Card --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">📝 Exam Information</h5>
        </div>
        <div class="card-body">
            <div class="row gy-3">
                <div class="col-sm-6 col-lg-4">
                    <strong>Course:</strong> {{ $exam->course->name ?? 'N/A' }}
                </div>
                <div class="col-sm-6 col-lg-4">
                    <strong>Batch:</strong> {{ $exam->batch->name ?? 'N/A' }}
                </div>
                <div class="col-sm-6 col-lg-4">
                    <strong>Type:</strong>
                    <span class="badge bg-info text-dark">{{ ucfirst($exam->type) }}</span>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <strong>Total Marks:</strong>
                    <span class="badge bg-success">{{ $exam->total_marks }}</span>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <strong>Date:</strong> {{ \Carbon\Carbon::parse($exam->exam_date)->format('d M Y') }}
                </div>
                <div class="col-sm-6 col-lg-4">
                    <strong>Mode:</strong>
                    @if($exam->online)
                        <span class="badge bg-success">Online</span>
                    @else
                        <span class="badge bg-secondary">Offline</span>
                    @endif
                </div>
                <div class="col-12">
                    <strong>Instructions:</strong>
                    <p class="mt-2">{{ $exam->instructions ?? 'No special instructions.' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Questions List --}}
    <div class="card shadow-sm border-0 mb-5">
        <div class="card-header bg-warning">
            <h5 class="mb-0 text-dark">🧩 Exam Questions</h5>
        </div>
        <div class="card-body p-0">
            @if($exam->questions->isEmpty())
                <p class="text-muted text-center py-4 m-0">No questions added yet 😅</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-warning">
                            <tr>
                                <th>#</th>
                                <th>Question</th>
                                <th>Type</th>
                                <th>Marks</th>
                                <th>Time</th>
                                <th>Correct Answer</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($exam->questions as $index => $question)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $question->question }}</td>
                                    <td>
                                        @if($question->type == 'mcq')
                                            <span class="badge bg-info text-dark">MCQ</span>
                                        @else
                                            <span class="badge bg-secondary">Written</span>
                                        @endif
                                    </td>
                                    <td>{{ $question->marks }}</td>
                                    <td>{{ $question->time }}</td>
                                    <td>{{ $question->correct_answer ?? 'N/A' }}</td>
                                    <td class="text-center">
                                        <form action="{{ route('teacher.exams.deleteQuestion', [$exam->id, $question->id]) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Are you sure to delete this question?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @if($question->options)
                                    <tr>
                                        <td></td>
                                        <td colspan="6">
                                            <ul class="list-group list-group-flush small">
                                                @foreach(json_decode($question->options, true) as $option)
                                                    <li class="list-group-item">{{ $option }}</li>
                                                @endforeach
                                            </ul>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- Add Question Form --}}
    <div class="card shadow-sm border-0 mb-5">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">➕ Add New Question</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('teacher.exams.addQuestion', $exam->id) }}" method="POST">
                @csrf
                <div class="row gy-3">
                    <div class="col-12">
                        <label class="form-label fw-bold">Question</label>
                        <textarea name="question" class="form-control" rows="2" placeholder="Enter question text..." required></textarea>
                    </div>

                    <div class="col-sm-6">
                        <label class="form-label fw-bold">Question Type</label>
                        <select name="type" id="questionType" class="form-select" required>
                            <option value="mcq">MCQ</option>
                            <option value="written">Written</option>
                        </select>
                    </div>

                    <div class="col-sm-6">
                        <label class="form-label fw-bold">Marks</label>
                        <input type="number" step="0.1" name="marks" class="form-control" placeholder="e.g. 5 or 1.5" required>
                    </div>

                    <div class="col-sm-6">
                        <label class="form-label fw-bold">Time (minutes)</label>
                        <input type="number" step="0.1" min="0.1" name="time" class="form-control" placeholder="e.g. 1.5 or 5" required>
                        <small class="text-muted">Duration in minutes</small>
                    </div>

                    {{-- MCQ Options --}}
                    <div class="col-12" id="optionsContainer">
                        <label class="form-label fw-bold">Options (for MCQ)</label>
                        <div id="optionList">
                            <input type="text" name="options[]" class="form-control mb-2" placeholder="Option 1">
                            <input type="text" name="options[]" class="form-control mb-2" placeholder="Option 2">
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="addOptionBtn">➕ Add Option</button>
                    </div>

                    <div class="col-12" id="answerContainer">
                        <label class="form-label fw-bold">Correct Answer</label>
                        <input type="text" name="correct_answer" class="form-control" placeholder="Enter correct answer">
                    </div>
                </div>

                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-plus-circle"></i> Add Question
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Simple JS for dynamic MCQ options --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const addOptionBtn = document.getElementById('addOptionBtn');
    const optionList = document.getElementById('optionList');
    const questionType = document.getElementById('questionType');
    const optionsContainer = document.getElementById('optionsContainer');

    addOptionBtn.addEventListener('click', function() {
        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'options[]';
        input.classList.add('form-control', 'mb-2');
        input.placeholder = `Option ${optionList.children.length + 1}`;
        optionList.appendChild(input);
    });

    questionType.addEventListener('change', function() {
        optionsContainer.style.display = this.value === 'written' ? 'none' : 'block';
    });
});
</script>
    </div>
</div>



@endsection
