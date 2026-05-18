@extends('layouts.admin')

@section('title', 'Guest Exam Management')

@section('content')
    <div class="p-2 md:p-6 bg-gray-50 min-h-screen">

        {{-- Alert Messages --}}
        @if (session('success'))
            <div
                class="bg-green-100 border-l-4 border-green-500 text-green-700 p-3 mb-4 text-sm font-bold rounded shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Header Section --}}
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-4 gap-4">
            <h2 class="text-xl md:text-2xl font-bold text-blue-600 flex items-center gap-2">
                <i class="fa fa-graduation-cap"></i> Guest Exam Management
            </h2>

            <div class="flex gap-2 w-full md:w-auto">
                <a href="{{ url('guest-exam/export') }}"
                    class="w-full md:w-auto bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow text-sm font-semibold transition text-center">
                    <i class="fa fa-file-excel me-1"></i> Export With Excel
                </a>
            </div>
        </div>

        {{-- Filter Form: সংশোধিত রাউট --}}
        <form action="{{ url()->current() }}" method="GET"
            class="grid grid-cols-1 md:grid-cols-5 gap-3 mb-6 bg-white p-4 rounded-xl shadow-sm border border-blue-100">

            <div>
                <label class="text-[10px] font-bold text-gray-500 uppercase ml-1">Search ID</label>
                <input type="text" name="admit_code" value="{{ request('admit_code') }}" placeholder="Ex: 2024-001"
                    class="w-full border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-blue-500">
            </div>

            <div>
                <label class="text-[10px] font-bold text-gray-500 uppercase ml-1">Department</label>
                <select name="dept" class="w-full border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-blue-500">
                    <option value="">All Departments</option>
                    @foreach ($departments as $code => $name)
                        <option value="{{ $code }}" {{ request('dept') == $code ? 'selected' : '' }}>
                            {{ $name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-[10px] font-bold text-gray-500 uppercase ml-1">Select Batch</label>
                <select name="batch_id" class="w-full border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-blue-500">
                    <option value="">All Batches</option>
                    @foreach ($batches as $batch)
                        <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>
                            {{ $batch->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2 md:col-span-2">
                <button type="submit"
                    class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg shadow text-sm font-bold hover:bg-blue-700">
                    <i class="fa fa-search"></i> Filter
                </button>
                <a href="{{ url()->current() }}"
                    class="flex-1 bg-gray-100 text-gray-700 px-4 py-2 rounded-lg shadow text-sm font-bold text-center pt-2">
                    Reset
                </a>
            </div>
        </form>

        {{-- Multiple Delete Button --}}
        <div class="mb-4">
            <button id="deleteSelectedBtn"
                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg shadow text-sm font-semibold transition">
                <i class="fa fa-trash me-1"></i> Delete Selected
            </button>
        </div>

        {{-- Data List --}}
        <div class="space-y-4">
            @forelse($guests as $guest)
                @php
                    $examIds = is_array($guest->exam_ids)
                        ? $guest->exam_ids
                        : json_decode($guest->exam_ids, true) ?? [];
                    $allMarks = $guest->marks ?? [];
                @endphp
                <div class="bg-white border rounded-xl shadow-sm overflow-hidden">
                    <div class="bg-gray-50 px-4 py-3 border-b flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <input type="checkbox" value="{{ $guest->id }}"
                                class="selectItem h-5 w-5 rounded border-gray-300 text-blue-600">
                            <div>
                                <span class="text-blue-700 font-black text-lg">#{{ $guest->admit_code }}</span>
                                <span class="text-gray-800 font-bold ml-2">{{ $guest->name }}</span>
                                <span
                                    class="text-xs bg-blue-50 text-blue-700 px-2 py-0.5 rounded ml-2 font-bold uppercase">{{ $guest->dept }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-100">
                        @foreach ($examIds as $examId)
                            @php
                                $exam = \App\Models\Exam::find($examId);
                                $examData = $allMarks[(string) $examId] ?? [];
                            @endphp
                            @if ($exam)
                                {{-- আপনার আগের এক্সাম লুপের কোড এখানে থাকবে --}}
                                <div class="p-3 hover:bg-gray-50 cursor-pointer"
                                    onclick="toggleExamSection('{{ $guest->id }}-{{ $examId }}')">
                                    <i
                                        class="fa fa-chevron-right text-xs toggle-icon-{{ $guest->id }}-{{ $examId }}"></i>
                                    <span class="ml-2 font-bold text-sm">{{ $exam->title }}</span>
                                </div>
                                <div id="content-{{ $guest->id }}-{{ $examId }}" style="display:none;"
                                    class="p-4 bg-blue-50/30">
                                    {{-- Marks Form --}}
                                    <form action="{{ route('admin.guestexam.updateMarks', [$guest->id, $examId]) }}"
                                        method="POST">
                                        @csrf @method('PATCH')
                                        {{-- Input Fields (Physics, Chemistry etc.) --}}
                                        <button type="submit"
                                            class="bg-blue-600 text-white px-4 py-1 rounded text-xs">Save</button>
                                    </form>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="text-center py-12 bg-white rounded-xl border border-dashed">
                    <p class="text-gray-500">No students found.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $guests->appends(request()->input())->links() }}
        </div>
    </div>

    <script>
        // Multiple Delete Logic
        document.getElementById('deleteSelectedBtn').addEventListener('click', function() {
            let selectedIds = Array.from(document.querySelectorAll('.selectItem:checked')).map(cb => cb.value);

            if (selectedIds.length === 0) {
                alert('Please select at least one student.');
                return;
            }

            if (confirm('Are you sure you want to delete selected students?')) {
                fetch("{{ route('admin.guestexam.deleteMultiple') }}", { // রাউটটি এখানে সঠিকভাবে বসানো হয়েছে
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            ids: selectedIds,
                            _method: 'DELETE'
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('Something went wrong!');
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }
        });

        function toggleExamSection(id) {
            const content = document.getElementById('content-' + id);
            content.style.display = content.style.display === 'none' ? 'block' : 'none';
        }
    </script>
@endsection
public function list(Request $request)
{

$query = GuestExam::query();

// ১. আইডি বা এডমিট কোড দিয়ে সার্চ
if ($request->filled('admit_code')) {
$query->where('admit_code', 'LIKE', '%' . $request->admit_code . '%');
}

// ২. ডিপার্টমেন্ট দিয়ে ফিল্টার
if ($request->filled('dept')) {
$query->where('dept', $request->dept);
}

// ৩. ব্যাচ দিয়ে ফিল্টার (Exam টেবিলের batch_ids চেক করবে)
if ($request->filled('batch_id')) {
$batchId = (string) $request->batch_id;

$query->where(function ($q) use ($batchId) {
// ওই ব্যাচের আন্ডারে যতগুলো পরীক্ষা আছে তাদের আইডি বের করা
$examIds = \App\Models\Exam::whereJsonContains('batch_ids', $batchId)
->pluck('id')
->map(fn($id) => (string)$id)
->toArray();

// গেস্ট এক্সাম টেবিলের exam_ids (JSON) কলামে এই এক্সাম আইডিগুলো আছে কিনা দেখা
foreach ($examIds as $id) {
$q->orWhereJsonContains('exam_ids', $id);
}
});
}

$guests = $query->latest()->paginate(20);

// ফিল্টারের জন্য প্রয়োজনীয় ডাটা
$departments = [
'CSE' => 'Computer Science',
'EEE' => 'Electrical Engineering',
'CE' => 'Civil Engineering'
];

// ব্যাচ ড্রপডাউনের জন্য (Batch মডেল থেকে)
$batches = \App\Models\Batch::all();

return view('content.admin.exams.offlineguestexamall', compact('guests', 'departments', 'batches'));
}
