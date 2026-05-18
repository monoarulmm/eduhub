@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">

    <!-- Success Message -->
    @if(session('success'))
        <div id="toast-success"
             class="fixed top-4 right-4 bg-green-500 text-white px-4 py-3 rounded shadow-lg flex items-center z-50">
            <span>{{ session('success') }}</span>
            <button class="ml-4 text-xl" onclick="document.getElementById('toast-success').remove()">×</button>
        </div>
    @endif

    <!-- Page Title -->
    <h1 class="text-2xl md:text-3xl font-bold mb-6 text-center md:text-left">Edit Course</h1>

    <!-- Edit Course Form -->
    <div class="bg-white shadow rounded p-6">
        <form action="{{ route('courses.update', $course->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1 font-semibold">Course Name</label>
                <input type="text" name="name" value="{{ old('name', $course->name) }}" 
                    class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-300" required>
            </div>

            <div>
                <label class="block mb-1 font-semibold">Course Duration</label>
                <input type="text" name="length" value="{{ old('length', $course->length) }}" 
                    class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-300" required>
            </div>

            <!-- Description with Quill -->
            <div>
                <label class="block mb-1 font-semibold">Course Description</label>
                <textarea id="description" name="description" class="hidden">{!! old('description', $course->description) !!}</textarea>
           
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 font-semibold">Category</label>
                    <select name="category" class="w-full border rounded p-2 focus:ring focus:ring-blue-300">
                        <option value="">Select category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->name }}" {{ $course->category == $category->name ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Instructor</label>
                    <select name="member_id" class="w-full border rounded p-2 focus:ring focus:ring-blue-300" required>
                        <option value="">Select Staff/Instructor</option>
                        @foreach ($members as $member)
                            <option value="{{ $member->id }}" {{ $course->member_id == $member->id ? 'selected' : '' }}>
                                {{ $member->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">
                <div>
                    <label class="block mb-1 font-semibold">Lesson</label>
                    <input type="number" name="lesson" value="{{ old('lesson', $course->lesson) }}" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block mb-1 font-semibold">Class</label>
                    <input type="text" name="class" value="{{ old('class', $course->class) }}" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block mb-1 font-semibold">Practice Sheet</label>
                    <input type="text" name="practice_sheet" value="{{ old('practice_sheet', $course->practice_sheet) }}" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <!-- Current Image -->
            @if($course->image)
                <div class="mt-4">
                    <label class="block mb-1 font-semibold">Current Image</label>
                    <img src="{{ asset('storage/' . $course->image) }}" alt="Course Image" class="h-32 w-auto rounded shadow">
                </div>
            @endif

            <!-- Upload New Image -->
            <div class="mt-4">
                <label class="block mb-1 font-semibold">Change Course Image</label>
                <input type="file" name="image" class="w-full border rounded px-3 py-2">
            </div>

            <div class="flex flex-col sm:flex-row gap-3 mt-6">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Update Course
                </button>
                <a href="{{ route('courses.index') }}" class="bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400 text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>

</div>

<!-- CKEditor 5 (no API key needed) -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/classic/ckeditor.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        ClassicEditor
            .create(document.querySelector('textarea[name="description"]'), {
                toolbar: [
                    'heading', '|', 
                    'bold', 'italic', 'underline', 'link', 
                    'bulletedList', 'numberedList', 'blockQuote', 
                    '|', 'insertTable', 'undo', 'redo'
                ],
                heading: {
                    options: [
                        { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                        { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                        { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' }
                    ]
                }
            })
            .catch(error => {
                console.error(error);
            });
    });
</script>
@endsection
