@extends('layouts.user')
@section('title', 'Attendance Details')
<base href="/public">

@section('content')
  {{-- Main Content --}}
            <div class="container py-4">

                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                    <h3 class="fw-bold text-primary mb-2">
                        🕒 Attendance for {{ $batch->name ?? 'Batch' }} —
                        {{ \Carbon\Carbon::parse($date)->format('d M, Y') }}
                    </h3>
                    <a href="{{ route('admin.attendance.index') }}" class="btn btn-outline-secondary">
                        ← Back to Attendance List
                    </a>
                </div>

                {{-- ===== Batch Info ===== --}}
                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-body row text-center text-md-start">
                        <div class="col-md-4">
                            <strong>Batch Name:</strong> {{ $batch->name ?? '-' }}
                        </div>
                        <div class="col-md-4">
                            <strong>Total Students:</strong> {{ $batch->students->count() ?? 0 }}
                        </div>
                        <div class="col-md-4">
                            <strong>Date:</strong> {{ \Carbon\Carbon::parse($date)->format('d M Y') }}
                        </div>
                    </div>
                </div>

                {{-- ===== Attendance Table ===== --}}
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">📋 Attendance Records</h5>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-striped align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Student ID</th>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Edit</th>

                                </tr>
                            </thead>
                            <tbody>
                                @forelse($batch->students as $index => $student)
                                    @php
                                        $record = $records->firstWhere('student_id', $student->id);
                                    @endphp
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $student->stu_id ?? '-' }}</td>
                                        <td>{{ $student->name ?? '-' }}</td>
                                        <td>
                                            @if ($record && $record->status == 'Present')
                                                <span class="badge bg-success">Present</span>
                                            @elseif($record && $record->status == 'Absent')
                                                <span class="badge bg-danger">Absent</span>
                                            @else
                                                <span class="badge bg-secondary">Not Marked</span>
                                            @endif
                                        </td>
                                        <td>
                                            <select name="students[{{ $student->id }}]" class="form-select">
                                                <option value="Present"
                                                    {{ $record && $record->status == 'Present' ? 'selected' : '' }}>Present
                                                </option>
                                                <option value="Absent"
                                                    {{ $record && $record->status == 'Absent' ? 'selected' : '' }}>Absent
                                                </option>
                                                <option value="Not Marked" {{ !$record ? 'selected' : '' }}>Not Marked
                                                </option>
                                            </select>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-muted text-center">No students found in this batch
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <div class="mt-3 text-end">
                                <button type="submit" class="btn btn-primary">✅ Update Attendance</button>
                            </div>
                        </table>
                    </div>
                </div>

            </div>
@endsection
