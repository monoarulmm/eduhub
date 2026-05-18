@extends('layouts.admin')

@section('title', 'Batches')
@section('page-title', 'Manage Batches')

@section('content')
    <div class="container mx-auto px-4 py-8 space-y-8">

        {{-- ✅ Alert Messages --}}
        @if (session('success'))
            <div class="bg-green-50 border border-green-400 text-green-700 p-4 rounded-lg shadow-sm text-sm">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-50 border border-red-400 text-red-700 p-4 rounded-lg shadow-sm text-sm">
                ⚠️ {{ session('error') }}
            </div>
        @endif

        {{-- ✅ Create New Batch --}}
        <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-100">
            <h2 class="text-xl font-semibold text-gray-800 mb-6 flex items-center gap-2">
                <span class="text-blue-600">📘</span> Create New Batch
            </h2>

            <form action="{{ route('batches.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Batch Name --}}
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Batch Name</label>
                    <input type="text" id="name_display"
                        class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        readonly>
                    <input type="hidden" name="name" id="name_hidden">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Course + Type --}}
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label for="course_id" class="block text-gray-700 font-medium mb-1">Course</label>
                        <select name="course_id" id="course_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="">Select Course</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('course_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="type" class="block text-gray-700 font-medium mb-1">Batch Type</label>
                        <select name="type" id="type"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="">Select Type</option>
                            <option value="online" {{ old('type') == 'online' ? 'selected' : '' }}>Online</option>
                            <option value="offline" {{ old('type') == 'offline' ? 'selected' : '' }}>Offline</option>
                        </select>
                    </div>
                </div>

                {{-- Teachers --}}
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Assign Teachers</label>
                    <select name="teacher_ids[]" multiple
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}" @if (!empty($assignedTeacherIds) && in_array($teacher->id, $assignedTeacherIds)) selected @endif>
                                {{ $teacher->name }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-gray-500 text-xs">Hold Ctrl/Cmd to select multiple</small>
                </div>

                {{-- Description --}}
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Description</label>
                    <textarea name="description" rows="3"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('description') }}</textarea>
                </div>

                {{-- Date Fields --}}
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Start Date</label>
                        <input type="date" name="start_date" value="{{ old('start_date') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">End Date</label>
                        <input type="date" name="end_date" value="{{ old('end_date') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                </div>

                {{-- Price Fields --}}
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Price</label>
                        <input type="number" name="price" step="0.01" value="{{ old('price') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Offer Price</label>
                        <input type="number" name="offer_price" step="0.01" value="{{ old('offer_price') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                </div>

                {{-- Max Students & Image --}}
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Max Students</label>
                        <input type="number" name="max_students" value="{{ old('max_students') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Batch Image</label>
                        <input type="file" name="image"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                </div>

                <button type="submit"
                    class="w-full md:w-auto bg-blue-600 text-white font-semibold px-6 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                    + Create Batch
                </button>
            </form>
        </div>

        {{-- ✅ Batches List --}}
        <div class="bg-white shadow-md rounded-2xl overflow-hidden border border-gray-100">
            <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="font-semibold text-gray-800 text-lg">📋 All Batches</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-gray-700">
                    <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3 text-left">#</th>
                            <th class="px-4 py-3 text-left">Name</th>
                            <th class="px-4 py-3 text-left">Course</th>
                            <th class="px-4 py-3 text-left">Price</th>
                            <th class="px-4 py-3 text-left">Teachers</th>
                            <th class="px-4 py-3 text-left hidden md:table-cell">Dates</th>
                            <th class="px-4 py-3 text-left hidden md:table-cell">Students</th>
                            <th class="px-4 py-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($batches as $batch)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">{{ $batch->id }}</td>
                                <td class="px-4 py-3 font-medium">{{ $batch->name }}</td>
                                <td class="px-4 py-3">{{ $batch->course?->name ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $batch->offer_price ?? ($batch->price ?? '-') }}</td>
                                <td class="px-4 py-3">
                                    @foreach ($batch->teachers as $t)
                                        <span
                                            class="inline-block bg-blue-50 text-blue-700 text-xs px-2 py-1 rounded-md">{{ $t->name }}</span>
                                    @endforeach
                                </td>
                                <td class="px-4 py-3 hidden md:table-cell">
                                    {{ $batch->start_date ?? '-' }} → {{ $batch->end_date ?? '-' }}
                                </td>
                                <td class="px-4 py-3 hidden md:table-cell">{{ $batch->max_students ?? '-' }}</td>
                                <td class="px-4 py-3 flex flex-wrap gap-2">

                                    <a href="{{ route('batches.edit', $batch->id) }}"
                                        class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded hover:bg-yellow-200 text-xs">Edit</a>
                                    <form action="{{ route('batches.destroy', $batch->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-100 text-red-600 px-3 py-1 rounded hover:bg-red-200 text-xs">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4">
                {{ $batches->links() }}
            </div>
        </div>
    </div>

    {{-- ✅ Auto-generate Batch Name --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const lastBatch = @json($lastBatch);
            let nextNumber = 101;
            if (lastBatch && lastBatch.name) {
                const num = parseInt(lastBatch.name.replace(/\D/g, ''));
                nextNumber = num + 1;
            }
            const batchName = `${nextNumber}th`;
            document.getElementById('name_display').value = batchName;
            document.getElementById('name_hidden').value = batchName;
        });
    </script>
@endsection
