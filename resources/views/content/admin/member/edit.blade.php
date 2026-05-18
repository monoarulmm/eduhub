


@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">

    <!-- Page Title -->
    <h1 class="text-2xl font-bold mb-6">Edit Member</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('members.update', $member->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div>
            <label class="block mb-1 font-semibold">Name</label>
            <input type="text" name="name" class="w-full border rounded px-3 py-2" value="{{ old('name', $member->name) }}" required>
        </div>


        <!-- title -->
        <div>
            <label class="block mb-1 font-semibold">title</label>
            <input type="text" name="title" class="w-full border rounded px-3 py-2" value="{{ old('title', $member->title) }}">
        </div>


        <!-- Description -->
        <div>
            <label class="block mb-1 font-semibold">Description</label>
            <textarea name="description" rows="4" class="w-full border rounded px-3 py-2">{{ old('description', $member->description) }}</textarea>
        </div>

        <!-- Profile Image -->
        <div>
            <label class="block mb-1 font-semibold">Profile Image</label>
            <input type="file" name="image" class="w-full border rounded px-3 py-2">
            @if ($member->image)
                <img src="{{ asset('storage/' . $member->image) }}" alt="{{ $member->name }}" class="w-32 h-32 object-cover rounded mt-2">
            @endif
        </div>

        <!-- Social Links -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block mb-1 font-semibold">Facebook</label>
                <input type="url" name="facebook" class="w-full border rounded px-3 py-2" value="{{ old('facebook', $member->facebook) }}">
            </div>
         
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update Member</button>
    </form>

</div>
@endsection
