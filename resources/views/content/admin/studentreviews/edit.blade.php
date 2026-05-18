@extends('layouts.admin')

@section('title', 'Edit Student Review')
@section('page-title', 'Edit Review')

@section('content')

<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 shadow rounded-lg p-6 mt-6">

    <h2 class="text-xl font-bold mb-4">Edit Student Review</h2>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('studentreviews.update', $studentreview->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block font-medium mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name', $studentreview->name) }}"
                       class="w-full border rounded p-2" required>
            </div>

            <div>
                <label for="title" class="block font-medium mb-1">Short DEsc</label>
                <input type="text" name="title" value="{{ old('title', $studentreview->title) }}"
                       class="w-full border rounded p-2" required>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="course" class="block font-medium mb-1">Course</label>
                <select name="course" id="courseSelect" class="w-full border rounded p-2" required>
                    <option value="">Select Course</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}"
                            {{ $studentreview->courseRelation && $studentreview->courseRelation->id == $course->id ? 'selected' : '' }}>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="batch_id" class="block font-medium mb-1">Batch</label>
                <select name="batch_id" id="batchSelect" class="w-full border rounded p-2" required>
                    <option value="">Select Batch</option>
                    @foreach ($batches as $batch)
                        <option value="{{ $batch->id }}"
                            {{ $studentreview->batch_id == $batch->id ? 'selected' : '' }}>
                            {{ $batch->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="image" class="block font-medium mb-1">Image</label>
            <input type="file" name="image" class="w-full border rounded p-2 mb-2">

            @if ($studentreview->image)
                <img src="{{ asset('storage/'.$studentreview->image) }}" alt="Current Image"
                     class="w-24 h-24 object-cover rounded">
            @endif
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">
                Update
            </button>
        </div>
    </form>

</div>

<!-- ✅ jQuery Ajax for Course → Batch -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#courseSelect').on('change', function () {
        let courseId = $(this).val();
        $('#batchSelect').html('<option value="">Loading...</option>');

        if (courseId) {
            $.ajax({
                url: "{{ url('/admin/get-batches-by-course') }}/" + courseId,
                type: 'GET',
                success: function (data) {
                    $('#batchSelect').empty().append('<option value="">Select Batch</option>');
                    $.each(data, function (key, batch) {
                        $('#batchSelect').append('<option value="' + batch.id + '">' + batch.name + '</option>');
                    });
                }
            });
        } else {
            $('#batchSelect').html('<option value="">Select Batch</option>');
        }
    });
</script>

@endsection
