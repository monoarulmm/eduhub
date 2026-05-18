@extends('layouts.main') {{-- আপনার নতুন লেআউট ফাইল --}}

@section('title', 'অর্ডার বিস্তারিত | IT Tech BD')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12 selection:bg-primary-500/30">

        {{-- Back Button --}}
        <div class="mb-6">
            <a href="{{ route('my.orders') }}"
                class="inline-flex items-center gap-2 text-slate-500 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-500 font-bold transition-all group">
                <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                <span>অর্ডার তালিকায় ফিরে যান</span>
            </a>
        </div>

        {{-- Main Order Card --}}
        <div
            class="bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border rounded-[2.5rem] shadow-sm overflow-hidden">

            {{-- Order Header --}}
            <div
                class="p-8 md:p-10 bg-slate-50 dark:bg-slate-800/50 border-b border-slate-100 dark:border-dark-border flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div class="space-y-1">
                    <h2 class="text-3xl font-black text-slate-900 dark:text-white uppercase italic tracking-tighter">
                        Order <span class="text-primary-600">#{{ $order->id }}</span>
                    </h2>
                    <p class="text-slate-500 dark:text-slate-400 font-medium flex items-center gap-2">
                        <i class="far fa-calendar-alt text-primary-600"></i>
                        অর্ডার তারিখ: {{ $order->created_at->format('d M, Y') }}
                    </p>
                </div>
                <div class="flex flex-col items-end gap-2">
                    <span
                        class="bg-primary-600 text-white text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-[0.2em] shadow-lg shadow-primary-600/20">
                        Official Invoice
                    </span>
                </div>
            </div>

            <div class="p-8 md:p-10 space-y-10">

                {{-- Status Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Payment Status --}}
                    <div
                        class="p-6 rounded-3xl bg-slate-50 dark:bg-dark-body border border-slate-100 dark:border-dark-border">
                        <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-3">পেমেন্টের অবস্থা</h4>
                        @if ($order->status === 'paid')
                            <div class="flex items-center gap-3 text-emerald-600 dark:text-emerald-400 font-bold">
                                <i class="fas fa-check-circle text-xl"></i>
                                <span>পেমেন্ট সম্পন্ন করার জন্য ধন্যবাদ</span>
                            </div>
                        @elseif($order->status === 'unpaid')
                            <div class="flex items-center gap-3 text-amber-500 font-bold">
                                <i class="fas fa-exclamation-circle text-xl"></i>
                                <span>পেমেন্ট এখনো সম্পন্ন হয়নি</span>
                            </div>
                        @else
                            <div class="flex items-center gap-3 text-slate-600 dark:text-slate-300 font-bold">
                                <i class="fas fa-info-circle text-xl"></i>
                                <span>{{ ucfirst($order->status) }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- Shipping Status --}}
                    <div
                        class="p-6 rounded-3xl bg-slate-50 dark:bg-dark-body border border-slate-100 dark:border-dark-border">
                        <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-3">শিপিং অবস্থা</h4>
                        @if (strtolower($order->shipping_status) === 'delivered')
                            <div class="flex items-center gap-3 text-emerald-600 dark:text-emerald-400 font-bold">
                                <i class="fas fa-truck-loading text-xl"></i>
                                <span>প্রোডাক্ট ডেলিভারি সম্পন্ন হয়েছে</span>
                            </div>
                        @elseif(strtolower($order->shipping_status) === 'pending')
                            <div class="flex items-center gap-3 text-blue-600 dark:text-blue-400 font-bold leading-tight">
                                <i class="fas fa-shipping-fast text-xl"></i>
                                <span class="text-sm">শিগগিরই ডেলিভারি টিম যোগাযোগ করবে। আপনার মোবাইল নম্বর সচল
                                    রাখুন।</span>
                            </div>
                        @else
                            <div class="flex items-center gap-3 text-slate-600 dark:text-slate-300 font-bold">
                                <i class="fas fa-box text-xl"></i>
                                <span>{{ ucfirst($order->shipping_status) }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Order Items Table --}}
                <div class="space-y-4">
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-list-ul text-primary-600"></i>
                        অর্ডারকৃত প্রোডাক্টসমূহ
                    </h3>
                    <div class="overflow-hidden rounded-[2rem] border border-slate-200 dark:border-dark-border">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-slate-100 dark:bg-slate-800/50 text-slate-600 dark:text-slate-400 text-[11px] font-black uppercase tracking-widest">
                                    <th class="px-6 py-4">প্রোডাক্ট</th>
                                    <th class="px-6 py-4 text-center">পরিমাণ</th>
                                    <th class="px-6 py-4 text-right">মূল্য</th>
                                    <th class="px-6 py-4 text-right">মোট</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-dark-border">
                                @foreach ($order->items as $item)
                                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                                        <td class="px-6 py-5 font-bold text-slate-800 dark:text-slate-200">
                                            {{ $item->product->title ?? ($item->title ?? 'প্রোডাক্ট #' . $item->product_id) }}
                                        </td>
                                        <td class="px-6 py-5 text-center font-bold text-slate-600 dark:text-slate-400">
                                            {{ $item->quantity ?? 1 }}
                                        </td>
                                        <td class="px-6 py-5 text-right font-medium text-slate-600 dark:text-slate-400">
                                            ৳{{ number_format($item->price ?? 0, 2) }}
                                        </td>
                                        <td class="px-6 py-5 text-right font-black text-slate-900 dark:text-white">
                                            ৳{{ number_format(($item->price ?? 0) * ($item->quantity ?? 1), 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-primary-600/5">
                                    <td colspan="3"
                                        class="px-6 py-6 text-right font-bold text-slate-900 dark:text-white uppercase tracking-tighter">
                                        সর্বমোট মূল্য:</td>
                                    <td class="px-6 py-6 text-right">
                                        <span
                                            class="text-2xl font-black text-primary-600">৳{{ number_format($order->total, 2) }}</span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- Footer Note --}}
                <div class="pt-6 border-t border-dashed border-slate-200 dark:border-dark-border text-center">
                    <p class="text-xs text-slate-400 dark:text-slate-500 font-medium">
                        এই ইনভয়েসটি কম্পিউটার জেনারেটেড। যেকোনো প্রয়োজনে আমাদের সাপোর্ট সেন্টারে যোগাযোগ করুন।
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
