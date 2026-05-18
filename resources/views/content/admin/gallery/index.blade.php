@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto p-6 bg-white rounded shadow">

    <h2 class="text-2xl font-bold mb-4">📸 Gallery Management</h2>

    {{-- ✅ Success Message --}}
    @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- ⚠️ Error Messages --}}
    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 🔹 Upload New Images -->
    <form method="POST" action="{{ route('gallery.store') }}" enctype="multipart/form-data" class="mb-6">
        @csrf

        <div class="mb-4">
            <label for="course_id" class="block font-medium mb-1 text-sm sm:text-base">Select Course</label>
            <select name="course_id" id="course_id" class="w-full border rounded p-2 text-sm sm:text-base" required>
                <option value="">-- Choose a Course --</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-medium mb-1 text-sm sm:text-base">Upload Images</label>
            <input type="file" name="images[]" multiple class="border p-2 rounded w-full">
        </div>

        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 w-full sm:w-auto">
            Upload
        </button>
    </form>

    <!-- 🔹 List Images -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach ($images as $image)
            <div class="border p-3 rounded shadow-sm bg-gray-50 flex flex-col">
                <img src="{{ asset('storage/' . $image->image) }}" 
                     alt="Gallery Image"
                     class="w-full h-40 object-cover mb-3 rounded">

                <p class="text-sm text-gray-600 mb-2">
                    📘 Course: <strong>{{ $image->course->name ?? 'N/A' }}</strong>
                </p>

                <!-- 🔹 Update Form -->
                <form method="POST" action="{{ route('gallery.update', $image->id) }}" enctype="multipart/form-data" class="mb-2">
                    @csrf
                    @method('PUT')

                    <div class="mb-2">
                        <select name="course_id" class="w-full border rounded p-1 text-sm">
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" 
                                    {{ $image->course_id == $course->id ? 'selected' : '' }}>
                                    {{ $course->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <input type="file" name="image" class="mb-2 w-full text-sm">

                    <button type="submit" class="bg-yellow-500 text-white px-4 py-1 rounded hover:bg-yellow-600 w-full">
                        Update
                    </button>
                </form>

                <!-- 🔹 Delete Form -->
                <form method="POST" action="{{ route('gallery.destroy', $image->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure you want to delete this image?')"
                        class="bg-red-600 text-white px-4 py-1 rounded hover:bg-red-700 w-full">
                        Delete
                    </button>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection
