@extends('layouts.main')
@section('title', 'Exam Payment')

@section('content')

    <div class="bg-slate-50 dark:bg-dark-body min-h-screen py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-2xl mx-auto">

                <!-- Payment Card -->
                <div
                    class="bg-white dark:bg-dark-card rounded-[2.5rem] shadow-2xl overflow-hidden border border-slate-100 dark:border-dark-border">

                    <!-- Header with Gradient -->
                    <div class="bg-gradient-to-br from-[#ff6b6b] to-[#ff8e53] p-8 text-center text-white relative">
                        <div class="relative z-10">
                            <div
                                class="inline-flex items-center justify-center w-16 h-16 bg-white/20 backdrop-blur-md rounded-2xl mb-4 border border-white/30">
                                <i class="fas fa-credit-card text-3xl text-white"></i>
                            </div>
                            <h2 class="text-2xl md:text-3xl font-black italic uppercase tracking-tight">Pay for
                                {{ $exam->title }}</h2>
                            <div
                                class="mt-2 inline-block bg-black/10 backdrop-blur-sm px-4 py-1 rounded-full border border-white/10">
                                <p class="text-sm font-bold tracking-widest uppercase">Exam Fee: <span
                                        class="text-yellow-300">{{ $exam->fee }}৳</span></p>
                            </div>
                        </div>
                        <!-- Decorative Circle -->
                        <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
                    </div>

                    <div class="p-6 md:p-10">

                        {{-- Status Alerts --}}
                        @if (session('success'))
                            <div
                                class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-900/20 border-l-4 border-emerald-500 rounded-xl text-emerald-700 dark:text-emerald-400 font-bold text-center">
                                <i class="fas fa-check-circle mr-2 text-emerald-500"></i> {{ session('success') }}
                            </div>
                        @elseif (session('info'))
                            <div
                                class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 rounded-xl text-blue-700 dark:text-blue-400 font-bold text-center">
                                <i class="fas fa-info-circle mr-2 text-blue-500"></i> {{ session('info') }}
                            </div>
                        @elseif (session('error'))
                            <div
                                class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 rounded-xl text-red-700 dark:text-red-400 font-bold text-center">
                                <i class="fas fa-exclamation-triangle mr-2 text-red-500"></i> {{ session('error') }}
                            </div>
                        @endif

                        {{-- Payment Verification Logic --}}
                        @if (isset($attempt))
                            @if ($attempt->payment_status === 'paid')
                                <div class="text-center space-y-6 py-4">
                                    <div
                                        class="w-20 h-20 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 rounded-full flex items-center justify-center mx-auto shadow-lg shadow-emerald-500/20">
                                        <i class="fas fa-check-double text-3xl"></i>
                                    </div>
                                    <div class="space-y-2">
                                        <h4
                                            class="text-xl font-black text-slate-800 dark:text-white uppercase tracking-tight">
                                            Payment Verified!</h4>
                                        <p class="text-slate-500 dark:text-slate-400 font-bold">আপনার Participant ID:</p>
                                        <div
                                            class="text-3xl font-black text-primary-600 tracking-[0.2em] bg-primary-50 dark:bg-primary-950/30 py-4 rounded-2xl border-2 border-dashed border-primary-200 dark:border-primary-800">
                                            {{ $attempt->attempt_code }}
                                        </div>
                                    </div>
                                    <div
                                        class="bg-red-50 dark:bg-red-900/10 p-4 rounded-2xl border border-red-100 dark:border-red-900/30">
                                        <p
                                            class="text-xs text-red-600 dark:text-red-400 font-black uppercase leading-relaxed">
                                            ⚠️ এই আইডিটি সংরক্ষণ করুন। এটি ভুলে গেলে আপনি পরীক্ষায় অংশগ্রহণ করতে পারবেন না।
                                        </p>
                                    </div>
                                    <a href="{{ route('guest.exam.take', $exam->id) }}"
                                        class="inline-flex items-center gap-3 bg-emerald-600 hover:bg-emerald-700 text-white font-black py-4 px-10 rounded-2xl shadow-xl shadow-emerald-600/20 transition-all active:scale-95 uppercase tracking-widest text-sm">
                                        <i class="fas fa-rocket"></i> Start Exam
                                    </a>
                                </div>
                            @elseif($attempt->payment_status === 'pending')
                                <div class="text-center py-10 space-y-4">
                                    <div
                                        class="w-16 h-16 bg-amber-100 dark:bg-amber-900/30 text-amber-600 rounded-full flex items-center justify-center mx-auto animate-pulse">
                                        <i class="fas fa-hourglass-half text-2xl"></i>
                                    </div>
                                    <h4 class="text-xl font-black text-slate-800 dark:text-white uppercase tracking-tight">
                                        Payment Pending</h4>
                                    <p class="text-slate-500 dark:text-slate-400 font-medium">আপনার পেমেন্টটি অ্যাডমিন
                                        ভেরিফিকেশনের জন্য অপেক্ষমান রয়েছে।</p>
                                </div>
                            @endif
                        @else
                            {{-- QR + Payment Form --}}
                            <div class="flex flex-col items-center mb-8 text-center">
                                <div
                                    class="p-3 bg-white dark:bg-slate-800 rounded-3xl shadow-xl border border-slate-100 dark:border-dark-border mb-4">
                                    <img src="{{ asset('images/bKash-QR.png') }}" alt="bKash QR"
                                        class="w-36 h-36 object-contain rounded-2xl">
                                </div>
                                <div class="space-y-1">
                                    <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Scan to Pay via
                                        bKash</p>
                                    <p class="text-lg font-black text-slate-800 dark:text-white">Merchant No: <span
                                            class="text-[#D12053]">01601612745</span></p>
                                </div>
                            </div>

                            <form action="{{ route('confirm.payment', $exam->id) }}" method="POST" class="space-y-5">
                                @csrf

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label
                                            class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-2 tracking-widest">Your
                                            Full Name</label>
                                        <input type="text" name="guest_name" required
                                            class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-2xl px-5 py-4 text-slate-800 dark:text-white font-bold focus:ring-4 focus:ring-primary-600/10 focus:border-primary-600 outline-none transition-all"
                                            placeholder="Full Name">
                                    </div>
                                    <div>
                                        <label
                                            class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-2 tracking-widest">Your
                                            Phone</label>
                                        <input type="text" name="guest_phone" required
                                            class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-2xl px-5 py-4 text-slate-800 dark:text-white font-bold focus:ring-4 focus:ring-primary-600/10 focus:border-primary-600 outline-none transition-all"
                                            placeholder="017XXXXXXXX">
                                    </div>
                                </div>

                                <div>
                                    <label
                                        class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-2 tracking-widest">Payment
                                        Number / Reference</label>
                                    <input type="text" name="payment_number" required
                                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-2xl px-5 py-4 text-slate-800 dark:text-white font-bold focus:ring-4 focus:ring-primary-600/10 focus:border-primary-600 outline-none transition-all"
                                        placeholder="বিকাশ নম্বর অথবা রেফারেন্স">
                                </div>

                                <div>
                                    <label
                                        class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-2 tracking-widest">Transaction
                                        ID (TrxID)</label>
                                    <input type="text" name="transaction_id" required
                                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-2xl px-5 py-4 text-slate-800 dark:text-white font-bold focus:ring-4 focus:ring-primary-600/10 focus:border-primary-600 outline-none transition-all"
                                        placeholder="TrxID (e.g. A1B2C3D4)">
                                </div>

                                <button type="submit"
                                    class="w-full bg-[#D12053] hover:bg-[#b01b46] text-white font-black py-5 rounded-2xl shadow-xl shadow-[#D12053]/20 transition-all active:scale-95 uppercase tracking-[0.2em] text-sm flex items-center justify-center gap-3">
                                    <i class="fas fa-check-circle"></i> Submit Payment Info
                                </button>
                            </form>
                        @endif

                    </div>
                </div>

                <p class="text-center mt-8 text-[10px] text-slate-400 font-bold uppercase tracking-[0.3em]">
                    Examination Registry Payment Portal
                </p>
            </div>
        </div>
    </div>
@endsection
