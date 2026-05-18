@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">

    <h1 class="text-2xl md:text-3xl font-bold mb-6">Edit democlass</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4 text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('democlass.update', $democlass->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

   

        <div>
            <label class="block mb-1 font-semibold">Title</label>
            <input type="text" name="title" class="w-full border rounded px-3 py-2"
                   value="{{ old('title', $democlass->title) }}" required>
        </div>

       

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          
            <div>
                <label class="block mb-1 font-semibold">YouTube Video Link</label>
                <input type="text" name="y_video" class="w-full border rounded px-3 py-2"
                       value="{{ old('y_video', $democlass->y_video) }}">
            </div>
            <div>
                <label class="block mb-1 font-semibold">Facebook Video Link</label>
                <input type="text" name="f_video" class="w-full border rounded px-3 py-2"
                       value="{{ old('f_video', $democlass->f_video) }}">
            </div>
            
        </div>

       
        <button type="submit" class="w-full sm:w-auto bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Update democlass
        </button>
    </form>
</div>
@endsection
