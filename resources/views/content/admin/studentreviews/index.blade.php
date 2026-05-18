@extends('layouts.admin')

@section('title', 'Success Story')
@section('page-title', 'Student Success')

@section('content')

{{-- ✅ Success Toast --}}
@if(session('success'))
    <div id="toast-success"
         class="fixed top-6 right-6 bg-green-500 text-white px-5 py-3 rounded-lg flex items-center shadow-lg z-50 animate-fade-in">
        <span class="font-medium">{{ session('success') }}</span>
        <button class="text-xl ml-4 font-bold" onclick="document.getElementById('toast-success').remove()">×</button>
    </div>
@endif

<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        {{-- ✅ Add New Student Review --}}
        <div class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14l4-4h12a2 2 0 002-2V5a2 2 0 00-2-2z"/>
                    </svg>
                    Add New Student Review
                </h2>
            </div>

            <form action="{{ route('studentreviews.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700 dark:text-gray-300">Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" placeholder="Student Name"
                               class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700 dark:text-gray-300">Course <span class="text-red-500">*</span></label>
                        <select name="course" id="courseSelect"
                                class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                            <option value="">Select Course</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700 dark:text-gray-300">Batch <span class="text-red-500">*</span></label>
                        <select name="batch_id" id="batchSelect"
                                class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                            <option value="">Select Batch</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700 dark:text-gray-300">Image</label>
                        <input type="file" name="image"
                               class="w-full border-gray-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1 text-gray-700 dark:text-gray-300">Short Description</label>
                    <textarea name="title" rows="4"
                              class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                              placeholder="Write a few lines about the student's success..." required></textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg transition shadow">
                        💾 Save Review
                    </button>
                </div>
            </form>
        </div>

        {{-- ✅ Student Review List --}}
        <div class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">📋 Student Reviews</h2>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm border border-gray-200 dark:border-gray-700 rounded-lg">
                    <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase text-xs">
                        <tr>
                            <th class="px-3 py-2 text-left border">#</th>
                            <th class="px-3 py-2 text-left border">Name</th>
                            <th class="px-3 py-2 text-left border">Description</th>
                            <th class="px-3 py-2 text-left border">Batch</th>
                            <th class="px-3 py-2 text-left border">Course</th>
                            <th class="px-3 py-2 text-left border">Image</th>
                            <th class="px-3 py-2 text-center border">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($studentreviews as $review)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <td class="border px-3 py-2">{{ $review->id }}</td>
                                <td class="border px-3 py-2 font-medium">{{ $review->name }}</td>
                                <td class="border px-3 py-2 text-gray-600 dark:text-gray-300">{{ Str::limit($review->title, 80) }}</td>
                                <td class="border px-3 py-2">{{ optional($review->batch)->name ?? 'N/A' }}</td>
                                <td class="border px-3 py-2">{{ $review->course}}</td>
                                <td class="border px-3 py-2 text-center">
                                    @if($review->image)
                                        <img src="{{ asset('storage/'.$review->image) }}" class="w-14 h-14 object-cover rounded-lg mx-auto shadow">
                                    @else
                                        <span class="text-gray-400 italic">N/A</span>
                                    @endif
                                </td>
                                <td class="border px-3 py-2 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('studentreviews.edit', $review) }}"
                                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-xs transition shadow">
                                           ✏️ Edit
                                        </a>

                                        <form action="{{ route('studentreviews.destroy', $review) }}" method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this review?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs transition shadow">
                                                🗑️ Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-6 text-gray-500 dark:text-gray-400">No reviews found 😅</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">
                {{ $studentreviews->links('pagination::tailwind') }}
            </div>
        </div>

    </div>
</div>

{{-- ✅ AJAX: Dynamic Batch Load --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#courseSelect').on('change', function () {
        const courseId = $(this).val();
        const batchSelect = $('#batchSelect');
        batchSelect.html('<option value="">Loading...</option>');

        if (courseId) {
            $.ajax({
                url: "{{ url('/admin/get-batches-by-course') }}/" + courseId,
                type: 'GET',
                success: function (data) {
                    batchSelect.empty().append('<option value="">Select Batch</option>');
                    $.each(data, function (key, batch) {
                        batchSelect.append('<option value="' + batch.id + '">' + batch.name + '</option>');
                    });
                },
                error: function () {
                    batchSelect.html('<option value="">Error loading</option>');
                }
            });
        } else {
            batchSelect.html('<option value="">Select Batch</option>');
        }
    });
</script>

{{-- ✅ Toast Animation --}}
<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
    animation: fade-in 0.4s ease-out;
}
</style>
@endsection
