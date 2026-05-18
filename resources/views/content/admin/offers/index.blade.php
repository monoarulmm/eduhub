@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">

    <!-- Add Offer Form -->
    <div class="bg-white shadow rounded-lg p-6 mb-8">
        <h1 class="text-2xl font-semibold mb-6 text-gray-800">Add Offer</h1>

        <!-- Error messages -->
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Success message -->
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('offers.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium mb-1 text-gray-700">Title</label>
                <input type="text" name="title" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <div>
                <label class="block font-medium mb-1 text-gray-700">Description</label>
                <textarea name="description" rows="3" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"></textarea>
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
                <label class="block font-medium mb-1 text-gray-700">Image</label>
                <input type="file" name="image" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <label class="block font-medium mb-1 text-gray-700">Duration (Days)</label>
                    <input type="number" name="duration_days" value="0" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
            </div>

            <button type="submit" class="w-full sm:w-auto bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                Save Offer
            </button>
        </form>
    </div>

    <!-- Offers Table -->
    <div class="bg-white shadow rounded-lg p-6">
        <h1 class="text-2xl font-semibold mb-4 text-gray-800">Offers</h1>

        @if($offers->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left font-semibold text-gray-600">Title</th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-600">Image</th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-600">Duration</th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-600">Batch</th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($offers as $offer)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 font-medium text-gray-800">{{ $offer->title }}</td>

                                <td class="px-4 py-2">
                                    @if($offer->image)
                                        <img src="{{ asset('storage/' . $offer->image) }}" class="w-16 h-16 object-cover rounded-md border">
                                    @else
                                        <span class="text-gray-400 text-sm italic">No image</span>
                                    @endif
                                </td>

                                <td class="px-4 py-2">{{ $offer->duration_days }} days</td>

                                <td class="px-4 py-2">
                                    {{ $offer->batch->name ?? '—' }}
                                </td>

                                <td class="px-4 py-2 space-x-2">
                                    <a href="{{ route('offers.edit', $offer->id) }}" class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500 transition text-xs sm:text-sm">
                                        Edit
                                    </a>
                                    <form action="{{ route('offers.destroy', $offer->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition text-xs sm:text-sm" onclick="return confirm('Delete this offer?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 text-center py-4">No offers found.</p>
        @endif
    </div>
</div>
@endsection
