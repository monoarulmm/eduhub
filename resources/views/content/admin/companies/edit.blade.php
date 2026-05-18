@extends('layouts.admin')

@section('title', 'Edit company')
@section('company-title', 'Edit company')

@section('content')
<div class="bg-white shadow rounded-lg p-6 max-w-4xl mx-auto">

    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <h2 class="text-xl font-bold mb-4">Edit company</h2>

    <form method="POST" action="{{ route('companies.update', $company) }}" enctype="multipart/form-data" class="mb-8">
        @csrf
        @method('PUT')

        {{-- Logo --}}
        <div class="mb-4">
            <label>Logo</label>
            <input type="file" name="logo" class="w-full border rounded p-2">
            @if($company->logo)
                <img src="{{ asset('storage/' . $company->logo) }}" class="w-24 h-24 mt-2">
            @endif
        </div>

        {{-- Facebook --}}
        <div class="mb-4">
            <label>Facebook Link</label>
            <input type="text" name="facebook" class="w-full border rounded p-2" value="{{ $company->facebook }}">
        </div>

        {{-- Hero Title --}}
        <div class="mb-4">
            <label>Hero Title</label>
            <input type="text" name="hero_title" class="w-full border rounded p-2" value="{{ $company->hero_title }}">
        </div>

        {{-- Hero Description --}}
        <div class="mb-4">
            <label>Hero Description</label>
            <textarea name="hero_description" class="w-full border rounded p-2" rows="3">{{ $company->hero_description }}</textarea>
        </div>

        {{-- Hero Image --}}
        <div class="mb-4">
            <label>Hero Image</label>
            <input type="file" name="hero_img" class="w-full border rounded p-2">
            @if($company->hero_img)
                <img src="{{ asset('storage/' . $company->hero_img) }}" class="w-24 h-24 mt-2">
            @endif
        </div>

        {{-- About Title --}}
        <div class="mb-4">
            <label>About Title</label>
            <input type="text" name="about_title" class="w-full border rounded p-2" value="{{ $company->about_title }}">
        </div>

        {{-- About Description --}}
        <div class="mb-4">
            <label>About Description</label>
            <textarea name="about_description" class="w-full border rounded p-2" rows="3">{{ $company->about_description }}</textarea>
        </div>

        {{-- About Image --}}
        <div class="mb-4">
            <label>About Image</label>
            <input type="file" name="about_img" class="w-full border rounded p-2">
            @if($company->about_img)
                <img src="{{ asset('storage/' . $company->about_img) }}" class="w-24 h-24 mt-2">
            @endif
        </div>

        {{-- Additional Image --}}
        <div class="mb-4">
            <label>Additional Image</label>
            <input type="file" name="image" class="w-full border rounded p-2">
            @if($company->image)
                <img src="{{ asset('storage/' . $company->image) }}" class="w-24 h-24 mt-2">
            @endif
        </div>

        {{-- Video --}}
        <div class="mb-4">
            <label>Video</label>
            <input type="text" name="video" class="w-full border rounded p-2">
            @if($company->video)
                          <input type="text" name="video" class="w-full border rounded p-2" value="{{ $company->video }}">

            @endif
        </div>

        <button type="submit" class="mt-4 bg-blue-600 text-white px-6 py-2 rounded">Update company</button>
    </form>

</div>
@endsection
