@extends('layouts.main') {{-- আপনার নতুন লেআউট ফাইল --}}

@section('title', 'আমার অর্ডারসমূহ | IT Tech BD')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12 selection:bg-primary-500/30">

        {{-- Header Section --}}
        <div class="mb-10 text-center space-y-3">
            <h1 class="text-4xl font-black text-slate-900 dark:text-white tracking-tight uppercase italic">
                My Product <span class="text-primary-600">Orders</span>
            </h1>
            <div class="h-1.5 w-24 bg-primary-600 mx-auto rounded-full"></div>
        </div>

        {{-- Flash Messages --}}
        <div class="max-w-3xl mx-auto mb-8 space-y-3">
            @foreach (['success', 'info', 'error'] as $msg)
                @if (session($msg))
                    <div
                        class="p-4 rounded-2xl flex items-center gap-3 border shadow-sm animate-fade-in
                    {{ $msg === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-700 dark:bg-emerald-500/10 dark:border-emerald-500/20 dark:text-emerald-400' : '' }}
                    {{ $msg === 'info' ? 'bg-blue-50 border-blue-200 text-blue-700 dark:bg-blue-500/10 dark:border-blue-500/20 dark:text-blue-400' : '' }}
                    {{ $msg === 'error' ? 'bg-rose-50 border-rose-200 text-rose-700 dark:bg-rose-500/10 dark:border-rose-500/20 dark:text-rose-400' : '' }}">
                        <i
                            class="fas {{ $msg === 'success' ? 'fa-check-circle' : ($msg === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle') }}"></i>
                        <span class="font-medium">{{ session($msg) }}</span>
                    </div>
                @endif
            @endforeach
        </div>

        @if ($orders->count() > 0)
            @php
                $userEmail = auth()->check() ? auth()->user()->email : session('guest_email');
            @endphp
            <p
                class="mb-8 text-center text-slate-500 dark:text-slate-400 font-medium bg-slate-100 dark:bg-dark-card w-fit mx-auto px-6 py-2 rounded-full border border-slate-200 dark:border-dark-border">
                অর্ডার ইমেইল: <span class="text-primary-600 font-bold italic">{{ $userEmail }}</span>
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($orders as $order)
                    <div
                        class="group bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border rounded-[2.5rem] shadow-sm hover:shadow-2xl hover:shadow-primary-600/10 transition-all duration-300 overflow-hidden flex flex-col">

                        {{-- Card Header --}}
                        <div
                            class="p-6 bg-slate-50 dark:bg-slate-800/50 border-b border-slate-100 dark:border-dark-border flex justify-between items-start">
                            <div>
                                <h5
                                    class="text-xl font-black text-slate-900 dark:text-white uppercase italic tracking-tighter">
                                    Order #{{ $order->id }}</h5>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 truncate max-w-[150px]">
                                    {{ $order->email }}</p>
                            </div>
                            <span
                                class="bg-primary-600/10 text-primary-600 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest">
                                Invoice
                            </span>
                        </div>

                        {{-- Card Body --}}
                        <div class="p-6 flex-grow">
                            <div class="mb-6">
                                <h6
                                    class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">
                                    Order Status</h6>
                                @if ($order->status === 'paid')
                                    <div class="bg-emerald-500/10 border border-emerald-500/20 p-4 rounded-2xl">
                                        <p class="text-emerald-600 dark:text-emerald-400 text-sm font-bold leading-relaxed">
                                            <i class="fas fa-check-circle mr-1"></i> আপনার অর্ডার কনর্ফাম করা হয়েছে। শীঘ্রই
                                            ডেলিভারি টিম যোগাযোগ করবে।
                                        </p>
                                    </div>
                                @elseif($order->payment_number && $order->transaction_id)
                                    <div class="bg-blue-500/10 border border-blue-500/20 p-4 rounded-2xl">
                                        <p class="text-blue-600 dark:text-blue-400 text-sm font-bold leading-relaxed">
                                            <i class="fas fa-clock mr-1"></i> পেমেন্ট রিসিভ করা হয়েছে, ভেরিফিকেশন চলছে।
                                        </p>
                                    </div>
                                @else
                                    <div class="bg-amber-500/10 border border-amber-500/20 p-4 rounded-2xl">
                                        <p class="text-amber-600 dark:text-amber-500 text-sm font-bold tracking-tight">
                                            <i class="fas fa-exclamation-triangle mr-1"></i> Unpaid - পেমেন্ট সম্পন্ন করুন
                                        </p>
                                    </div>
                                @endif
                            </div>

                            {{-- bKash Payment Section --}}
                            @if (!$order->payment_number || !$order->transaction_id)
                                <div
                                    class="bg-slate-50 dark:bg-dark-body p-6 rounded-3xl border border-dashed border-slate-200 dark:border-dark-border text-center">
                                    <h6
                                        class="text-sm font-black text-rose-500 mb-4 flex items-center justify-center gap-2">
                                        <i class="fas fa-mobile-alt"></i> বিকাশে পেমেন্ট করুন
                                    </h6>

                                    <img src="{{ asset('images/bKash-QR.png') }}" alt="bKash QR"
                                        class="w-32 h-32 mx-auto mb-4 rounded-2xl shadow-lg border-4 border-white dark:border-dark-card group-hover:scale-105 transition-transform">

                                    <p class="text-slate-700 dark:text-slate-300 font-bold mb-1">বিকাশ (Send Money):</p>
                                    <p class="text-primary-600 font-black text-lg mb-4 tracking-wider">01601612745</p>

                                    {{-- Payment Form --}}
                                    <form action="{{ route('orders.submitPayment', $order->id) }}" method="POST"
                                        class="space-y-3">
                                        @csrf
                                        <input type="text" name="payment_number" required
                                            placeholder="বিকাশ নাম্বার (017...)"
                                            class="w-full bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border rounded-xl py-3 px-4 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition-all dark:text-white">

                                        <input type="text" name="transaction_id" required
                                            placeholder="ট্রানজেকশন আইডি (TrxID)"
                                            class="w-full bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border rounded-xl py-3 px-4 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition-all dark:text-white uppercase">

                                        <button type="submit"
                                            class="w-full bg-primary-600 hover:bg-primary-700 text-white font-black py-3 rounded-xl transition-all shadow-lg shadow-primary-600/20 active:scale-95 flex items-center justify-center gap-2">
                                            <i class="fas fa-paper-plane text-xs"></i> পেমেন্ট জমা দিন
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>

                        {{-- Card Footer --}}
                        @if ($order->status === 'paid')
                            <div
                                class="p-6 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-dark-border">
                                <a href="{{ route('orders.show', $order->id) }}"
                                    class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-black py-4 rounded-2xl transition-all shadow-lg shadow-emerald-500/20 flex items-center justify-center gap-3 active:scale-95">
                                    <i class="fas fa-eye"></i> বিস্তারিত দেখুন
                                </a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-12 flex justify-center">
                {{ $orders->links('pagination::tailwind') }}
            </div>
        @else
            <div
                class="text-center py-24 bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border rounded-[3rem] shadow-sm">
                <div class="relative inline-block mb-6">
                    <i class="fas fa-shopping-basket text-slate-200 dark:text-slate-800 text-8xl"></i>
                    <i class="fas fa-search absolute bottom-2 right-2 text-primary-600 text-3xl animate-bounce"></i>
                </div>
                <h3 class="text-2xl font-black text-slate-900 dark:text-white uppercase italic">কোন অর্ডার পাওয়া যায়নি!</h3>
                <p class="text-slate-500 dark:text-slate-400 mt-3 font-medium">আপনি এখনো আমাদের ওয়েবসাইট থেকে কোনো প্রোডাক্ট
                    অর্ডার করেননি।</p>
                <a href="{{ route('products.index') }}"
                    class="inline-flex items-center gap-2 mt-8 bg-primary-600 text-white font-black px-8 py-4 rounded-2xl hover:bg-primary-700 transition-all shadow-xl shadow-primary-600/20 active:scale-95">
                    কেনাকাটা করুন <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>
        @endif
    </div>
@endsection
