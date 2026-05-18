@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">

    <!-- Success Toast -->
    @if(session('success'))
        <div id="toast-success"
             class="fixed top-4 right-4 bg-green-500 text-white px-4 py-3 rounded shadow-lg flex items-center z-50">
            <span>{{ session('success') }}</span>
            <button class="ml-4 text-xl" onclick="document.getElementById('toast-success').remove()">×</button>
        </div>
    @endif

    <!-- Page Title -->
    <h1 class="text-2xl md:text-3xl font-bold mb-6">democlass Management</h1>

    <!-- Add New democlass -->
    <div class="bg-white shadow rounded p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">Add New democlass</h2>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('democlass.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

          
            <div>
                <label class="block mb-1 font-semibold">Title</label>
                <input type="text" name="title" class="w-full border rounded px-3 py-2" value="{{ old('title') }}" required>
            </div>

          

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
               
                <div>
                    <label class="block mb-1 font-semibold">YouTube Video Link</label>
                    <input type="text" name="y_video" class="w-full border rounded px-3 py-2" value="{{ old('y_video') }}">
                </div>
               
                <div>
                    <label class="block mb-1 font-semibold">Facebook Video Link</label>
                    <input type="text" name="f_video" class="w-full border rounded px-3 py-2" value="{{ old('f_video') }}">
                </div>
               
                
            </div>

          

            <button type="submit" class="w-full sm:w-auto bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Add democlass
            </button>
        </form>
    </div>

    <!-- democlass List -->
    <div>
        <h2 class="text-xl font-semibold mb-4">All democlasss</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @forelse($democlasss as $democlass)
                <div class="bg-white rounded shadow p-4 flex flex-col">
                    @if ($democlass->image)
                        <img src="{{ asset($democlass->image) }}" alt="{{ $democlass->title }}" class="w-full h-40 object-cover rounded mb-4">
                    @else
                        <div class="w-full h-40 bg-gray-200 flex items-center justify-center rounded mb-4 text-gray-500">Demo-Class</div>
                    @endif

                    <h2 class="text-lg font-bold">{{ $democlass->title }}</h2>

                    <div class="flex flex-col sm:flex-row mt-4 gap-2">
                        <a href="{{ route('democlass.edit', $democlass->id) }}" class="flex-1 text-center bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">Edit</a>
                        <form action="{{ route('democlass.destroy', $democlass->id) }}" method="POST" onsubmit="return confirm('Are you sure?');" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 col-span-full text-center">No democlass Records Found</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
