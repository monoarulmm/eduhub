@extends('layouts.main')

@section('title', 'চেকআউট - কোর্স | IT Tech BD')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12 selection:bg-primary-500/30">

        {{-- Header Section --}}
        <div class="mb-10 text-center space-y-3">
            <h1 class="text-4xl font-black text-slate-900 dark:text-white tracking-tight uppercase italic">
                Course <span class="text-primary-600">Checkout</span>
            </h1>
            <p class="text-slate-500 dark:text-slate-400 font-medium">নিচের তথ্যগুলো পূরণ করে আপনার এনরোলমেন্ট সম্পন্ন করুন।
            </p>
        </div>

        @php
            $courses = $courses ?? collect([]);
            $courseSubtotal = $courses->sum(fn($item) => $item['price'] * ($item['quantity'] ?? 1));
            $courseDiscount = session('coupon.course')['discount_amount'] ?? 0;
            $total = $courseSubtotal - $courseDiscount;
        @endphp

        <form action="{{ route('checkout.course') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                <!-- Left Side: Student Info -->
                <div class="lg:col-span-7 space-y-6">
                    <div
                        class="bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border rounded-[2.5rem] p-8 shadow-sm relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-2 h-full bg-primary-600"></div>

                        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-8 flex items-center gap-3">
                            <i class="fas fa-user-graduate text-primary-600"></i>
                            শিক্ষার্থীর তথ্য (Student Info)
                        </h3>

                        <div class="space-y-5">
                            {{-- Name Field --}}
                            <div class="space-y-2">
                                <label for="name"
                                    class="text-sm font-bold text-slate-700 dark:text-slate-300 ml-1">পূর্ণ নাম*</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                        <i class="fas fa-user"></i>
                                    </span>
                                    <input type="text" name="name" id="name" required
                                        value="{{ old('name', auth()->user()->name ?? '') }}" placeholder="আপনার নাম লিখুন"
                                        class="w-full bg-slate-50 dark:bg-dark-body border border-slate-200 dark:border-dark-border rounded-2xl py-4 pl-12 pr-4 text-slate-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all placeholder:text-slate-400">
                                </div>
                            </div>

                            {{-- Email Field --}}
                            <div class="space-y-2">
                                <label for="email"
                                    class="text-sm font-bold text-slate-700 dark:text-slate-300 ml-1">ইমেইল এড্রেস*</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                    <input type="email" name="email" id="email" required
                                        value="{{ old('email', auth()->user()->email ?? '') }}"
                                        placeholder="example@mail.com"
                                        class="w-full bg-slate-50 dark:bg-dark-body border border-slate-200 dark:border-dark-border rounded-2xl py-4 pl-12 pr-4 text-slate-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all placeholder:text-slate-400">
                                </div>
                                <p class="text-[10px] text-slate-500 mt-1 ml-1 leading-relaxed italic">* এই ইমেইলে আপনার
                                    কোর্স এক্সেস পাঠানো হবে।</p>
                            </div>

                            {{-- Phone Field --}}
                            <div class="space-y-2">
                                <label for="phone" class="text-sm font-bold text-slate-700 dark:text-slate-300 ml-1">ফোন
                                    নাম্বার</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                        <i class="fas fa-phone-alt"></i>
                                    </span>
                                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                                        placeholder="017XXXXXXXX"
                                        class="w-full bg-slate-50 dark:bg-dark-body border border-slate-200 dark:border-dark-border rounded-2xl py-4 pl-12 pr-4 text-slate-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all placeholder:text-slate-400">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Order Summary -->
                <div class="lg:col-span-5">
                    <div
                        class="bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border rounded-[2.5rem] p-8 shadow-2xl shadow-primary-600/5 sticky top-24">
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-3">
                            <i class="fas fa-receipt text-primary-600"></i>
                            অর্ডার সামারি
                        </h3>

                        <div class="space-y-4 mb-8">
                            @foreach ($courses as $item)
                                <div
                                    class="flex justify-between items-center p-4 bg-slate-50 dark:bg-slate-800/40 rounded-2xl border border-slate-100 dark:border-dark-border">
                                    <div class="flex flex-col">
                                        <span
                                            class="font-bold text-slate-800 dark:text-slate-200 line-clamp-1">{{ $item['title'] }}</span>
                                        <span class="text-xs text-slate-500">পরিমাণ: {{ $item['quantity'] ?? 1 }}</span>
                                    </div>
                                    <span
                                        class="font-black text-slate-900 dark:text-white ml-2">৳{{ number_format($item['price'] * ($item['quantity'] ?? 1)) }}</span>
                                </div>
                            @endforeach
                        </div>

                        {{-- Billing Details --}}
                        <div class="space-y-3 border-t border-slate-100 dark:border-dark-border pt-6 px-2">
                            <div class="flex justify-between text-slate-600 dark:text-slate-400">
                                <span class="font-medium">সাবটোটাল</span>
                                <span class="font-bold">৳{{ number_format($courseSubtotal) }}</span>
                            </div>

                            @if ($courseDiscount > 0)
                                <div class="flex justify-between text-emerald-500 font-bold italic">
                                    <span class="flex items-center gap-2">
                                        <i class="fas fa-tags text-xs"></i> ডিসকাউন্ট
                                    </span>
                                    <span>- ৳{{ number_format($courseDiscount) }}</span>
                                </div>
                            @endif

                            <div
                                class="flex justify-between items-center pt-4 border-t border-dashed border-slate-200 dark:border-slate-700 mt-4">
                                <span class="text-lg font-black text-slate-900 dark:text-white uppercase">মোট পেয়াবল</span>
                                <span class="text-2xl font-black text-primary-600">৳{{ number_format($total) }}</span>
                            </div>
                        </div>

                        <!-- Hidden inputs -->
                        <input type="hidden" name="price" value="{{ $courseSubtotal }}">
                        <input type="hidden" name="discount" value="{{ $courseDiscount }}">
                        <input type="hidden" name="total" value="{{ $total }}">

                        {{-- Submit Button --}}
                        <button type="submit"
                            class="w-full mt-8 bg-primary-600 text-white font-black py-5 rounded-2xl hover:bg-primary-700 transition-all transform hover:-translate-y-1 active:scale-95 shadow-xl shadow-primary-600/20 uppercase tracking-widest flex items-center justify-center gap-3">
                            এনরোলমেন্ট সম্পন্ন করুন
                            <i class="fas fa-arrow-right text-xs"></i>
                        </button>

                        <div
                            class="mt-6 flex items-center justify-center gap-4 text-slate-400 dark:text-slate-500 grayscale opacity-60">
                            <i class="fab fa-cc-visa text-2xl"></i>
                            <i class="fab fa-cc-mastercard text-2xl"></i>
                            <i class="fas fa-shield-alt text-xl"></i>
                            <span class="text-[10px] font-bold uppercase tracking-tighter">Secure Checkout</span>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>
@endsection
