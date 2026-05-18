@extends('layouts.user')
@section('title','My Exam Results')
@section('content')

<div class="p-4">
    <h4 class="mb-3">📊 My Exam Results</h4>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Exam</th>
                <th>Marks</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            @forelse($results as $res)
            <tr>
                <td>{{ $res->exam->title }}</td>
                <td>{{ $res->marks }}</td>
                <td>{{ $res->grade ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center">No results published yet</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
