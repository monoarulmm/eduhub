@extends('layouts.admin')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Edit Product</h2>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif

    <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" id="product-form">
        @csrf
        @method('PUT')
        <div class="space-y-4">
            <input type="text" name="title" value="{{ old('title', $product->title) }}" placeholder="Product Title" class="w-full border p-2 rounded" required>
            <input type="number" name="price" value="{{ old('price', $product->price) }}" placeholder="Price" class="w-full border p-2 rounded" required>
            <textarea name="description" placeholder="Description" class="w-full border p-2 rounded">{{ old('description', $product->description) }}</textarea>
            <select name="type" class="w-full border p-2 rounded" required>
                <option value="">Select Type</option>
                <option value="course" {{ $product->type=='course' ? 'selected':'' }}>Course</option>
                <option value="product" {{ $product->type=='product' ? 'selected':'' }}>Product</option>
                <option value="all" {{ $product->type=='all' ? 'selected':'' }}>All</option>
            </select>
            <div>
                <input type="file" name="image" class="w-full border p-2 rounded" accept=".jpg,.jpeg,.png,.webp">
                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" class="w-32 mt-2 rounded">
                @endif
            </div>
        </div>

        <button type="submit" class="mt-4 bg-yellow-500 text-white px-6 py-2 rounded hover:bg-yellow-600">
            Update
        </button>
    </form>
</div>

<script>
    // Prevent double submission
    document.getElementById('product-form').addEventListener('submit', function() {
        this.querySelector('button[type="submit"]').disabled = true;
    });
</script>
@endsection
