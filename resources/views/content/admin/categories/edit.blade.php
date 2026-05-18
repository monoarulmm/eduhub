@extends('layouts.admin')

@section('title', 'Edit Category')
@section('page-title', 'Edit Category')

@section('content')

    <!-- Success Message Toast -->
    @if(session('success'))
        <div id="toast-success" class="fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded flex items-center shadow-lg z-50">
            <span>{{ session('success') }}</span>
            <button class="text-xl ml-4" onclick="document.getElementById('toast-success').remove()">×</button>
        </div>
    @endif

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Edit Category Form -->
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                <h2 class="text-lg font-bold mb-4">Edit Category</h2>

                <form action="{{ route('category.update', $category->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <label class="block">
                        <span class="text-gray-700 dark:text-gray-300">Category Name</span>
                        <input type="text" name="name" value="{{ old('name', $category->name) }}" class="w-full border rounded p-2" required>
                    </label>

                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded">Update</button>
                    <a href="{{ route('category.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded ml-2">Cancel</a>
                </form>
            </div>

        </div>
    </div>

@endsection
