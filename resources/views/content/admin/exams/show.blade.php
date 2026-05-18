@extends('layouts.user')
@section('title', 'Exam Details')
<base href="/public">

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary mb-0">📘 Exam Details: {{ $exam->title }}</h3>
        <a href="{{ route('exams.index') }}" class="btn btn-outline-secondary">
            ⬅️ Back to Exams
        </a>
    </div>

    {{-- Exam Info --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">📝 Exam Information</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <strong>Course:</strong> {{ $exam->course->name ?? 'N/A' }}
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Batch:</strong> {{ $exam->batch->name ?? 'N/A' }}
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Type:</strong> <span class="badge bg-info text-dark">{{ ucfirst($exam->type) }}</span>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Total Marks:</strong> <span class="badge bg-success">{{ $exam->total_marks }}</span>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Date:</strong> {{ \Carbon\Carbon::parse($exam->exam_date)->format('d M Y') }}
                </div>
                <div class="col-md-6 mb-3">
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
        <div class="card-body">
            @if($exam->questions->isEmpty())
                <p class="text-muted text-center py-3">No questions added yet 😅</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-warning">
                            <tr>
                                <th>#</th>
                                <th>Question</th>
                                <th>Type</th>
                                <th>Marks</th>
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
                                    <td>{{ $question->correct_answer ?? 'N/A' }}</td>
                                    <td>
                                        <form action="{{ route('exams.deleteQuestion', [$exam->id, $question->id]) }}" 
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

                                {{-- Show MCQ options --}}
                                @if($question->options)
                                    <tr>
                                        <td></td>
                                        <td colspan="5">
                                            <ul class="list-group small">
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
            <form action="{{ route('exams.addQuestion', $exam->id) }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">Question</label>
                        <textarea name="question" class="form-control" rows="2" placeholder="Enter question text..." required></textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Question Type</label>
                        <select name="type" id="questionType" class="form-select" required>
                            <option value="mcq">MCQ</option>
                            <option value="written">Written</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Marks</label>
                        <input type="number" name="marks" class="form-control" placeholder="e.g. 5" required>
                    </div>

                    {{-- MCQ Options (hidden for written type) --}}
                    <div class="col-md-12 mb-3" id="optionsContainer">
                        <label class="form-label fw-bold">Options (for MCQ)</label>
                        <div id="optionList">
                            <input type="text" name="options[]" class="form-control mb-2" placeholder="Option 1">
                            <input type="text" name="options[]" class="form-control mb-2" placeholder="Option 2">
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="addOptionBtn">➕ Add Option</button>
                    </div>

                    <div class="col-md-12 mb-3" id="answerContainer">
                        <label class="form-label fw-bold">Correct Answer</label>
                        <input type="text" name="correct_answer" class="form-control" placeholder="Enter correct answer">
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Add Question
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

{{-- Dynamic JS for MCQ options --}}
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
        if (this.value === 'written') {
            optionsContainer.style.display = 'none';
        } else {
            optionsContainer.style.display = 'block';
        }
    });
});
</script>
@endsection
