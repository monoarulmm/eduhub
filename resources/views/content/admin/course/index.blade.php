@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-3 sm:px-4 py-4 sm:py-6">

    <!-- ✅ Toast Messages -->
    @if(session('success'))
        <div id="toast-success"
             class="fixed top-4 right-4 bg-green-500 text-white px-4 py-3 rounded shadow-lg flex items-center z-50">
            <span>{{ session('success') }}</span>
            <button class="ml-3 text-lg font-bold" onclick="document.getElementById('toast-success').remove()">×</button>
        </div>
    @endif

    @if(session('error'))
        <div id="toast-error"
             class="fixed top-4 right-4 bg-red-500 text-white px-4 py-3 rounded shadow-lg flex items-center z-50">
            <span>{{ session('error') }}</span>
            <button class="ml-3 text-lg font-bold" onclick="document.getElementById('toast-error').remove()">×</button>
        </div>
    @endif

    <!-- ✅ Header (Compact Style) -->
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-2 sm:gap-0">
        <div class="text-lg sm:text-xl font-semibold text-gray-800">Courses Management</div>
        <a href="#add-course" class="bg-blue-600 text-white text-sm px-4 py-2 rounded hover:bg-blue-700 transition">
            + Add Course
        </a>
    </div>

    <!-- ✅ Add Course Form -->
    <div id="add-course" class="bg-white shadow rounded-lg p-4 sm:p-6 mb-8">
        <h2 class="text-lg sm:text-xl font-semibold mb-4">Add New Course</h2>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-3 py-2 rounded mb-4 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block mb-1 font-medium">Course Name</label>
                <input type="text" name="name"
                       class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-300"
                       value="{{ old('name') }}" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Course Duration</label>
                <input type="text" name="length"
                       class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-300"
                       value="{{ old('length') }}" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Description</label>
                <textarea id="description" name="description"
                          class="hidden">{{ old('description', isset($course) ? $course->description : '') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 font-medium">Category</label>
                    <select name="category" class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-300">
                        <option value="">Select Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->name }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block mb-1 font-medium">Instructor</label>
                    <select name="member_id" class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-300" required>
                        <option value="">Select Instructor</option>
                        @foreach ($members as $member)
                            <option value="{{ $member->id }}">{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block mb-1 font-medium">Lesson</label>
                    <input type="number" name="lesson" class="w-full border rounded px-3 py-2" value="{{ old('lesson') }}">
                </div>
                <div>
                    <label class="block mb-1 font-medium">Class</label>
                    <input type="text" name="class" class="w-full border rounded px-3 py-2" value="{{ old('class') }}">
                </div>
                <div>
                    <label class="block mb-1 font-medium">Practice Sheet</label>
                    <input type="text" name="practice_sheet" class="w-full border rounded px-3 py-2" value="{{ old('practice_sheet') }}">
                </div>
            </div>

            <div>
                <label class="block mb-1 font-medium">Course Image</label>
                <input type="file" name="image" class="w-full border rounded px-3 py-2">
            </div>

            <button type="submit"
                    class="w-full sm:w-auto bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700 transition">
                Save Course
            </button>
        </form>
    </div>

<!-- ✅ Courses Grid -->
<div class="bg-white shadow rounded-lg p-4 sm:p-6">
    <div class="text-lg sm:text-xl font-semibold mb-4">All Courses</div>

    <div class="grid grid-cols-1 min-[330px]:grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
        @forelse($courses as $course)
            <div class="bg-gray-50 border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition p-3 flex flex-col">
                @if ($course->image)
                    <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->name }}"
                         class="w-full h-40 sm:h-48 object-cover rounded mb-3">
                @else
                    <div class="w-full h-40 sm:h-48 bg-gray-200 flex items-center justify-center rounded mb-3 text-gray-500">
                        No Image
                    </div>
                @endif

                <h3 class="text-base sm:text-lg font-semibold mb-1">{{ $course->name }}</h3>

                {{-- ✅ Description cleaned --}}
                <p class="text-gray-600 text-sm mb-1 line-clamp-2">
                    {!! Str::limit(strip_tags($course->description), 80) !!}
                </p>

                {{-- ✅ Instructor & Lessons --}}
                <p class="text-gray-500 text-xs sm:text-sm mb-1">
                    <span class="font-medium text-gray-700">Instructor:</span> {{ $course->member->name ?? '-' }}
                </p>
                <p class="text-gray-500 text-xs sm:text-sm mb-3">
                    <span class="font-medium text-gray-700">Lessons:</span> {{ $course->lesson ?? '-' }}
                </p>

                {{-- ✅ Buttons --}}
                <div class="flex flex-col sm:flex-row gap-2 mt-auto">
                    <a href="{{ route('courses.edit', $course->id) }}"
                       class="flex-1 bg-yellow-500 text-white text-center px-3 py-1 rounded hover:bg-yellow-600 text-sm">
                        Edit
                    </a>
                    <form action="{{ route('courses.destroy', $course->id) }}" method="POST"
                          onsubmit="return confirm('Are you sure?');" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 text-sm">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-gray-500 col-span-full text-center py-4">No Courses Found</p>
        @endforelse
    </div>
</div>

</div>

<!-- ✅ CKEditor -->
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
            .catch(error => console.error(error));
    });
</script>

@endsection
