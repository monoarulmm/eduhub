@extends('layouts.user')

@section('title','Exam Results')
@section('page-title','Exam Results')

@section('content')
<div class="bg-white shadow rounded-lg p-6">

    <h2 class="text-xl font-bold mb-4">{{ $exam->title }} - Results</h2>

    @if($results->count())
    <table class="w-full table-auto border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-2 py-1">#</th>
                <th class="border px-2 py-1">Student</th>
                <th class="border px-2 py-1">Marks</th>
                <th class="border px-2 py-1">Grade</th>
            </tr>
        </thead>
        <tbody>
            @foreach($results as $key => $res)
            <tr>
                <td class="border px-2 py-1">{{ $key + 1 }}</td>
                <td class="border px-2 py-1">{{ $res->student->name ?? '-' }}</td>
                <td class="border px-2 py-1">{{ $res->marks ?? '-' }}</td>
                <td class="border px-2 py-1">{{ $res->grade ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
        <p class="text-gray-500">No results yet.</p>
    @endif

</div>
@endsection
