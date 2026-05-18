@extends('layouts.main')

@section('title', 'My Courses')

@section('content')

    <div class="py-12 bg-slate-50 dark:bg-dark-body min-h-screen">
        <div class="container mx-auto px-4 max-w-7xl">

            <!-- Section Header -->
            <div class="text-center mb-10">
                <h2
                    class="text-3xl md:text-4xl font-black text-slate-800 dark:text-white flex items-center justify-center gap-3">
                    <i class="fas fa-book-reader text-primary-600"></i>
                    My Courses
                </h2>
                <div class="mx-auto w-20 h-1.5 bg-primary-600 rounded-full mt-4"></div>
            </div>

            {{-- Flash Messages --}}
            <div class="max-w-3xl mx-auto mb-8">
                @if (session('success'))
                    <div
                        class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-xl shadow-sm mb-4 flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-3"></i>
                            <p class="font-bold">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif
                @if (session('error'))
                    <div
                        class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-xl shadow-sm mb-4 flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-3"></i>
                            <p class="font-bold">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif
            </div>

            @if ($enrolledCourses->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($enrolledCourses as $course)
                        <div
                            class="bg-white dark:bg-dark-card rounded-[2rem] border border-slate-100 dark:border-dark-border shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col">

                            <!-- Card Header -->
                            <div class="bg-gradient-to-r from-primary-600 to-indigo-600 p-5">
                                <h5 class="text-white font-bold text-lg flex items-center gap-2">
                                    <i class="fas fa-user-circle opacity-80"></i>
                                    {{ $course->name ?? 'N/A' }}
                                </h5>
                            </div>

                            <!-- Card Body -->
                            <div class="p-6 flex-grow space-y-3">
                                <div class="flex items-center gap-3 text-slate-600 dark:text-slate-400">
                                    <i class="fas fa-envelope w-5 text-primary-500"></i>
                                    <span class="text-sm font-medium">{{ $course->email ?? 'N/A' }}</span>
                                </div>
                                <div class="flex items-center gap-3 text-slate-600 dark:text-slate-400">
                                    <i class="fas fa-phone w-5 text-primary-500"></i>
                                    <span class="text-sm font-medium">{{ $course->phone ?? 'N/A' }}</span>
                                </div>
                                <div class="flex items-center gap-3 text-slate-600 dark:text-slate-400">
                                    <i class="fas fa-layer-group w-5 text-primary-500"></i>
                                    <span class="text-sm font-medium">Batch: {{ $course->batch->name ?? 'N/A' }}</span>
                                </div>
                                <div class="flex items-center gap-3 text-slate-600 dark:text-slate-400">
                                    <i class="fas fa-graduation-cap w-5 text-primary-500"></i>
                                    <span class="text-sm font-medium italic">Course:
                                        {{ $course->batch->course->name ?? 'N/A' }}</span>
                                </div>
                                <div class="flex items-center gap-3 text-slate-600 dark:text-slate-400">
                                    <i class="fas fa-calendar-alt w-5 text-primary-500"></i>
                                    <span class="text-sm font-medium uppercase tracking-tighter">Enrolled:
                                        {{ $course->created_at->format('d M, Y') }}</span>
                                </div>

                                <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800">
                                    <div class="text-2xl font-black text-primary-600">
                                        ৳{{ number_format($course->batch->offer_price ?? 0, 0) }}
                                    </div>
                                </div>
                            </div>

                            <!-- Card Footer / Payment Logic -->
                            <div
                                class="p-6 bg-slate-50 dark:bg-slate-900/50 border-t border-slate-100 dark:border-dark-border">
                                @if ($course->status === 'paid')
                                    @php
                                        $admissionCompleted = \App\Models\Studentadmit::where(
                                            'email',
                                            $course->email,
                                        )->exists();
                                    @endphp

                                    @if ($admissionCompleted)
                                        <div
                                            class="text-emerald-600 dark:text-emerald-400 mb-4 text-xs font-bold leading-relaxed">
                                            🎉 আপনি ভর্তি ফর্ম সম্পূর্ণ করেছেন। SMS এর মাধ্যমে Student ID ও Password পেলে
                                            লগইন করুন।
                                        </div>
                                        <a href="{{ route('login') }}"
                                            class="w-full bg-primary-600 hover:bg-primary-700 text-white font-black py-3 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2">
                                            <i class="fas fa-sign-in-alt"></i> Login Now
                                        </a>
                                    @else
                                        <div
                                            class="text-emerald-600 dark:text-emerald-400 mb-4 text-xs font-bold leading-relaxed">
                                            ✅ পেমেন্ট সফল হয়েছে। এখন ভর্তি ফর্মটি পূরণ করুন।
                                        </div>
                                        <a href="{{ url('user/admission') }}"
                                            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-black py-3 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2">
                                            <i class="fas fa-file-signature"></i> ভর্তি ফর্ম পূরণ
                                        </a>
                                    @endif
                                @elseif($course->payment_number && $course->transaction_id)
                                    <div
                                        class="text-center text-primary-600 font-bold py-4 bg-primary-50 dark:bg-primary-900/20 rounded-2xl border border-primary-100 dark:border-primary-800/30">
                                        <i class="fas fa-hourglass-half animate-pulse mr-2"></i> পেমেন্টটি পেন্ডিং আছে...
                                    </div>
                                @else
                                    {{-- bKash Payment Form --}}
                                    <div
                                        class="bg-pink-50 dark:bg-pink-900/10 border border-pink-100 dark:border-pink-800/30 rounded-2xl p-4 mb-4 text-center">
                                        <h6 class="text-pink-600 font-black text-sm mb-3">📱 পেমেন্ট করুন (বিকাশ)</h6>
                                        <img src="{{ asset('images/bKash-QR.png') }}"
                                            class="mx-auto w-32 h-32 object-contain rounded-xl mb-3 border-2 border-white shadow-sm"
                                            alt="QR">
                                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-2">এই নাম্বারে পেমেন্ট
                                            করে নিচের তথ্য দিন:</p>
                                        <p
                                            class="text-slate-800 dark:text-white font-black text-lg select-all cursor-pointer">
                                            01601612745</p>
                                    </div>

                                    <form action="{{ route('courses.submitPayment', $course->id) }}" method="POST"
                                        class="space-y-3">
                                        @csrf
                                        <input type="number" name="payment_number" placeholder="বিকাশ নাম্বার" required
                                            class="w-full px-4 py-2.5 bg-white dark:bg-dark-body border border-slate-200 dark:border-dark-border rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                                        <input type="text" name="transaction_id" placeholder="Transaction ID" required
                                            class="w-full px-4 py-2.5 bg-white dark:bg-dark-body border border-slate-200 dark:border-dark-border rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                                        <button type="submit"
                                            class="w-full bg-primary-600 hover:bg-primary-700 text-white font-black py-3 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2 uppercase tracking-widest text-xs">
                                            <i class="fas fa-paper-plane"></i> Submit Details
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-20">
                    <div class="inline-block p-6 bg-slate-100 dark:bg-dark-card rounded-full mb-4">
                        <i class="fas fa-folder-open text-5xl text-slate-300"></i>
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 text-xl font-bold italic">You are not enrolled in any
                        courses yet.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
