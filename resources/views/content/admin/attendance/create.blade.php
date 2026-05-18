@extends('layouts.user')
@section('title', 'Mark Attendance')
<base href="/public">

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-header bg-gradient-primary text-white py-3 px-4 d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0">
                <i class="bi bi-check2-square me-2"></i>Mark Attendance
            </h4>

            {{-- 🔙 Back Button --}}
            <a href="{{ url()->previous() }}" class="btn btn-light btn-sm fw-semibold shadow-sm">
                <i class="bi bi-arrow-left-circle me-1"></i> Back
            </a>
        </div>

        <div class="card-body bg-light p-4">

            {{-- ✅ Success Message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- ⚙️ Attendance Form --}}
            <form action="{{ route('attendance.store') }}" method="POST" class="needs-validation" novalidate>
                @csrf

                {{-- 🧩 Batch Select --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold text-primary">Select Batch</label>
                    <select name="batch_id" id="batch-select" class="form-select shadow-sm" required>
                        <option value="">-- Select Batch --</option>
                        @foreach($batches as $batch)
                            <option value="{{ $batch->id }}">{{ $batch->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- 📅 Date --}}
                <div class="mb-4">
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

{{-- 🔁 JavaScript for AJAX Load --}}
<script>
document.getElementById('batch-select').addEventListener('change', function() {
    let batchId = this.value;

    if (!batchId) {
        document.getElementById('students-list').innerHTML = `
            <div class="text-muted text-center border rounded-3 py-5 bg-white shadow-sm">
                <i class="bi bi-people fs-2 d-block mb-2 text-secondary"></i>
                <span class="fw-medium">Select a batch to load students</span>
            </div>`;
        return;
    }

    let url = "{{ route('attendance.students', ['batch' => ':batch']) }}".replace(':batch', batchId);

    fetch(url)
        .then(res => res.json())
        .then(data => {
            let html = '';
            if (data.status === 'success') {
                html = `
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
                        </tr>`;
                });
                html += `</tbody></table></div>`;
            } else {
                html = `<div class="alert alert-warning shadow-sm">${data.message}</div>`;
            }

            document.getElementById('students-list').innerHTML = html;
        })
        .catch(error => {
            document.getElementById('students-list').innerHTML = `
                <div class="alert alert-danger shadow-sm">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Error loading students. Please try again.
                </div>`;
            console.error('Error:', error);
        });
});
</script>
@endsection
