@extends('layouts.main')

@section('title', 'শপিং কার্ট | IT Tech BD')

@section('content')
    <div class="space-y-10 selection:bg-primary-500/30">

        {{-- Header Section --}}
        <div
            class="relative overflow-hidden rounded-[2.5rem] bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border p-8 md:p-12 shadow-sm">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-2">
                    <h1 class="text-3xl md:text-4xl font-black text-slate-900 dark:text-white flex items-center gap-3">
                        <i class="fas fa-shopping-basket text-primary-600"></i>
                        আপনার <span class="text-primary-600">কার্ট</span>
                    </h1>
                    <p class="text-slate-500 dark:text-slate-400 font-medium">পণ্য এবং কোর্স চেকআউট করতে একই ইমেল ব্যবহার
                        নিশ্চিত করুন।</p>
                </div>
                <a href="{{ url('/') }}"
                    class="inline-flex items-center gap-2 text-primary-600 font-bold hover:gap-3 transition-all">
                    <span>কেনাকাটা চালিয়ে যান</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            {{-- Background Pattern Decoration --}}
            <div
                class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/2 w-64 h-64 bg-primary-500/5 rounded-full blur-3xl">
            </div>
        </div>

        @php
            $cartItems = session('cart', []);
            $products = $courses = [];
            foreach ($cartItems as $item) {
                if (($item['type'] ?? '') === 'product') {
                    $products[] = $item;
                } elseif (($item['type'] ?? '') === 'course') {
                    $courses[] = $item;
                }
            }
        @endphp

        @if (count($products) || count($courses))

            {{-- Product Section --}}
            @if (count($products))
                <div class="space-y-6">
                    <div class="flex items-center gap-3 px-2">
                        <span
                            class="w-8 h-8 rounded-lg bg-primary-600 flex items-center justify-center text-white shadow-lg shadow-primary-600/20">
                            <i class="fas fa-box-open text-xs"></i>
                        </span>
                        <h2 class="text-xl font-bold dark:text-white uppercase tracking-tight">ভৌত পণ্যসমূহ (Products)</h2>
                    </div>

                    <div
                        class="bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border rounded-[2rem] overflow-hidden shadow-sm">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr
                                        class="bg-slate-50 dark:bg-slate-800/50 text-slate-500 dark:text-slate-400 text-xs uppercase tracking-widest font-bold">
                                        <th class="px-8 py-5">পণ্য</th>
                                        <th class="px-6 py-5 text-center">মূল্য</th>
                                        <th class="px-6 py-5 text-center">পরিমাণ</th>
                                        <th class="px-6 py-5 text-center">মোট</th>
                                        <th class="px-8 py-5 text-right">অ্যাকশন</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 dark:divide-dark-border">
                                    @php $productSubtotal = 0; @endphp
                                    @foreach ($products as $item)
                                        @php
                                            $lineTotal = $item['price'] * $item['quantity'];
                                            $productSubtotal += $lineTotal;
                                        @endphp
                                        <tr class="group hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                                            <td class="px-8 py-6">
                                                <div class="flex items-center gap-4">
                                                    <img src="{{ $item['image'] ? asset('storage/' . $item['image']) : asset('images/default.png') }}"
                                                        class="w-16 h-16 rounded-2xl object-cover border border-slate-200 dark:border-slate-700 shadow-sm">
                                                    <div>
                                                        <h3
                                                            class="font-bold text-slate-900 dark:text-white group-hover:text-primary-600 transition-colors">
                                                            {{ $item['title'] }}</h3>
                                                        <span class="text-xs text-slate-400 font-medium">ID:
                                                            #{{ $item['id'] }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td
                                                class="px-6 py-6 text-center font-semibold text-slate-700 dark:text-slate-300">
                                                ৳{{ number_format($item['price']) }}</td>
                                            <td class="px-6 py-6">
                                                <form action="{{ route('cart.update') }}" method="POST"
                                                    class="flex items-center justify-center gap-2">
                                                    @csrf
                                                    <input type="hidden" name="item_id" value="{{ $item['id'] }}">
                                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}"
                                                        min="1"
                                                        class="w-16 h-10 bg-slate-100 dark:bg-slate-800 border-none rounded-xl text-center font-bold focus:ring-2 focus:ring-primary-500">
                                                    <button
                                                        class="p-2 text-slate-400 hover:text-primary-600 transition-colors"><i
                                                            class="fas fa-sync-alt text-sm"></i></button>
                                                </form>
                                            </td>
                                            <td class="px-6 py-6 text-center font-black text-slate-900 dark:text-white">
                                                ৳{{ number_format($lineTotal) }}</td>
                                            <td class="px-8 py-6 text-right">
                                                <form action="{{ route('cart.remove') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="item_id" value="{{ $item['id'] }}">
                                                    <button
                                                        class="w-10 h-10 rounded-xl bg-red-50 dark:bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Footer/Summary for Products --}}
                        @php $productDiscount = session('coupon.product')['discount_amount'] ?? 0; @endphp
                        <div
                            class="p-8 bg-slate-50/50 dark:bg-slate-800/30 border-t border-slate-100 dark:border-dark-border">
                            <div class="flex flex-col lg:flex-row justify-between items-center gap-8">
                                <form action="{{ route('cart.applyCoupon') }}" method="POST"
                                    class="w-full lg:max-w-md flex gap-2">
                                    @csrf
                                    <input type="hidden" name="item_type" value="product">
                                    <input type="text" name="coupon_code" placeholder="কুপন কোড লিখুন"
                                        class="flex-1 bg-white dark:bg-dark-body border border-slate-200 dark:border-dark-border rounded-xl px-5 py-3 text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                                    <button
                                        class="bg-slate-900 dark:bg-primary-600 text-white font-bold px-6 py-3 rounded-xl hover:bg-primary-700 transition-all active:scale-95 shadow-lg shadow-primary-600/10">Apply</button>
                                </form>
                                <div class="text-right space-y-3">
                                    @if (session('coupon.product'))
                                        <div class="text-sm font-bold text-emerald-500 flex items-center justify-end gap-2">
                                            <i class="fas fa-tag"></i>
                                            <span>ডিসকাউন্ট: -৳{{ number_format($productDiscount) }}</span>
                                        </div>
                                    @endif
                                    <div class="flex items-center justify-end gap-4">
                                        <span class="text-slate-500 dark:text-slate-400 font-medium">সাবটোটাল:</span>
                                        <span
                                            class="text-3xl font-black text-slate-900 dark:text-white">৳{{ number_format($productSubtotal - $productDiscount) }}</span>
                                    </div>
                                    <a href="{{ route('checkout.product.page') }}"
                                        class="inline-block w-full md:w-auto bg-primary-600 text-white font-bold px-10 py-4 rounded-2xl hover:bg-primary-700 hover:-translate-y-1 transition-all shadow-xl shadow-primary-600/20 text-center">
                                        চেকআউট করুন
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Course Section --}}
            @if (count($courses))
                <div class="space-y-6">
                    <div class="flex items-center gap-3 px-2">
                        <span
                            class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white shadow-lg shadow-indigo-600/20">
                            <i class="fas fa-graduation-cap text-xs"></i>
                        </span>
                        <h2 class="text-xl font-bold dark:text-white uppercase tracking-tight">অনলাইন কোর্সসমূহ (Courses)
                        </h2>
                    </div>

                    <div
                        class="bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border rounded-[2rem] overflow-hidden shadow-sm">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <tbody class="divide-y divide-slate-100 dark:divide-dark-border">
                                    @php $courseSubtotal = 0; @endphp
                                    @foreach ($courses as $item)
                                        @php $courseSubtotal += $item['price']; @endphp
                                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                                            <td class="px-8 py-6">
                                                <div class="flex items-center gap-4">
                                                    <div
                                                        class="w-20 h-12 bg-slate-100 dark:bg-slate-800 rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700">
                                                        <img src="{{ asset('storage/' . ($item['image'] ?? 'default.png')) }}"
                                                            class="w-full h-full object-cover">
                                                    </div>
                                                    <span
                                                        class="font-bold text-slate-900 dark:text-white text-lg">{{ $item['title'] }}</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-6 text-center">
                                                <span
                                                    class="bg-emerald-100 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider">জীবনকালীন
                                                    অ্যাক্সেস</span>
                                            </td>
                                            <td
                                                class="px-6 py-6 text-center font-black text-slate-900 dark:text-white text-xl">
                                                ৳{{ number_format($item['price']) }}</td>
                                            <td class="px-8 py-6 text-right">
                                                <form action="{{ route('cart.remove') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="item_id" value="{{ $item['id'] }}">
                                                    <button
                                                        class="w-10 h-10 rounded-xl text-slate-400 hover:bg-red-50 hover:text-red-500 transition-all">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Course Footer --}}
                        @php $courseDiscount = session('coupon.course')['discount_amount'] ?? 0; @endphp
                        <div
                            class="p-8 bg-slate-50/50 dark:bg-slate-800/30 border-t border-slate-100 dark:border-dark-border">
                            <div class="flex flex-col lg:flex-row justify-between items-center gap-8">
                                <form action="{{ route('cart.applyCoupon') }}" method="POST"
                                    class="w-full lg:max-w-md flex gap-2">
                                    @csrf
                                    <input type="hidden" name="item_type" value="course">
                                    <input type="text" name="coupon_code" placeholder="কোর্স প্রোমোকোড"
                                        class="flex-1 bg-white dark:bg-dark-body border border-slate-200 dark:border-dark-border rounded-xl px-5 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                                    <button
                                        class="bg-indigo-600 text-white font-bold px-6 py-3 rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-600/10">Apply</button>
                                </form>
                                <div class="text-right space-y-3">
                                    <div class="flex items-center justify-end gap-4">
                                        <span class="text-slate-500 dark:text-slate-400 font-medium">মোট কোর্স ফি:</span>
                                        <span
                                            class="text-3xl font-black text-slate-900 dark:text-white">৳{{ number_format($courseSubtotal - $courseDiscount) }}</span>
                                    </div>
                                    <a href="{{ route('checkout.course.page') }}"
                                        class="inline-block w-full md:w-auto bg-slate-900 dark:bg-indigo-600 text-white font-bold px-10 py-4 rounded-2xl hover:bg-indigo-700 hover:-translate-y-1 transition-all shadow-xl shadow-indigo-600/20 text-center uppercase tracking-wider text-sm">
                                        এনরোল করুন
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @else
            {{-- Empty Cart State --}}
            <div class="py-20 text-center space-y-6">
                <div
                    class="w-32 h-32 bg-slate-100 dark:bg-slate-800/50 rounded-full flex items-center justify-center mx-auto mb-8 border-4 border-white dark:border-dark-border shadow-inner">
                    <i class="fas fa-shopping-bag text-5xl text-slate-300 dark:text-slate-600"></i>
                </div>
                <h2 class="text-2xl font-black text-slate-900 dark:text-white">আপনার কার্ট খালি!</h2>
                <p class="text-slate-500 max-w-sm mx-auto">এখনও কিছু পছন্দ করেননি? আমাদের চমৎকার সব কোর্স এবং প্রোডাক্টগুলো
                    একবার দেখে নিন।</p>
                <a href="{{ url('/') }}"
                    class="inline-flex items-center gap-3 bg-primary-600 text-white font-bold px-8 py-4 rounded-2xl hover:bg-primary-700 transition-all shadow-lg shadow-primary-600/20">
                    কেনাকাটা শুরু করুন
                    <i class="fas fa-shopping-cart"></i>
                </a>
            </div>
        @endif
    </div>
@endsection
