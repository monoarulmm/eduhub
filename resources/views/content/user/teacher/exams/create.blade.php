@extends('layouts.user')
<base href="/public">

@section('title', 'create-exam')

@section('content')

    <div class="d-flex" id="wrapper">

        {{-- Sidebar --}}
        <div class="bg-dark border-end text-white" id="sidebar-wrapper">
            <div class="sidebar-heading text-center py-3 border-bottom bg-primary">
                <h5 class="mb-0">🎓 Teacher Panel</h5>
            </div>
            <div class="list-group list-group-flush">
                <a href="{{ route('teacher.dashboard') }}"
                    class="list-group-item list-group-item-action bg-dark text-white">🏠 Dashboard</a>
                <a href="{{ url('/teacher/exams/teacher') }}"
                    class="list-group-item list-group-item-action bg-dark text-white">📝 Exams</a>
                <a href="{{ route('education.index') }}"
                    class="list-group-item list-group-item-action bg-dark text-white">📊 Education</a>
                <a href="{{ route('admin.attendance.create') }}"
                    class="list-group-item list-group-item-action bg-dark text-white">🕒 Attendance</a>
                <a href="{{ route('notices.index') }}" class="list-group-item list-group-item-action bg-dark text-white">📢
                    Notices</a>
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
            {{-- Main Content --}}
            <div class="container py-4">
                <h3 class="fw-bold text-primary mb-4">📝 Create New Exam</h3>

                {{-- Errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('teacher.exams.store') }}">
                    @csrf
                    <div class="row">
                        {{-- Exam Title --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Exam Title</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                        </div>
                        <label class="form-label fw-semibold">Batch</label>
                        <select name="batch_ids[]" class="form-select" multiple>
                            {{-- Placeholder --}}
                            <option value="" disabled>🌐 Select Batch (leave empty for Public)</option>

                            {{-- Public option --}}
                            {{-- <option value="" {{ in_array('public', old('batch_ids', [])) ? 'selected' : '' }}>
                                🌐 Public (Visible to Everyone)
                            </option> --}}

                            {{-- Private option --}}
                            <option value="private" {{ in_array('private', old('batch_ids', [])) ? 'selected' : '' }}>
                                🔒 Private (Hidden from All)
                            </option>

                            {{-- Teacher batches --}}
                            @foreach ($batches as $batch)
                                <option value="{{ $batch->id }}"
                                    {{ in_array($batch->id, old('batch_ids', [])) ? 'selected' : '' }}>
                                    {{ $batch->name }}
                                </option>
                            @endforeach
                        </select>

                        <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple batches.</small>


                        {{-- Exam Type --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Exam Type</label>
                            <select name="type" class="form-select" required>
                                <option value="weekly" {{ old('type') == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                <option value="monthly" {{ old('type') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                <option value="special" {{ old('type') == 'special' ? 'selected' : '' }}>Special</option>
                            </select>
                        </div>

                        {{-- Total Marks --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Total Marks</label>
                            <input type="number" name="total_marks" class="form-control" value="{{ old('total_marks') }}"
                                min="1" required>
                        </div>

                        {{-- Exam Date --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Exam Date</label>
                            <input type="date" name="exam_date" class="form-control" value="{{ old('exam_date') }}"
                                required>
                        </div>

                        {{-- Instructions --}}
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-semibold">Instructions</label>
                            <textarea name="instructions" class="form-control" rows="3">{{ old('instructions') }}</textarea>
                        </div>

                        {{-- Exam Mode --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Exam Mode</label>
                            <select name="online" id="exam_mode" class="form-select" required>
                                <option value="1" {{ old('online') == '1' ? 'selected' : '' }}>Online</option>
                                <option value="0" {{ old('online') == '0' ? 'selected' : '' }}>Offline</option>
                            </select>
                        </div>

                        {{-- Fee --}}
                        <div class="col-md-6 mb-3" id="fee_section">
                            <label class="form-label fw-semibold">Exam Fee (Tk)</label>
                            <input type="number" name="fee" class="form-control" value="{{ old('fee', 0) }}"
                                min="0" step="0.01">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">✅ Save Exam</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


@endsection
