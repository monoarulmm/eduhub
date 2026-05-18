@extends('layouts.main')
@section('title', 'Find Result by Exam ID')

@section('content')

    <div class="bg-slate-50 dark:bg-dark-body min-h-screen py-12">
        <div class="container mx-auto px-4 max-w-5xl">

            <!-- Main Card -->
            <div
                class="bg-white dark:bg-dark-card rounded-[2rem] shadow-xl overflow-hidden border border-slate-100 dark:border-dark-border">

                <!-- Header Section -->
                <div class="bg-primary-600 p-6 md:p-8 text-center relative overflow-hidden">
                    <!-- Abstract Background Pattern -->
                    <div class="absolute inset-0 opacity-10 pointer-events-none">
                        <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                            <path d="M0 100 C 20 0 50 0 100 100 Z" fill="white"></path>
                        </svg>
                    </div>

                    <div class="relative z-10">
                        <div
                            class="inline-flex items-center justify-center w-16 h-16 bg-white/20 backdrop-blur-md rounded-2xl mb-4 border border-white/30">
                            <i class="fas fa-file-invoice text-white text-3xl"></i>
                        </div>
                        <h2 class="text-2xl md:text-3xl font-black text-white italic tracking-tight uppercase">
                            MCQ Result <span class="text-yellow-300">Overview</span>
                        </h2>
                    </div>
                </div>

                <div class="p-6 md:p-10">

                    {{-- Flash Messages --}}
                    @if (session('error'))
                        <div
                            class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 rounded-xl flex items-center gap-3">
                            <i class="fas fa-exclamation-circle text-red-500"></i>
                            <p class="text-red-700 dark:text-red-400 font-bold text-sm">{{ session('error') }}</p>
                        </div>
                    @endif

                    @isset($attempt)
                        <!-- Student/Guest Profile Section -->
                        <div
                            class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10 bg-slate-50 dark:bg-slate-900/50 p-6 rounded-[2rem] border border-slate-100 dark:border-dark-border relative">
                            <div
                                class="col-span-full border-b border-slate-200 dark:border-dark-border pb-4 mb-2 flex items-center justify-between">
                                <h4
                                    class="font-black text-slate-800 dark:text-white uppercase text-sm tracking-widest flex items-center gap-2">
                                    <i class="fas fa-user-graduate text-primary-600"></i> Examinee Info
                                </h4>
                                <span
                                    class="bg-primary-600 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-tighter">
                                    {{ $attempt->exam->title ?? 'Exam' }}
                                </span>
                            </div>

                            <div class="space-y-3">
                                @if ($attempt->student_id)
                                    <div class="flex flex-col">
                                        <span class="text-[10px] uppercase font-black text-slate-400">Student Name</span>
                                        <span
                                            class="text-slate-800 dark:text-white font-bold">{{ $attempt->student->name ?? '-' }}</span>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-[10px] uppercase font-black text-slate-400">Student ID</span>
                                        <span
                                            class="text-primary-600 font-black">{{ $attempt->student->stu_id ?? 'N/A' }}</span>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-[10px] uppercase font-black text-slate-400">Course & Batch</span>
                                        <span class="text-slate-800 dark:text-white font-bold">
                                            {{ $attempt->student->batch->course->name ?? 'N/A' }}
                                            ({{ $attempt->student->batch->name ?? 'N/A' }})
                                        </span>
                                    </div>
                                @else
                                    <div class="flex flex-col">
                                        <span class="text-[10px] uppercase font-black text-slate-400">Guest Name</span>
                                        <span
                                            class="text-slate-800 dark:text-white font-bold">{{ $attempt->guest_name ?? '-' }}</span>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-[10px] uppercase font-black text-slate-400">Contact Details</span>
                                        <span class="text-slate-600 dark:text-slate-300 font-medium text-sm">
                                            {{ $attempt->guest_email ?? '-' }} | {{ $attempt->guest_phone ?? '-' }}
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <div
                                class="bg-white dark:bg-dark-card p-5 rounded-2xl border border-slate-200 dark:border-dark-border flex flex-col justify-center text-center">
                                <span class="text-[10px] uppercase font-black text-slate-400 mb-2">Final Search ID (Keep
                                    this)</span>
                                <div
                                    class="text-xl font-black text-primary-600 tracking-widest border-2 border-dashed border-primary-600/30 py-2 rounded-xl bg-primary-50 dark:bg-primary-950/20">
                                    {{ $attempt->attempt_code ?? 'N/A' }}
                                </div>
                                <p class="text-[9px] text-slate-400 mt-3 italic font-medium leading-tight uppercase">
                                    Use this ID to search and download your official result sheet.
                                </p>
                            </div>
                        </div>

                        <!-- MCQ Table Section -->
                        @if ($attempt->answers->isEmpty())
                            <div
                                class="text-center py-12 bg-slate-50 dark:bg-slate-900/30 rounded-3xl border border-dashed border-slate-200 dark:border-dark-border">
                                <i class="fas fa-search text-3xl text-slate-300 mb-3"></i>
                                <p class="text-slate-500 font-bold uppercase tracking-widest text-sm">No MCQ answers found.</p>
                            </div>
                        @else
                            <div class="overflow-hidden rounded-3xl border border-slate-100 dark:border-dark-border shadow-sm">
                                <table class="w-full text-left border-collapse">
                                    <thead class="bg-slate-100 dark:bg-slate-800">
                                        <tr>
                                            <th
                                                class="px-6 py-4 text-[10px] font-black uppercase text-slate-500 tracking-widest text-center w-16">
                                                SL</th>
                                            <th
                                                class="px-6 py-4 text-[10px] font-black uppercase text-slate-500 tracking-widest">
                                                Question Details</th>
                                            <th
                                                class="px-6 py-4 text-[10px] font-black uppercase text-slate-500 tracking-widest">
                                                Your Choice</th>
                                            <th
                                                class="px-6 py-4 text-[10px] font-black uppercase text-slate-500 tracking-widest">
                                                Correct</th>
                                            <th
                                                class="px-6 py-4 text-[10px] font-black uppercase text-slate-500 tracking-widest text-center">
                                                Marks</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 dark:divide-dark-border">
                                        @foreach ($attempt->answers as $index => $ans)
                                            <tr
                                                class="bg-white dark:bg-dark-card hover:bg-slate-50 dark:hover:bg-slate-900/50 transition-colors">
                                                <td class="px-6 py-5 text-center font-bold text-slate-400 text-sm">
                                                    {{ $index + 1 }}</td>
                                                <td class="px-6 py-5">
                                                    <p
                                                        class="text-sm font-bold text-slate-800 dark:text-slate-200 leading-snug">
                                                        {{ Str::limit($ans->question->question ?? '-', 100) }}
                                                    </p>
                                                </td>
                                                <td class="px-6 py-5">
                                                    <div class="flex items-center gap-2">
                                                        <span
                                                            class="text-sm font-semibold {{ $ans->is_correct ? 'text-emerald-600' : 'text-red-500' }}">
                                                            {{ $ans->answer ?? '-' }}
                                                        </span>
                                                        @if ($ans->is_correct)
                                                            <span
                                                                class="w-5 h-5 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 rounded-full flex items-center justify-center text-[10px]">
                                                                <i class="fas fa-check"></i>
                                                            </span>
                                                        @elseif($ans->is_correct === false)
                                                            <span
                                                                class="w-5 h-5 bg-red-100 dark:bg-red-900/30 text-red-500 rounded-full flex items-center justify-center text-[10px]">
                                                                <i class="fas fa-times"></i>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="px-6 py-5">
                                                    <span
                                                        class="bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-400 text-[11px] font-black px-3 py-1 rounded-lg border border-slate-200 dark:border-dark-border">
                                                        {{ $ans->question->correct_answer ?? '-' }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-5 text-center">
                                                    <span
                                                        class="font-black text-slate-800 dark:text-white">{{ $ans->marks_awarded ?? 0 }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="bg-primary-600/5 dark:bg-primary-950/20 border-t-2 border-primary-600/20">
                                        <tr>
                                            <td colspan="4" class="px-6 py-5 text-right">
                                                <span class="text-xs font-black uppercase text-slate-500 tracking-widest">Total
                                                    MCQ Marks Secured:</span>
                                            </td>
                                            <td class="px-6 py-5 text-center">
                                                <span class="text-2xl font-black text-primary-600">{{ $totalMarks }}</span>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        @endif
                    @else
                        <!-- No Result State -->
                        <div
                            class="text-center py-20 bg-slate-50 dark:bg-slate-900/30 rounded-[2rem] border-2 border-dashed border-slate-200 dark:border-dark-border">
                            <div
                                class="w-24 h-24 bg-white dark:bg-dark-card rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm border border-slate-100 dark:border-dark-border">
                                <i class="fas fa-search-minus text-4xl text-slate-300"></i>
                            </div>
                            <h4 class="text-xl font-black text-slate-800 dark:text-white uppercase tracking-tight">No Result
                                Found</h4>
                            <p class="text-slate-400 text-sm mt-2 max-w-xs mx-auto">Please double-check your Exam ID/Attempt
                                Code and try again.</p>

                            <a href="{{ url()->previous() }}"
                                class="mt-8 inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-black py-3 px-8 rounded-xl transition-all active:scale-95 text-xs uppercase tracking-widest shadow-lg shadow-primary-600/20">
                                <i class="fas fa-arrow-left"></i> Go Back
                            </a>
                        </div>
                    @endisset

                </div>
            </div>

            <!-- Footer Info -->
            <p class="text-center mt-8 text-[11px] text-slate-400 font-bold uppercase tracking-[0.2em]">
                Generated by Examination Management System
            </p>
        </div>
    </div>
@endsection
