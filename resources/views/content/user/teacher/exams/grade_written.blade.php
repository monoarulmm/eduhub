@extends('layouts.user')
<base href="/public">

@section('title','Grade Written')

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
                            <img src="{{ $teacher->image ? asset('storage/'.$teacher->image) : asset('assets/images/default-avatar.png') }}"
     alt="Profile"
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
      <div class="container py-4">

    <!-- Header -->
    <div class="alert alert-warning rounded-3 mb-4">
        <h4 class="alert-heading">✏️ Grade Written Answers</h4>
        <p><strong>Student:</strong> {{ $attempt->student->name ?? $attempt->guest_name ?? 'Guest' }}</p>
        <p><strong>Exam:</strong> {{ $attempt->exam->title }}</p>
    </div>

    <!-- Body -->
    <div class="card mb-4">
        <div class="card-body">
            @if($writtenAnswers->count() == 0)
                <p class="text-center text-muted py-5">No written questions for this attempt.</p>
            @else
                <form action="{{ route('teacher.exams.gradeWrittenSubmit', $attempt->id) }}" method="POST">
                    @csrf

                    @foreach($writtenAnswers as $index => $answer)
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Q{{ $index + 1 }}: {{ $answer->question->question }}</h5>
                            <p><strong>Answer:</strong> {{ $answer->answer ?? '—' }}</p>

                            {{-- Images --}}
                            @php
                                $images = $answer->images ? json_decode($answer->images, true) : [];
                            @endphp
                            @if(!empty($images))
                                <div class="row g-2 mb-3">
                                    @foreach($images as $img)
                                        <div class="col-6 col-sm-4 col-md-3">
                                            <img src="{{ asset('storage/' . $img) }}" 
                                                 alt="Answer Image"
                                                 class="img-fluid rounded shadow cursor-pointer"
                                                 data-bs-toggle="modal"
                                                 data-bs-target="#imageModal"
                                                 data-img="{{ asset('storage/' . $img) }}">
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label"><strong>Marks Awarded (Max: {{ $answer->question->marks }})</strong></label>
                                <input type="number"
                                       name="marks[{{ $answer->id }}]"
                                       step="0.1"
                                       max="{{ $answer->question->marks }}"
                                       value="{{ $answer->marks_awarded ?? 0 }}"
                                       required
                                       class="form-control">
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <div class="text-end">
                        <button type="submit" class="btn btn-success">
                            💾 Save Marks
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>

<!-- Bootstrap Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-body p-0 position-relative">
        <button type="button" class="btn-close position-absolute top-0 end-0 m-2" data-bs-dismiss="modal" aria-label="Close"></button>
        <img id="modalImage" src="" class="img-fluid w-100" alt="Answer Image">
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var imageModal = document.getElementById('imageModal');
    var modalImage = document.getElementById('modalImage');

    imageModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var imgSrc = button.getAttribute('data-img');
        modalImage.src = imgSrc;
    });
});
</script>
    </div>
</div>



@endsection
