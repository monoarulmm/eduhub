@extends('layouts.admin')

@section('title', 'Members Management')
@section('page-title', 'Members Management')

@section('content')
<div class="max-w-7xl mx-auto p-6">

    {{-- ✅ Page Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-3">
        <h1 class="text-2xl font-bold text-gray-800">👥 Members Management</h1>
        <p class="text-gray-500 text-sm">Add, view, and manage your organization members.</p>
    </div>

    {{-- ✅ Add New Member Form --}}
    <div class="bg-white shadow-lg rounded-lg p-6 mb-10 border border-gray-100">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">➕ Add New Member</h2>

        {{-- Errors --}}
        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Success --}}
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-800 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('members.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            @csrf

            <div>
                <label class="block mb-1 font-semibold text-gray-700">Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <div>
                <label class="block mb-1 font-semibold text-gray-700">Title</label>
                <input type="text" name="title" value="{{ old('title') }}"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <div class="sm:col-span-2">
                <label class="block mb-1 font-semibold text-gray-700">Description</label>
                <textarea name="description" rows="4"
                          class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block mb-1 font-semibold text-gray-700">Profile Image</label>
                <input type="file" name="image"
                       class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <div>
                <label class="block mb-1 font-semibold text-gray-700">Facebook</label>
                <input type="url" name="facebook" value="{{ old('facebook') }}"
                       placeholder="https://facebook.com/username"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <div class="sm:col-span-2 flex justify-end">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded transition">
                    Add Member
                </button>
            </div>
        </form>
    </div>

    {{-- ✅ Members List --}}
    <div>
        <h2 class="text-xl font-semibold text-gray-800 mb-4">📋 All Members</h2>

        @if($members->isEmpty())
            <div class="text-center py-10 bg-white rounded-lg shadow text-gray-500">
                No members found 😅
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($members as $member)
                    <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden border border-gray-100 flex flex-col">
                        {{-- Image --}}
                        @if ($member->image)
                            <img src="{{ asset('storage/' . $member->image) }}" alt="{{ $member->name }}"
                                 class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500">
                                No Image
                            </div>
                        @endif

                        {{-- Details --}}
                        <div class="p-4 flex flex-col flex-grow">
                            <h2 class="text-lg font-bold text-gray-800">{{ $member->name }}</h2>
                            <p class="text-blue-600 font-medium text-sm mb-1">{{ $member->title ?? '-' }}</p>
                            <p class="text-gray-600 text-sm flex-grow">
                                {{ Str::limit($member->description, 80) ?? '-' }}
                            </p>

                            {{-- Social Links --}}
                            <div class="flex space-x-3 mt-3">
                                @if ($member->facebook)
                                    <a href="{{ $member->facebook }}" target="_blank"
                                       class="text-blue-600 hover:text-blue-700 text-sm font-semibold flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M22 12.07C22 6.48 17.52 2 11.93 2S2 6.48 2 12.07C2 17.08 5.66 21.24 10.44 22v-7.01H7.9v-2.92h2.54V9.76c0-2.5 1.48-3.89 3.76-3.89 1.09 0 2.23.2 2.23.2v2.45h-1.26c-1.25 0-1.64.78-1.64 1.58v1.89h2.79l-.45 2.92h-2.34V22c4.78-.76 8.44-4.92 8.44-9.93z"/>
                                        </svg>
                                        Facebook
                                    </a>
                                @endif
                            </div>

                            {{-- Action Buttons --}}
                            <div class="flex justify-between mt-4 border-t pt-3">
                                <a href="{{ route('members.edit', $member->id) }}"
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm font-medium transition">
                                    Edit
                                </a>
                                <form action="{{ route('members.destroy', $member->id) }}" method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this member?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm font-medium transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
