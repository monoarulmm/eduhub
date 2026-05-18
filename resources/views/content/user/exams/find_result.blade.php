@extends('layouts.main')
@section('title', 'Find Result by Result Code')

@section('content')

    <div class="bg-slate-50 dark:bg-dark-body min-h-screen py-12">
        <div class="container mx-auto px-4 max-w-4xl">

            <!-- Search Card -->
            <div
                class="bg-white dark:bg-dark-card rounded-[2.5rem] shadow-xl overflow-hidden border border-slate-100 dark:border-dark-border mb-8">

                <!-- Header -->
                <div class="bg-yellow-400 p-6 md:p-8 text-center relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="inline-flex items-center justify-center w-12 h-12 bg-black/10 rounded-xl mb-3">
                            <i class="fas fa-search text-black text-xl"></i>
                        </div>
                        <h4 class="text-lg md:text-xl font-bold text-black italic leading-tight"
                            style="font-family:'Vrinda', sans-serif;">
                            🔍 অনলাইনে পরীক্ষা দেওয়ার পর যে আইডি দেওয়া হয়েছে, সেই আইডি দিয়ে আপনার রেজাল্ট সার্চ করুন
                        </h4>
                    </div>
                </div>

                <div class="p-8">
                    {{-- Alert Messages --}}
                    @if (session('error'))
                        <div
                            class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 rounded-xl flex items-center gap-3">
                            <i class="fas fa-exclamation-circle text-red-500"></i>
                            <p class="text-red-700 dark:text-red-400 font-bold text-sm">{{ session('error') }}</p>
                        </div>
                    @endif

                    @if (session('success'))
                        <div
                            class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-900/20 border-l-4 border-emerald-500 rounded-xl flex items-center gap-3">
                            <i class="fas fa-check-circle text-emerald-500"></i>
                            <p class="text-emerald-700 dark:text-emerald-400 font-bold text-sm">{{ session('success') }}</p>
                        </div>
                    @endif

                    {{-- Search Form --}}
                    <form method="POST" action="{{ route('exam.result.search') }}" class="max-w-2xl mx-auto">
                        @csrf
                        <div class="flex flex-col md:flex-row gap-3">
                            <div class="relative flex-grow">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-fingerprint text-slate-400"></i>
                                </div>
                                <input type="text" name="result_code"
                                    class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-2xl pl-11 pr-4 py-4 text-slate-800 dark:text-white font-bold focus:ring-4 focus:ring-primary-600/20 focus:border-primary-600 outline-none transition-all"
                                    placeholder="Enter your Examination ID" required>
                            </div>
                            <button type="submit"
                                class="bg-primary-600 hover:bg-primary-700 text-white font-black px-10 py-4 rounded-2xl shadow-lg shadow-primary-600/20 transition-all active:scale-95 uppercase tracking-widest text-sm">
                                Find Result
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Result Display Section --}}
            @isset($result)
                <div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
                    <!-- Result Found Header -->
                    <div
                        class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6 bg-emerald-50 dark:bg-emerald-900/10 p-5 rounded-3xl border border-emerald-100 dark:border-emerald-900/30">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 bg-emerald-500 rounded-full flex items-center justify-center text-white shadow-lg shadow-emerald-500/30">
                                <i class="fas fa-check text-sm"></i>
                            </div>
                            <div>
                                <h5 class="text-emerald-700 dark:text-emerald-400 font-black uppercase text-sm tracking-tight">
                                    Result Found</h5>
                                <p class="text-slate-500 dark:text-slate-400 text-xs font-bold">
                                    {{ $result->exam->title ?? 'Exam' }}</p>
                            </div>
                        </div>

                        <a href="{{ route('exam.result.pdf', $result->id) }}" target="_blank"
                            class="inline-flex items-center gap-2 bg-white dark:bg-dark-card text-primary-600 border border-primary-100 dark:border-dark-border px-6 py-2.5 rounded-xl font-bold text-xs hover:bg-primary-600 hover:text-white transition-all shadow-sm">
                            <i class="fas fa-file-pdf"></i> Download PDF Report
                        </a>
                    </div>

                    <!-- Candidate Information Card -->
                    <div
                        class="bg-white dark:bg-dark-card rounded-[2.5rem] shadow-xl border border-slate-100 dark:border-dark-border overflow-hidden">
                        <div
                            class="bg-slate-50 dark:bg-slate-900/50 px-8 py-4 border-b border-slate-100 dark:border-dark-border">
                            <h5 class="text-[10px] uppercase font-black text-slate-400 tracking-[0.2em]">Candidate Information
                            </h5>
                        </div>

                        <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Left Column -->
                            <div class="space-y-4">
                                <div class="flex flex-col">
                                    <span class="text-[10px] font-black text-slate-400 uppercase">Full Name</span>
                                    <span
                                        class="text-slate-800 dark:text-white font-bold text-lg">{{ $result->student_id ? $result->student->name ?? '-' : $result->guest_name ?? '-' }}</span>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-[10px] font-black text-slate-400 uppercase">Email Address</span>
                                    <span
                                        class="text-slate-600 dark:text-slate-300 font-medium">{{ $result->student_id ? $result->student->email ?? '-' : $result->guest_email ?? '-' }}</span>
                                </div>
                                @if ($result->student_id)
                                    <div class="grid grid-cols-2 gap-4 pt-2">
                                        <div class="flex flex-col">
                                            <span class="text-[10px] font-black text-slate-400 uppercase">Student ID</span>
                                            <span
                                                class="text-primary-600 font-black">{{ $result->student->stu_id ?? '-' }}</span>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-[10px] font-black text-slate-400 uppercase">Batch</span>
                                            <span
                                                class="text-slate-800 dark:text-white font-bold">{{ $result->student->batch->name ?? '-' }}</span>
                                        </div>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-[10px] font-black text-slate-400 uppercase">Course</span>
                                        <span
                                            class="text-slate-800 dark:text-white font-bold">{{ $result->student->batch->course->name ?? '-' }}</span>
                                    </div>
                                @else
                                    <div class="flex flex-col">
                                        <span class="text-[10px] font-black text-slate-400 uppercase">Phone Number</span>
                                        <span
                                            class="text-slate-800 dark:text-white font-bold">{{ $result->guest_phone ?? '-' }}</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Right Column (Score Card) -->
                            <div
                                class="bg-primary-50 dark:bg-primary-950/20 rounded-3xl p-6 border border-primary-100 dark:border-primary-900/30 flex flex-col justify-center relative overflow-hidden">
                                <div class="relative z-10 space-y-4">
                                    <div
                                        class="flex justify-between items-center border-b border-primary-200/50 dark:border-primary-800/50 pb-3">
                                        <span class="text-xs font-bold text-primary-700 dark:text-primary-400 uppercase">Result
                                            Code</span>
                                        <span
                                            class="font-black text-primary-900 dark:text-white">{{ $result->result_code }}</span>
                                    </div>
                                    <div
                                        class="flex justify-between items-center border-b border-primary-200/50 dark:border-primary-800/50 pb-3">
                                        <span class="text-xs font-bold text-primary-700 dark:text-primary-400 uppercase">Total
                                            Exam Marks</span>
                                        <span
                                            class="font-black text-primary-900 dark:text-white">{{ $result->exam->questions->sum('marks') ?? '-' }}</span>
                                    </div>
                                    <div class="flex justify-between items-center pt-2">
                                        <span
                                            class="text-xs font-bold text-primary-700 dark:text-primary-400 uppercase tracking-wider">Marks
                                            Obtained</span>
                                        <span
                                            class="text-3xl font-black text-emerald-600 dark:text-emerald-400">{{ $result->marks ?? 0 }}</span>
                                    </div>
                                </div>
                                <!-- Background Icon -->
                                <i class="fas fa-award absolute -right-4 -bottom-4 text-8xl text-primary-600/10 rotate-12"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            <p class="text-center mt-10 text-[10px] text-slate-400 font-bold uppercase tracking-[0.3em]">
                Examination Registry System
            </p>
        </div>
    </div>
@endsection
