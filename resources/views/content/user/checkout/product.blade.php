@extends('layouts.main')

@section('title', 'Checkout - Products')

@section('content')

    <div class="bg-slate-50 dark:bg-dark-body min-h-screen py-12">
        <div class="container mx-auto px-4 max-w-6xl">

            <!-- Page Header -->
            <div class="mb-8 text-center">
                <h2 class="text-3xl md:text-4xl font-black text-slate-800 dark:text-white uppercase tracking-tight italic">
                    Checkout <span class="text-primary-600">Products</span>
                </h2>
                <div class="mx-auto w-20 h-1 bg-primary-600 rounded-full mt-2"></div>
            </div>

            @php
                $products = $products ?? collect([]);
                $productSubtotal = $products->sum(fn($item) => $item['price'] * ($item['quantity'] ?? 1));
                $productDiscount = session('coupon.product')['discount_amount'] ?? 0;
                $total = $productSubtotal - $productDiscount;
            @endphp

            <form action="{{ route('checkout.product') }}" method="POST">
                @csrf
                <div class="flex flex-col lg:flex-row gap-8">

                    <!-- Left Column: Billing Information -->
                    <div class="lg:w-2/3">
                        <div
                            class="bg-white dark:bg-dark-card rounded-[2rem] shadow-sm border border-slate-100 dark:border-dark-border p-6 md:p-8">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="bg-primary-600/10 p-2 rounded-lg text-primary-600">
                                    <i class="fas fa-truck text-xl"></i>
                                </div>
                                <h4 class="text-xl font-bold text-slate-800 dark:text-white">Shipping Information</h4>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Shipping Name -->
                                <div class="col-span-2 md:col-span-1">
                                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Shipping
                                        Name*</label>
                                    <input type="text" name="shipping_name" required
                                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-xl px-4 py-3 text-slate-800 dark:text-white focus:ring-2 focus:ring-primary-600 outline-none transition-all">
                                </div>

                                <!-- Email -->
                                <div class="col-span-2 md:col-span-1">
                                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Email
                                        Address*</label>
                                    <input type="email" name="email" id="email" required value="{{ old('email') }}"
                                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-xl px-4 py-3 text-slate-800 dark:text-white focus:ring-2 focus:ring-primary-600 outline-none transition-all">
                                </div>

                                <!-- Shipping Phone -->
                                <div class="col-span-2">
                                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Shipping
                                        Phone*</label>
                                    <input type="text" name="shipping_phone" required
                                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-xl px-4 py-3 text-slate-800 dark:text-white focus:ring-2 focus:ring-primary-600 outline-none transition-all"
                                        placeholder="017XXXXXXXX">
                                </div>

                                <!-- Shipping Address -->
                                <div class="col-span-2">
                                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Full
                                        Shipping Address*</label>
                                    <textarea name="shipping_address" rows="4" required
                                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-xl px-4 py-3 text-slate-800 dark:text-white focus:ring-2 focus:ring-primary-600 outline-none transition-all"
                                        placeholder="House No, Road No, Area, City..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Order Summary -->
                    <div class="lg:w-1/3">
                        <div
                            class="bg-white dark:bg-dark-card rounded-[2rem] shadow-sm border border-slate-100 dark:border-dark-border p-6 md:p-8 sticky top-24">
                            <h4 class="text-xl font-bold text-slate-800 dark:text-white mb-6">Order Summary</h4>

                            <!-- Product List -->
                            <div class="space-y-4 mb-6">
                                @foreach ($products as $item)
                                    <div
                                        class="flex justify-between items-center pb-4 border-b border-slate-100 dark:border-dark-border last:border-0">
                                        <div class="pr-4">
                                            <p class="text-sm font-bold text-slate-800 dark:text-slate-200 line-clamp-1">
                                                {{ $item['title'] }}
                                            </p>
                                            <p class="text-xs text-slate-500">Qty: {{ $item['quantity'] ?? 1 }}</p>
                                        </div>
                                        <span class="text-sm font-black text-slate-800 dark:text-white whitespace-nowrap">
                                            ৳{{ number_format($item['price'] * ($item['quantity'] ?? 1), 2) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Calculations -->
                            <div class="space-y-3 bg-slate-50 dark:bg-slate-900/50 p-5 rounded-2xl mb-6">
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-600 dark:text-slate-400">Subtotal</span>
                                    <span
                                        class="font-bold text-slate-800 dark:text-white">৳{{ number_format($productSubtotal, 2) }}</span>
                                </div>

                                @if ($productDiscount > 0)
                                    <div class="flex justify-between text-sm text-emerald-600 font-bold">
                                        <span>Coupon Discount</span>
                                        <span>- ৳{{ number_format($productDiscount, 2) }}</span>
                                    </div>
                                @endif

                                <div
                                    class="pt-3 border-t border-slate-200 dark:border-dark-border flex justify-between items-center">
                                    <span
                                        class="text-base font-black text-slate-800 dark:text-white uppercase tracking-tighter">Total
                                        Payable</span>
                                    <span
                                        class="text-2xl font-black text-primary-600">৳{{ number_format($total, 2) }}</span>
                                </div>
                            </div>

                            <!-- Hidden Inputs -->
                            <input type="hidden" name="price" value="{{ $productSubtotal }}">
                            <input type="hidden" name="discount" value="{{ $productDiscount }}">
                            <input type="hidden" name="total" value="{{ $total }}">

                            <!-- Submit Button -->
                            <button type="submit"
                                class="w-full bg-primary-600 hover:bg-primary-700 text-white font-black py-4 rounded-xl shadow-lg shadow-primary-600/20 transition-all active:scale-[0.98] flex items-center justify-center gap-3 uppercase tracking-widest">
                                <i class="fas fa-lock text-sm"></i>
                                Place Order
                            </button>

                            <p class="mt-4 text-[10px] text-center text-slate-400 uppercase tracking-widest">
                                Secured Payment Gateway
                            </p>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>
@endsection
