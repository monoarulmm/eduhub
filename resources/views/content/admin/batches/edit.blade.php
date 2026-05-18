@extends('layouts.admin')

@section('title', 'Edit Batch')
@section('page-title', 'Edit Batch')

@section('content')
<div class="container mx-auto px-4 py-6">

    {{-- Success Message --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 p-3 rounded mb-4 text-sm sm:text-base">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 p-3 rounded mb-4 text-sm sm:text-base">
            {{ session('error') }}
        </div>
    @endif

    <!-- Edit Batch Form -->
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <form action="{{ route('batches.update', $batch->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Batch Name -->
            <div>
                <label for="name" class="block font-medium text-gray-700 text-sm sm:text-base">Batch Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $batch->name) }}" 
                    class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 text-sm sm:text-base focus:ring-blue-500 focus:border-blue-500" required>
                @error('name') 
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
                @enderror
            </div>

            <!-- Course -->
            <div>
                <label for="course_id" class="block font-medium text-gray-700 text-sm sm:text-base">Course</label>
                <select name="course_id" id="course_id" 
                    class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 text-sm sm:text-base focus:ring-blue-500 focus:border-blue-500" required>
                    <option value="">Select Course</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ old('course_id', $batch->course_id) == $course->id ? 'selected' : '' }}>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
                @error('course_id') 
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block font-medium text-gray-700 text-sm sm:text-base">Description</label>
                <textarea name="description" id="description" rows="3" 
                    class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 text-sm sm:text-base focus:ring-blue-500 focus:border-blue-500">{{ old('description', $batch->description) }}</textarea>
                @error('description') 
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
                @enderror
            </div>

            <!-- Teachers -->
            <div>
                <label for="teachers" class="block font-medium text-gray-700 text-sm sm:text-base">Assign Teachers</label>
                <select name="teachers[]" id="teachers" multiple
                    class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 text-sm sm:text-base focus:ring-blue-500 focus:border-blue-500">
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}"
                            {{ in_array($teacher->id, old('teachers', $batch->teachers->pluck('id')->toArray())) ? 'selected' : '' }}>
                            {{ $teacher->name }}
                        </option>
                    @endforeach
                </select>
                <p class="text-gray-500 text-xs mt-1">Hold Ctrl (Windows) or Command (Mac) to select multiple teachers.</p>
            </div>

            <!-- Dates -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="start_date" class="block font-medium text-gray-700 text-sm sm:text-base">Start Date</label>
                    <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $batch->start_date) }}" 
                        class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 text-sm sm:text-base focus:ring-blue-500 focus:border-blue-500">
                    @error('start_date') 
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
                    @enderror
                </div>
                <div>
                    <label for="end_date" class="block font-medium text-gray-700 text-sm sm:text-base">End Date</label>
                    <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $batch->end_date) }}" 
                        class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 text-sm sm:text-base focus:ring-blue-500 focus:border-blue-500">
                    @error('end_date') 
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
                    @enderror
                </div>
            </div>

            <!-- Price & Offer Price -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="price" class="block font-medium text-gray-700 text-sm sm:text-base">Price</label>
                    <input type="number" step="0.01" name="price" id="price" value="{{ old('price', $batch->price) }}" 
                        class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 text-sm sm:text-base focus:ring-blue-500 focus:border-blue-500">
                    @error('price') 
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
                    @enderror
                </div>
                <div>
                    <label for="offer_price" class="block font-medium text-gray-700 text-sm sm:text-base">Offer Price</label>
                    <input type="number" step="0.01" name="offer_price" id="offer_price" value="{{ old('offer_price', $batch->offer_price) }}" 
                        class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 text-sm sm:text-base focus:ring-blue-500 focus:border-blue-500">
                    @error('offer_price') 
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
                    @enderror
                </div>
            </div>

            <!-- Max Students -->
            <div>
                <label for="max_students" class="block font-medium text-gray-700 text-sm sm:text-base">Max Students</label>
                <input type="number" name="max_students" id="max_students" value="{{ old('max_students', $batch->max_students) }}" 
                    class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 text-sm sm:text-base focus:ring-blue-500 focus:border-blue-500">
                @error('max_students') 
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
                @enderror
            </div>

            <!-- Image -->
            <div>
                <label for="image" class="block font-medium text-gray-700 text-sm sm:text-base">Batch Image</label>
                <input type="file" name="image" id="image" class="mt-1 block w-full text-sm sm:text-base">

                @if($batch->image)
                    <img src="{{ asset('storage/' . $batch->image) }}" 
                        alt="{{ $batch->name }}" class="h-16 w-16 object-cover mt-2 rounded-lg border">
                @else
                    <p class="text-gray-500 mt-2">No image uploaded yet.</p>
                @endif

                @error('image') 
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" 
                class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition text-sm sm:text-base">
                Update Batch
            </button>
        </form>
    </div>
</div>
@endsection
