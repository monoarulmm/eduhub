@extends('layouts.main')
@section('title', 'Check Participant ID')

@section('content')

    <div class="bg-slate-50 dark:bg-dark-body min-h-screen py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-2xl mx-auto">

                <!-- Main Search Card -->
                <div
                    class="bg-white dark:bg-dark-card rounded-[2.5rem] shadow-2xl shadow-primary-600/5 overflow-hidden border border-slate-100 dark:border-dark-border">

                    <!-- Header with Modern Gradient -->
                    <div class="bg-gradient-to-br from-[#667eea] to-[#764ba2] p-8 text-center text-white relative">
                        <div class="relative z-10">
                            <div
                                class="inline-flex items-center justify-center w-16 h-16 bg-white/20 backdrop-blur-md rounded-2xl mb-4 border border-white/30">
                                <i class="fas fa-ticket-alt text-3xl"></i>
                            </div>
                            <h2 class="text-2xl md:text-3xl font-black italic uppercase tracking-tight">Check Participant ID
                            </h2>
                            <p class="text-sm font-bold opacity-90 mt-2 leading-relaxed">
                                আপনি পেইড অনলাইন এক্সাম ক্রয় করার সময় Participant ID <br class="hidden md:block"> আপনার
                                কোড অনুযায়ী সার্চ করুন
                            </p>
                        </div>
                        <!-- Decorative Background Shapes -->
                        <div class="absolute -left-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
                    </div>

                    <div class="p-6 md:p-10">

                        {{-- Alert Messages --}}
                        @if (session('error'))
                            <div
                                class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 rounded-xl flex items-center gap-3">
                                <i class="fas fa-exclamation-circle text-red-500"></i>
                                <p class="text-red-700 dark:text-red-400 font-bold text-sm">{{ session('error') }}</p>
                            </div>
                        @elseif(session('success'))
                            <div
                                class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-900/20 border-l-4 border-emerald-500 rounded-xl flex items-center gap-3">
                                <i class="fas fa-check-circle text-emerald-500"></i>
                                <p class="text-emerald-700 dark:text-emerald-400 font-bold text-sm">{{ session('success') }}
                                </p>
                            </div>
                        @endif

                        {{-- Search Form --}}
                        <form action="{{ route('exam.attempt.search.result') }}" method="POST" class="mb-8">
                            @csrf
                            <div class="flex flex-col md:flex-row gap-3">
                                <div class="relative flex-grow">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-fingerprint text-slate-400"></i>
                                    </div>
                                    <input type="text" name="attempt_code"
                                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-2xl pl-11 pr-4 py-4 text-slate-800 dark:text-white font-bold focus:ring-4 focus:ring-indigo-600/10 focus:border-indigo-500 outline-none transition-all placeholder:text-slate-400"
                                        placeholder="Enter your Exam Participant ID" required>
                                </div>
                                <button type="submit"
                                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-black px-8 py-4 rounded-2xl shadow-xl shadow-indigo-600/20 transition-all active:scale-95 flex items-center justify-center gap-2 uppercase tracking-widest text-sm whitespace-nowrap">
                                    <i class="fas fa-search"></i> Search
                                </button>
                            </div>
                        </form>

                        {{-- Search Result Section --}}
                        @isset($attempt)
                            <div
                                class="animate-in fade-in zoom-in duration-500 bg-slate-50 dark:bg-slate-900/50 rounded-3xl p-6 border border-slate-100 dark:border-dark-border">
                                <div
                                    class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b border-slate-200 dark:border-dark-border pb-4 mb-4">
                                    <h5
                                        class="text-lg font-black text-indigo-600 dark:text-indigo-400 uppercase tracking-tight">
                                        {{ $exam->title ?? 'Unknown Exam' }}
                                    </h5>
                                    @if ($attempt->payment_status == 'paid')
                                        <span
                                            class="inline-flex items-center gap-2 px-4 py-1.5 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 text-[10px] font-black uppercase rounded-full border border-emerald-200 dark:border-emerald-800">
                                            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span> Paid
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-2 px-4 py-1.5 bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 text-[10px] font-black uppercase rounded-full border border-amber-200 dark:border-amber-800">
                                            <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span> Pending
                                        </span>
                                    @endif
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="space-y-1">
                                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Candidate
                                            Name</span>
                                        <p class="text-slate-800 dark:text-white font-bold">{{ $attempt->guest_name }}</p>
                                    </div>
                                    <div class="space-y-1">
                                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Phone
                                            Number</span>
                                        <p class="text-slate-800 dark:text-white font-bold">{{ $attempt->guest_phone }}</p>
                                    </div>
                                    <div class="md:col-span-2 mt-2 pt-4 border-t border-slate-200/50 dark:border-dark-border">
                                        <div
                                            class="flex justify-between items-center bg-white dark:bg-dark-card p-4 rounded-2xl border border-slate-100 dark:border-dark-border">
                                            <span class="text-xs font-bold text-slate-500 uppercase">Attempt Code</span>
                                            <span
                                                class="text-xl font-black text-indigo-600 tracking-wider">{{ $attempt->attempt_code }}</span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Exam Start or Pending Message --}}
                                <div class="mt-8">
                                    @if ($attempt->payment_status === 'paid')
                                        <a href="{{ route('guest.exam.take', $exam->id) }}"
                                            class="w-full inline-flex items-center justify-center gap-3 bg-emerald-600 hover:bg-emerald-700 text-white font-black py-4 px-8 rounded-2xl shadow-xl shadow-emerald-600/20 transition-all active:scale-95 uppercase tracking-widest text-sm">
                                            <i class="fas fa-rocket"></i> Start Exam Now
                                        </a>
                                    @else
                                        <div
                                            class="flex items-start gap-4 bg-amber-50 dark:bg-amber-900/10 p-5 rounded-2xl border border-amber-100 dark:border-amber-900/30">
                                            <i class="fas fa-hourglass-half text-amber-500 mt-1"></i>
                                            <p class="text-xs text-amber-700 dark:text-amber-400 font-bold leading-relaxed">
                                                পেমেন্টটি এখনও পেন্ডিং আছে। অ্যাডমিন অ্যাপ্রুভ করার পর আপনি পরীক্ষা শুরু করতে
                                                পারবেন। অনুগ্রহ করে কিছুক্ষণ পর আবার চেক করুন।
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endisset

                    </div>
                </div>

                <p class="text-center mt-10 text-[10px] text-slate-400 font-bold uppercase tracking-[0.3em]">
                    Registry ID Lookup System
                </p>
            </div>
        </div>
    </div>
@endsection
