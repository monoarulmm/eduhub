@extends('layouts.admin')

@section('title', 'Products')
@section('page-title', 'Manage Products')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-3 space-y-6">

    <!-- Success message -->
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded shadow">
            {{ session('success') }}
        </div>
    @endif

    <!-- Create Product Form -->
    <div class="bg-white shadow rounded p-6">
        <h2 class="text-2xl font-bold mb-4">Add New Product</h2>

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" id="product-form">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <input type="text" name="title" placeholder="Product Title" class="w-full border p-2 rounded" required>
                <input type="number" name="price" placeholder="Price" class="w-full border p-2 rounded" required>
            </div>

            <div class="mt-4">
                <textarea name="description" placeholder="Description" class="w-full border p-2 rounded"></textarea>
            </div>

            <div class="mt-4">
                <select name="type" class="w-full border p-2 rounded" required>
                    <option value="">Select Type</option>
                    <option value="course">Course</option>
                    <option value="product">Product</option>
                    <option value="all">All</option>
                </select>
            </div>

            <div class="mt-4">
                <input type="file" name="image" class="w-full border p-2 rounded" accept=".jpg,.jpeg,.png,.webp">
            </div>

            <button type="submit" class="mt-4 bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Save
            </button>
        </form>
    </div>

    <!-- Products List -->
    <div class="bg-white shadow rounded p-6">
        <h2 class="text-2xl font-bold mb-4">Product List</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full border divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-100 uppercase tracking-wider">
                    <tr>
                        <th class="border px-2 py-2 text-left">ID</th>
                        <th class="border px-2 py-2 text-left">Title</th>
                        <th class="border px-2 py-2 text-left">Price</th>
                        <th class="border px-2 py-2 text-left">Type</th>
                        <th class="border px-2 py-2 text-left">Image</th>
                        <th class="border px-2 py-2 text-left">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($products as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="border px-2 py-2">{{ $product->id }}</td>
                        <td class="border px-2 py-2">{{ $product->title }}</td>
                        <td class="border px-2 py-2">{{ $product->price }}</td>
                        <td class="border px-2 py-2">{{ ucfirst($product->type) }}</td>
                        <td class="border px-2 py-2">
                            @if($product->image)
                                <img src="{{ asset('storage/'.$product->image) }}" class="w-16 h-16 object-cover rounded">
                            @else
                                <span class="text-gray-500">N/A</span>
                            @endif
                        </td>
                        <td class="border px-2 py-2">
                            <div class="flex gap-2">
                                <a href="{{ route('products.edit', $product) }}" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-xs">Edit</a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 text-xs">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $products->links('pagination::tailwind') }}
        </div>
    </div>

</div>

<script>
    // Prevent double submission
    document.getElementById('product-form').addEventListener('submit', function() {
        this.querySelector('button[type="submit"]').disabled = true;
    });
</script>
@endsection
