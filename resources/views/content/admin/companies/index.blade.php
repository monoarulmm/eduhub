@extends('layouts.admin')

@section('title', 'companies')
@section('page-title', 'Page Manager')

@section('content')
    <div class="bg-white shadow rounded-lg p-6">

        {{-- Success Message --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <h2 class="text-xl font-bold mb-4">Add New Page</h2>

        <form method="POST" action="{{ route('companies.store') }}" enctype="multipart/form-data" class="mb-8 space-y-4">
            @csrf

            <div>
                <label class="block font-medium mb-1">Logo</label>
                <input type="file" name="logo" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-medium mb-1">Facebook Link</label>
                <input type="text" name="facebook" class="w-full border rounded p-2" placeholder="Enter Facebook link">
            </div>

            <div>
                <label class="block font-medium mb-1">Hero Title</label>
                <input type="text" name="hero_title" class="w-full border rounded p-2" placeholder="Enter Hero Title">
            </div>

            <div>
                <label class="block font-medium mb-1">Hero Description</label>
                <textarea name="hero_description" class="w-full border rounded p-2" rows="3" placeholder="Enter Hero Description"></textarea>
            </div>

            <div>
                <label class="block font-medium mb-1">Hero Image</label>
                <input type="file" name="hero_img" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-medium mb-1">About Title</label>
                <input type="text" name="about_title" class="w-full border rounded p-2" placeholder="Enter About Title">
            </div>

            <div>
                <label class="block font-medium mb-1">About Description</label>
                <textarea name="about_description" class="w-full border rounded p-2" rows="3"
                    placeholder="Enter About Description"></textarea>
            </div>

            <div>
                <label class="block font-medium mb-1">About Image</label>
                <input type="file" name="about_img" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-medium mb-1">Additional Image</label>
                <input type="file" name="image" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-medium mb-1">Video</label>
                <input type="text" name="video" class="w-full border rounded p-2"
                    placeholder="Enter youtube videolink">
            </div>

            <button type="submit" class="mt-4 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded w-full sm:w-auto">
                Save Page
            </button>
        </form>

        <h2 class="text-xl font-bold mb-4">companies List</h2>

        {{-- Responsive Table --}}
        <div class="bg-white shadow rounded-lg p-6">

            <h2 class="text-xl font-bold mb-4">companies List</h2>

            {{-- Desktop / Laptop View (Table) --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full border border-collapse">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-3 py-2 text-sm">ID</th>
                            <th class="border px-3 py-2 text-sm">Logo</th>
                            <th class="border px-3 py-2 text-sm">Facebook</th>
                            <th class="border px-3 py-2 text-sm">Hero</th>
                            <th class="border px-3 py-2 text-sm">About</th>
                            <th class="border px-3 py-2 text-sm">Image</th>
                            <th class="border px-3 py-2 text-sm">Video</th>
                            <th class="border px-3 py-2 text-sm">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($companies as $page)
                            <tr class="hover:bg-gray-50">
                                <td class="border px-3 py-2 text-center">{{ $page->id }}</td>
                                <td class="border px-3 py-2 text-center">
                                    @if ($page->logo)
                                        <img src="{{ asset('storage/' . $page->logo) }}" class="w-12 h-12 mx-auto rounded">
                                    @endif
                                </td>
                                <td class="border px-3 py-2 break-words">{{ $page->facebook }}</td>
                                <td class="border px-3 py-2">
                                    <strong>{{ $page->hero_title }}</strong><br>
                                    <span class="text-sm">{{ $page->hero_description }}</span><br>
                                    @if ($page->hero_img)
                                        <img src="{{ asset('storage/' . $page->hero_img) }}" class="w-16 h-16 mt-1 rounded">
                                    @endif
                                </td>
                                <td class="border px-3 py-2">
                                    <strong>{{ $page->about_title }}</strong><br>
                                    <span class="text-sm">{{ $page->about_description }}</span><br>
                                    @if ($page->about_img)
                                        <img src="{{ asset('storage/' . $page->about_img) }}"
                                            class="w-16 h-16 mt-1 rounded">
                                    @endif
                                </td>
                                <td class="border px-3 py-2 text-center">
                                    @if ($page->image)
                                        <img src="{{ asset('storage/' . $page->image) }}"
                                            class="w-16 h-16 mx-auto rounded">
                                    @endif
                                </td>
                                <td class="border px-3 py-2">
                                    @if ($page->video)
                                        <a href="{{ $page->video }}" target="_blank"
                                            class="text-blue-600 underline text-sm">
                                            {{ Str::limit($page->video, 25) }}
                                        </a>
                                    @endif
                                </td>
                                <td class="border px-3 py-2 flex flex-col sm:flex-row gap-2 justify-center">
                                    <a href="{{ route('companies.edit', $page) }}"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-center">Edit</a>
                                    <form action="{{ route('companies.destroy', $page) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Are you sure?')"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded w-full">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile / Tablet View (Cards) --}}
            <div class="grid grid-cols-1 gap-4 md:hidden">
                @foreach ($companies as $page)
                    <div class="border rounded-lg p-4 shadow-sm bg-gray-50">
                        <div class="flex items-center gap-3 mb-3">
                            @if ($page->logo)
                                <img src="{{ asset('storage/' . $page->logo) }}" class="w-10 h-10 rounded">
                            @endif
                            <h3 class="font-semibold text-lg">#{{ $page->id }} - {{ $page->hero_title }}</h3>
                        </div>

                        <p class="text-sm mb-2"><strong>Facebook:</strong> {{ $page->facebook }}</p>

                        <p class="text-sm mb-2"><strong>Hero:</strong> {{ $page->hero_description }}</p>
                        @if ($page->hero_img)
                            <img src="{{ asset('storage/' . $page->hero_img) }}"
                                class="w-full h-32 object-cover rounded mb-2">
                        @endif

                        <p class="text-sm mb-2"><strong>About:</strong> {{ $page->about_description }}</p>
                        @if ($page->about_img)
                            <img src="{{ asset('storage/' . $page->about_img) }}"
                                class="w-full h-32 object-cover rounded mb-2">
                        @endif

                        @if ($page->image)
                            <img src="{{ asset('storage/' . $page->image) }}"
                                class="w-full h-32 object-cover rounded mb-2">
                        @endif

                        @if ($page->video)
                            <a href="{{ $page->video }}" target="_blank" class="text-blue-600 underline text-sm">
                                {{ Str::limit($page->video, 30) }}
                            </a>
                        @endif

                        <div class="mt-3 flex gap-2">
                            <a href="{{ route('companies.edit', $page) }}"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-center flex-1">Edit</a>
                            <form action="{{ route('companies.destroy', $page) }}" method="POST" class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Are you sure?')"
                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded w-full">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>


    </div>
@endsection
