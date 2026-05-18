@extends('layouts.admin')
@section('title', 'Students')
@section('page-title', 'Student List')

@section('content')
<div class="max-w-7xl mx-auto p-4 sm:p-6 bg-white shadow rounded-lg">

    <h2 class="text-2xl font-bold mb-6 text-gray-800">Student List</h2>

    <!-- 🔍 Search, Filter & PDF Buttons -->
  <form method="GET" action="{{ route('studentadmits.index') }}" class="mb-4 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-6 gap-3">

    <!-- Search -->
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Name, ID, Phone, Email"
        class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500 text-sm sm:text-base">

    <!-- Course Filter -->
    <select name="course_id" id="courseSelect" class="w-full border rounded p-2 text-sm sm:text-base">
        <option value="">All Department</option>
        @foreach ($coursess as $course)
            <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                {{ $course->name }}
            </option>
        @endforeach
    </select>

    <!-- Batch Filter -->
    <select name="batch_id" id="batchSelect" class="w-full border rounded p-2 text-sm sm:text-base">
        <option value="">Select Batch</option>
    </select>

    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white rounded p-2 text-sm sm:text-base">
        Apply
    </button>

       <!-- PDF Buttons -->
        <div>
            <a href="{{ route('studentadmits.exportPdf', array_merge(request()->all(), ['action' => 'download'])) }}"
                class="w-full block bg-green-600 hover:bg-green-700 text-white rounded px-3 py-2 text-center text-sm sm:text-base">
                Download PDF
            </a>
        </div>
        <div>
            <a href="{{ route('studentadmits.exportPdf', array_merge(request()->all(), ['action' => 'print'])) }}"
                class="w-full block bg-purple-600 hover:bg-purple-700 text-white rounded px-3 py-2 text-center text-sm sm:text-base">
                Print PDF
            </a>
        </div>
</form>


    <!-- Student Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded text-sm sm:text-base">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-2 sm:px-3 py-2 text-left">#</th>
                    <th class="border px-2 sm:px-3 py-2 text-left">Name</th>
                    <th class="border px-2 sm:px-3 py-2 text-left">Student ID</th>
                    <th class="border px-2 sm:px-3 py-2 text-left">Phone</th>
                    <th class="border px-2 sm:px-3 py-2 text-left">Action</th>
                    <th class="border px-2 sm:px-3 py-2 text-left">Fees</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                <tr class="hover:bg-gray-50">
                    <td class="border px-2 sm:px-3 py-2 text-xs sm:text-sm">
                        {{ $loop->iteration + ($students->currentPage() - 1) * $students->perPage() }}
                    </td>
                    <td class="border px-2 sm:px-3 py-2 text-xs sm:text-sm">{{ $student->name }}</td>
                    <td class="border px-2 sm:px-3 py-2 text-xs sm:text-sm">{{ $student->stu_id }}</td>
                    <td class="border px-2 sm:px-3 py-2 text-xs sm:text-sm">{{ $student->phone }}</td>

                    <!-- Action buttons -->
                    <td class="border px-2 sm:px-3 py-2 flex flex-col sm:flex-row gap-2">
                        <a href="{{ route('studentadmits.edit', $student->id) }}"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded text-xs sm:text-sm text-center">Edit</a>

                        <form action="{{ route('studentadmits.destroy', $student->id) }}" method="POST" class="inline-block">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Are you sure?')"
                                class="bg-red-600 hover:bg-red-700 text-white px-2 py-1 rounded text-xs sm:text-sm text-center">Delete</button>
                        </form>

                        <a href="{{ route('studentadmits.singlePdf', ['id' => $student->id, 'action' => 'download']) }}"
                            class="bg-green-600 hover:bg-green-700 text-white px-2 py-1 rounded text-xs sm:text-sm text-center">
                            Download PDF
                        </a>

                        <a href="{{ route('studentadmits.singlePdf', ['id' => $student->id, 'action' => 'print']) }}"
                            class="bg-purple-600 hover:bg-purple-700 text-white px-2 py-1 rounded text-xs sm:text-sm text-center" target="_blank">
                            Print PDF
                        </a>
                    </td>

                    <!-- Fees Button -->
                    <td class="border px-2 sm:px-3 py-2">
                        <a href="{{ route('payments.index', $student->id) }}"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-2 py-1 rounded text-xs sm:text-sm text-center">
                            ফি তালিকা
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-gray-500">No students found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $students->appends(request()->query())->links('pagination::tailwind') }}
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>

<script>
$(document).ready(function() {
    $('#courseSelect').on('change', function() {
        let courseId = $(this).val();
        $('#batchSelect').html('<option value="">Loading...</option>');

        if (courseId) {
            $.ajax({
                url: "{{ url('/admin/get-batches-by-course') }}/" + courseId,
                type: 'GET',
                success: function(data) {
                    $('#batchSelect').empty().append('<option value="">Select Batch</option>');
                    if(data.length > 0){
                        $.each(data, function(key, batch) {
                            $('#batchSelect').append('<option value="' + batch.id + '">' + batch.name + '</option>');
                        });
                    } else {
                        $('#batchSelect').append('<option value="">No batches available</option>');
                    }
                },
                error: function() {
                    $('#batchSelect').html('<option value="">Select Batch</option>');
                }
            });
        } else {
            $('#batchSelect').html('<option value="">Select Batch</option>');
        }
    });

    // Auto-trigger if a course was pre-selected
    let preSelectedCourse = $('#courseSelect').val();
    if(preSelectedCourse){
        $('#courseSelect').trigger('change');
    }
});
</script>

@endsection
