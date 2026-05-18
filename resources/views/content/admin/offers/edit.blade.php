@extends('layouts.admin')

@section('content')
    <div class="container mx-auto px-4 py-6">

        <!-- Edit Offer Form -->
        <div class="bg-white shadow rounded-lg p-6">
            <h1 class="text-2xl font-semibold mb-4">Edit Offer</h1>

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('offers.update', $offer->id) }}" method="POST" enctype="multipart/form-data"
                class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-medium mb-1">Title</label>
                    <input type="text" name="title" value="{{ old('title', $offer->title) }}"
                        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                </div>

                <div>
                    <label class="block font-medium mb-1">Description</label>
                    <textarea name="description"
                        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">{{ old('description', $offer->description) }}</textarea>
                </div>

                
              <div>
                <label for="batch" class="block font-medium mb-1 text-gray-700">Batch</label>
                <select name="batch_id" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">Select Batch</option>
                    @foreach ($batches as $batch)
                        <option value="{{ $batch->id }}">{{ $batch->name }}</option>
                    @endforeach
                </select>
            </div>

                <div>
                    <label class="block font-medium mb-1">Image</label>
                    <input type="file" name="image"
                        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                    @if ($offer->image)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $offer->image) }}" class="w-32 h-32 object-cover rounded">
                        </div>
                    @endif
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block font-medium mb-1">Days</label>
                        <input type="number" name="duration_days" value="{{ old('duration_days', $offer->duration_days) }}"
                            class="w-full border rounded px-3 py-2">
                    </div>
                  
                   
                </div>

                <div class="flex space-x-2 mt-4">
                    <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Update Offer</button>
                    <a href="{{ route('offers.index') }}"
                        class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">Back</a>
                </div>
            </form>
        </div>
    </div>
@endsection
