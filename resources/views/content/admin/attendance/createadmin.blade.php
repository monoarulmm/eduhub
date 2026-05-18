@extends('layouts.admin')

@section('title','Mark Attendance')

@section('content')
<div class="bg-white shadow rounded-lg p-6">

    @if(session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif

    <form action="{{ route('attendance.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="form-label fw-bold">Select Batch</label>
            <select name="batch_id" class="form-select" id="batch-select" required>
                <option value="">-- Select Batch --</option>
                @foreach($batches as $batch)
                    <option value="{{ $batch->id }}">{{ $batch->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Date</label>
            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
        </div>

        <div id="students-list" class="mt-4">
            <div class="text-muted text-center border rounded py-3 bg-light">
                Select a batch to load students
            </div>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Save Attendance</button>
    </form>
</div>

<script>
document.getElementById('batch-select').addEventListener('change', function() {
    let batchId = this.value;

    if(!batchId){
        document.getElementById('students-list').innerHTML = 
            '<div class="text-muted text-center border rounded py-3 bg-light">Select a batch to load students</div>';
        return;
    }

    // route generate
    let url = "{{ route('attendance.students', ['batch' => ':batch']) }}".replace(':batch', batchId);

    fetch(url)
        .then(res => res.json())
        .then(data => {
            let html = '';
            if (data.status === 'success') {
                html = `
                    <table class="table table-bordered table-hover w-100 mb-4">
                        <thead class="table-light">
                            <tr>
                                <th>Student</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                `;
                data.data.forEach(student => {
                    html += `
                        <tr>
                            <td>${student.name}</td>
                            <td>
                                <select name="students[${student.id}]" class="form-select form-select-sm">
                                    <option value="Present">Present</option>
                                    <option value="Absent">Absent</option>
                                </select>
                            </td>
                        </tr>
                    `;
                });
                html += `</tbody></table>`;
            } else {
                html = `<div class="alert alert-warning">${data.message}</div>`;
            }
            document.getElementById('students-list').innerHTML = html;
        })
        .catch(error => {
            document.getElementById('students-list').innerHTML =
                `<div class="alert alert-danger">Error loading students. Please try again.</div>`;
            console.error('Error:', error);
        });
});
</script>
@endsection
