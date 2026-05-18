@extends('layouts.user')
<base href="/public">

@section('title', 'Teacher Dashboard')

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

        {{-- Navbar --}}
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm fixed-top">
            <div class="container-fluid">
                <button class="btn btn-outline-primary me-2" id="menu-toggle">☰</button>
                <h5 class="mb-0 fw-bold d-none d-md-block">Teacher Dashboard</h5>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown me-3">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ $teacher->image ? asset('storage/' . $teacher->image) : asset('assets/images/default-avatar.png') }}"
                                 alt="Profile" class="rounded-circle border me-2"
                                 style="width:35px; height:35px; object-fit:cover;">
                            {{ $teacher->name ?? 'Teacher' }}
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
<div class="container py-5" style="margin-top: 70px;">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-header bg-gradient-primary text-white py-3 px-4 d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0"><i class="bi bi-check2-square me-2"></i>Mark Attendance</h4>
            <a href="{{ url()->previous() }}" class="btn btn-light btn-sm fw-semibold shadow-sm">
                <i class="bi bi-arrow-left-circle me-1"></i> Back
            </a>
        </div>

        <div class="card-body bg-light p-4">

            {{-- ✅ Success Message --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- ⚙️ Attendance Form --}}
            <form action="{{ route('attendance.store') }}" method="POST" class="needs-validation" novalidate>
                @csrf

                {{-- 🧩 Batch Select --}}
                <div class="form-group mb-4">
                    <label for="batch_id" class="form-label fw-semibold text-primary">Select Batch</label>
                    <select id="batch_id" name="batch_id" class="form-control shadow-sm" required>
                        <option value="">Select Batch</option>
                        @foreach ($batches as $batch)
                            <option value="{{ $batch->id }}">{{ $batch->name }} ({{ $batch->course->name ?? 'N/A' }})</option>
                        @endforeach
                    </select>
                </div>

                {{-- 📅 Date --}}
                <div class="form-group mb-4">
                    <label class="form-label fw-semibold text-primary">Select Date</label>
                    <input type="date" name="date" class="form-control shadow-sm" value="{{ date('Y-m-d') }}" required>
                </div>

                {{-- 👥 Students --}}
                <div id="students-list" class="mt-4">
                    <div class="text-muted text-center border rounded-3 py-5 bg-white shadow-sm">
                        <i class="bi bi-people fs-2 d-block mb-2 text-secondary"></i>
                        <span class="fw-medium">Select a batch to load students</span>
                    </div>
                </div>

                {{-- 💾 Submit --}}
                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-success px-4 py-2 fw-semibold shadow-sm">
                        <i class="bi bi-save2 me-2"></i>Save Attendance
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- 🔁 JavaScript --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {

    $('#batch_id').on('change', function () {
        let batchId = $(this).val();

        if (!batchId) {
            $('#students-list').html(`
                <div class="text-muted text-center border rounded-3 py-5 bg-white shadow-sm">
                    <i class="bi bi-people fs-2 d-block mb-2 text-secondary"></i>
                    <span class="fw-medium">Select a batch to load students</span>
                </div>
            `);
            return;
        }

        let url = "{{ route('attendance.students', ['batch' => ':batch']) }}".replace(':batch', batchId);

        fetch(url)
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    let html = `
                        <div class="table-responsive mt-3">
                            <table class="table table-bordered table-hover align-middle bg-white shadow-sm rounded-3">
                                <thead class="table-primary text-center">
                                    <tr>
                                        <th class="w-75">Student</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;
                    data.data.forEach(student => {
                        html += `
                            <tr>
                                <td class="fw-semibold ps-3">${student.name}</td>
                                <td class="text-center">
                                    <select name="students[${student.id}]" class="form-select form-select-sm w-auto d-inline-block">
                                        <option value="Present">✅ Present</option>
                                        <option value="Absent">❌ Absent</option>
                                    </select>
                                </td>
                            </tr>
                        `;
                    });
                    html += `</tbody></table></div>`;
                    $('#students-list').html(html);
                } else {
                    // ⚠️ Error or Empty
                    $('#students-list').html(`
                        <div class="alert alert-warning shadow-sm">
                            <i class="bi bi-exclamation-triangle me-2"></i>${data.message}
                        </div>
                    `);
                }
            })
            .catch(err => {
                console.error('Student Load Error:', err);
                $('#students-list').html(`
                    <div class="alert alert-danger shadow-sm">
                        <i class="bi bi-exclamation-triangle me-2"></i>Error loading students. Please try again.
                    </div>
                `);
            });
    });

});
</script>

    </div>
</div>
@endsection
