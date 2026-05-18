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
        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-3 mb-4 text-sm font-bold rounded shadow-sm">
                {{ session('error') }}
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
                    <i class="fa fa-file-excel me-1"></i> Export Excel
                </a>
            </div>
        </div>

        {{-- Filter Form --}}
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
                            {{ $batch->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2 md:col-span-2">
                <button type="submit"
                    class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg shadow text-sm font-bold hover:bg-blue-700">
                    <i class="fa fa-search"></i> Filter
                </button>
                <a href="{{ url()->current() }}"
                    class="flex-1 bg-gray-100 text-gray-700 px-4 py-2 rounded-lg shadow text-sm font-bold text-center pt-2">Reset</a>
            </div>
        </form>

        {{-- Data Container --}}
        <div class="space-y-4">
            @forelse($guests as $guest)
                @php
                    $examIds = is_array($guest->exam_ids)
                        ? $guest->exam_ids
                        : json_decode($guest->exam_ids, true) ?? [];
                    $allMarks = $guest->marks ?? [];
                @endphp

                <div class="bg-white border rounded-xl shadow-sm overflow-hidden">
                    <div class="bg-gray-50 px-4 py-3 border-b flex flex-wrap items-center justify-between gap-2">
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
                                $examIdStr = (string) $examId;
                                $examData = $allMarks[$examIdStr] ?? [];
                            @endphp

                            @if ($exam)
                                <div class="border-b border-gray-100 last:border-0">
                                    {{-- clickable bar --}}
                                    <div id="minimized-bar-{{ $guest->id }}-{{ $examId }}"
                                        class="flex items-center justify-between p-3 bg-white hover:bg-blue-50 transition-colors cursor-pointer"
                                        onclick="toggleExamSection('{{ $guest->id }}-{{ $examId }}')">
                                        <div class="flex items-center gap-3">
                                            <i
                                                class="fa fa-chevron-right text-gray-400 text-xs toggle-icon-{{ $guest->id }}-{{ $examId }}"></i>
                                            <span
                                                class="text-[11px] font-black uppercase text-gray-600 tracking-wider">{{ $exam->title }}</span>
                                            @if (isset($examData['summary']['grand_total']))
                                                <span
                                                    class="text-[10px] font-bold bg-blue-100 text-blue-700 px-2 py-0.5 rounded">Total:
                                                    {{ $examData['summary']['grand_total'] }}</span>
                                                <span
                                                    class="text-[9px] font-black uppercase {{ ($examData['summary']['result'] ?? '') == 'Passed' ? 'text-green-600' : 'text-red-600' }}">
                                                    {{ $examData['summary']['result'] ?? '' }}
                                                </span>
                                            @endif
                                        </div>
                                        <button type="button" class="text-[10px] font-black text-blue-600 uppercase">Show
                                            Marks</button>
                                    </div>

                                    {{-- Marks Input Form --}}
                                    <div id="content-{{ $guest->id }}-{{ $examId }}"
                                        class="p-4 flex flex-col lg:flex-row gap-6 bg-gray-50/50" style="display: none;">
                                        <div class="lg:w-3/4">
                                            <form id="form-{{ $guest->id }}-{{ $examId }}"
                                                action="{{ route('admin.guestexam.updateMarks', [$guest->id, $examId]) }}"
                                                method="POST">
                                                @csrf @method('PATCH')
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2">
                                                    @foreach (['physics', 'chemistry', 'math', 'english', 'department'] as $sub)
                                                        @php
                                                            $subMark = $examData[$sub] ?? null;
                                                            $defaults = [
                                                                'physics' => 40,
                                                                'chemistry' => 40,
                                                                'math' => 40,
                                                                'english' => 30,
                                                                'department' => 150,
                                                            ];
                                                            $currentFullMark = $subMark['full_mark'] ?? $defaults[$sub];
                                                        @endphp
                                                        <div
                                                            class="subject-row flex items-center justify-between gap-2 p-2 bg-white rounded-lg border border-gray-200 shadow-sm">
                                                            <span
                                                                class="text-[10px] font-black uppercase text-blue-700 w-20">{{ $sub }}</span>
                                                            <div class="flex items-center gap-2">
                                                                <div class="flex flex-col">
                                                                    <label
                                                                        class="text-[7px] font-bold text-gray-400 uppercase">Full</label>
                                                                    <input type="number" step="any"
                                                                        name="subjects[{{ $sub }}][full_mark]"
                                                                        value="{{ $currentFullMark }}"
                                                                        class="full-mark w-14 border-blue-200 bg-blue-50 rounded text-[10px] p-1 font-bold text-center">
                                                                </div>
                                                                <div class="flex flex-col">
                                                                    <label
                                                                        class="text-[7px] font-bold text-gray-400 uppercase">MCQ</label>
                                                                    <input type="number" step="any"
                                                                        name="subjects[{{ $sub }}][mcq]"
                                                                        value="{{ $subMark['mcq'] ?? '' }}"
                                                                        class="mcq-input w-14 border-gray-300 rounded text-[10px] p-1 text-center">
                                                                </div>
                                                                <div class="flex flex-col">
                                                                    <label
                                                                        class="text-[7px] font-bold text-gray-400 uppercase">WR</label>
                                                                    <input type="number" step="any"
                                                                        name="subjects[{{ $sub }}][written]"
                                                                        value="{{ $subMark['written'] ?? '' }}"
                                                                        class="wr-input w-14 border-gray-300 rounded text-[10px] p-1 text-center">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </form>
                                        </div>
                                        <div class="lg:w-1/4 flex flex-col justify-center gap-3">
                                            <button type="submit" form="form-{{ $guest->id }}-{{ $examId }}"
                                                class="save-btn bg-blue-600 hover:bg-blue-800 text-white px-4 py-2 rounded-lg text-[10px] font-black transition shadow-md">
                                                SAVE MARKS
                                            </button>
                                            <button type="button"
                                                onclick="toggleExamSection('{{ $guest->id }}-{{ $examId }}')"
                                                class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-[10px] font-black">
                                                CLOSE
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="text-center py-12 bg-white rounded-xl border border-dashed border-gray-300">
                    <p class="text-gray-500 font-bold">No students found matching your criteria.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $guests->appends(request()->input())->links() }}
        </div>
    </div>

    <script>
        // ফাংশন যা সেকশন ওপেন বা ক্লোজ করবে
        function toggleExamSection(id) {
            const content = document.getElementById('content-' + id);
            const minimizedBar = document.getElementById('minimized-bar-' + id);
            const icon = document.querySelector('.toggle-icon-' + id);
            const btnText = minimizedBar.querySelector('button');

            if (content.style.display === 'none' || content.style.display === '') {
                content.style.display = 'flex';
                icon.classList.replace('fa-chevron-right', 'fa-chevron-down');
                btnText.innerText = 'Hide Marks';
                minimizedBar.classList.add('bg-blue-50');
            } else {
                content.style.display = 'none';
                icon.classList.replace('fa-chevron-down', 'fa-chevron-right');
                btnText.innerText = 'Show Marks';
                minimizedBar.classList.remove('bg-blue-50');
            }
        }

        // ইনপুট ভ্যালিডেশন লজিক
        document.querySelectorAll('.subject-row input').forEach(input => {
            input.addEventListener('input', function() {
                const row = this.closest('.subject-row');
                const container = this.closest('[id^="content-"]');
                const saveBtn = container.querySelector('.save-btn');

                const fullMark = parseFloat(row.querySelector('.full-mark').value) || 0;
                const mcq = parseFloat(row.querySelector('.mcq-input').value) || 0;
                const wr = parseFloat(row.querySelector('.wr-input').value) || 0;

                // যদি MCQ + Written Full Mark এর বেশি হয় তবে লাল বর্ডার হবে
                if ((mcq + wr) > fullMark) {
                    row.classList.add('bg-red-50', 'border-red-400');
                    row.classList.remove('border-gray-200');
                } else {
                    row.classList.remove('bg-red-50', 'border-red-400');
                    row.classList.add('border-gray-200');
                }

                // যদি কোন একটি রো তে এরর থাকে তবে সেভ বাটন ডিজেবল হবে
                const hasErrors = container.querySelectorAll('.border-red-400').length > 0;
                saveBtn.disabled = hasErrors;
                saveBtn.style.opacity = hasErrors ? '0.5' : '1';
                saveBtn.style.cursor = hasErrors ? 'not-allowed' : 'pointer';
            });
        });
    </script>

    <style>
        /* কাস্টম স্টাইল */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .subject-row {
            transition: all 0.2s;
        }
    </style>
@endsection
