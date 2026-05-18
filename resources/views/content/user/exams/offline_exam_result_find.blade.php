@extends('layouts.main')
@section('title', 'Search Result by Admit Code')

@section('content')
    <div class="bg-slate-50 dark:bg-dark-body min-h-[80vh] flex items-center justify-center py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-xl mx-auto">

                <!-- Search Card -->
                <div
                    class="bg-white dark:bg-dark-card rounded-[2.5rem] shadow-2xl shadow-primary-600/10 overflow-hidden border border-slate-100 dark:border-dark-border">

                    <!-- Premium Yellow Header -->
                    <div class="bg-yellow-400 p-8 md:p-10 text-center relative overflow-hidden">
                        <div class="relative z-10">
                            <div
                                class="inline-flex items-center justify-center w-16 h-16 bg-black/10 rounded-2xl mb-4 border border-black/5">
                                <i class="fas fa-search text-black text-2xl"></i>
                            </div>
                            <h4
                                class="text-lg md:text-xl font-black text-black leading-tight italic uppercase tracking-tighter">
                                এডমিট কার্ড অনুযায়ী যে কোড দেওয়া হয়েছে, <br> সেই আইডি দিয়ে আপনার রেজাল্ট সার্চ করুন
                            </h4>
                        </div>
                        <!-- Decorative Abstract Shapes -->
                        <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/20 rounded-full blur-3xl"></div>
                        <div class="absolute -left-10 -bottom-10 w-32 h-32 bg-black/5 rounded-full blur-2xl"></div>
                    </div>

                    <div class="p-8 md:p-10">

                        {{-- Alert Messages --}}
                        @if (session('error'))
                            <div
                                class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 rounded-xl flex items-center gap-3 animate-pulse">
                                <i class="fas fa-exclamation-triangle text-red-500"></i>
                                <p class="text-red-700 dark:text-red-400 font-bold text-sm">{{ session('error') }}</p>
                            </div>
                        @endif

                        @if (session('success'))
                            <div
                                class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-900/20 border-l-4 border-emerald-500 rounded-xl flex items-center gap-3">
                                <i class="fas fa-check-circle text-emerald-500"></i>
                                <p class="text-emerald-700 dark:text-emerald-400 font-bold text-sm">{{ session('success') }}
                                </p>
                            </div>
                        @endif

                        {{-- Search Form --}}
                        <form action="{{ route('result.pdf') }}" method="GET" class="space-y-6">
                            <div class="relative group">
                                <label
                                    class="block text-[10px] uppercase font-black text-slate-400 mb-2 ml-2 tracking-[0.2em]">
                                    Enter Your Admit Code
                                </label>

                                <div class="flex flex-col gap-4">
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                            <i
                                                class="fas fa-id-badge text-slate-400 group-focus-within:text-primary-600 transition-colors"></i>
                                        </div>
                                        <input type="text" name="admit_code"
                                            class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-2xl pl-12 pr-4 py-5 text-slate-800 dark:text-white font-black focus:ring-4 focus:ring-primary-600/10 focus:border-primary-600 outline-none transition-all placeholder:text-slate-400 tracking-wider"
                                            placeholder="Example: AD-123456" required>
                                    </div>

                                    <button type="submit"
                                        class="w-full bg-primary-600 hover:bg-primary-700 text-white font-black py-5 rounded-2xl shadow-xl shadow-primary-600/20 transition-all active:scale-[0.98] flex items-center justify-center gap-3 uppercase tracking-[0.2em] text-sm">
                                        <span>View Result</span>
                                        <i class="fas fa-chevron-right text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </form>

                        <!-- Informational Footer -->
                        <div class="mt-10 pt-8 border-t border-slate-100 dark:border-dark-border">
                            <div class="bg-slate-50 dark:bg-slate-900/50 p-4 rounded-2xl flex items-start gap-4">
                                <div class="bg-primary-600/10 p-2 rounded-lg">
                                    <i class="fas fa-info-circle text-primary-600"></i>
                                </div>
                                <p class="text-[11px] leading-relaxed font-bold text-slate-500 dark:text-slate-400 italic">
                                    আপনার কোডটি খুঁজে না পেলে এডমিট কার্ডটি পুনরায় চেক করুন অথবা কতৃপক্ষের সাথে সরাসরি
                                    যোগাযোগ করুন।
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Footer Tag -->
                <div class="text-center mt-10">
                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-[0.4em] opacity-60">
                        Result Management System
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
