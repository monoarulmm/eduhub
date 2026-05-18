@extends('layouts.admin')

@section('title', 'Categories')
@section('page-title', 'Categories Management')

@section('content')

    <!-- Success Message Toast -->
    @if(session('success'))
        <div id="toast-success"
             class="fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded flex items-center shadow-lg z-50">
            <span>{{ session('success') }}</span>
            <button class="text-xl ml-4" onclick="document.getElementById('toast-success').remove()">×</button>
        </div>
    @endif

    <div class="py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Add New Category Form -->
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                <h2 class="text-lg font-bold mb-4">Add New Category</h2>
                <form action="{{ route('category.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="text" name="name" placeholder="Category Name"
                           class="w-full border rounded p-2 focus:ring focus:ring-blue-300" required>
                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded w-full sm:w-auto">
                        Save
                    </button>
                </form>
            </div>

            <!-- Category List Table -->
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                <h2 class="text-lg font-bold mb-4">Category List</h2>

                <!-- Responsive table wrapper -->
                <div class="overflow-x-auto">
                    <table class="min-w-full border text-sm sm:text-base">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-3 py-2 text-left">ID</th>
                                <th class="border px-3 py-2 text-left">Name</th>
                                <th class="border px-3 py-2 text-left">Slug</th>
                                <th class="border px-3 py-2 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                                <tr class="hover:bg-gray-50">
                                    <td class="border px-3 py-2">{{ $category->id }}</td>
                                    <td class="border px-3 py-2">{{ $category->name }}</td>
                                    <td class="border px-3 py-2">{{ $category->slug }}</td>
                                    <td class="border px-3 py-2 flex flex-col sm:flex-row sm:space-x-2 gap-2 justify-center">
                                        <a href="{{ route('category.edit', $category->id) }}"
                                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-center">
                                            Edit
                                        </a>

                                        <form action="{{ route('category.destroy', $category->id) }}"
                                              method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    onclick="return confirm('Are you sure you want to delete this category?')"
                                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded w-full sm:w-auto">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $categories->links() }}
                </div>
            </div>

        </div>
    </div>

@endsection
