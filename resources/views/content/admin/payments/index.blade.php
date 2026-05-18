@extends('layouts.admin')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <h2 class="text-2xl font-bold mb-6">{{ $student->name }} এর ফি প্রদানের তালিকা</h2>

        @if (session('success'))
            <div class="bg-green-200 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- ফিল্টার ফর্ম -->
        <form method="GET" class="mb-6 flex flex-wrap gap-3 items-end">
            <div>
                <label class="block mb-1 font-medium">বছর</label>
                <input type="number" name="year" placeholder="যেমন: ২০২৫" value="{{ request('year') }}"
                    class="border rounded px-3 py-2 w-full">
            </div>
            <div>
                <label class="block mb-1 font-medium">মাস</label>
                <input type="number" name="month" placeholder="১-১২" value="{{ request('month') }}"
                    class="border rounded px-3 py-2 w-full">
            </div>
            <div>
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">ফিল্টার
                    করুন</button>
            </div>
        </form>

        <!-- নতুন ফি যোগ বাটন -->
        <div class="mb-4">
            <a href="{{ route('payments.create', $student) }}"
                class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                + নতুন ফি যোগ করুন
            </a>
        </div>

        <!-- পেমেন্ট টেবিল -->
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-300 divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">তারিখ</th>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">ফি ধরন</th>
                        <th class="px-4 py-2 text-right text-sm font-medium text-gray-700">টাকার পরিমাণ</th>
                        <th class="px-4 py-2 text-center text-sm font-medium text-gray-700">বছর</th>
                        <th class="px-4 py-2 text-center text-sm font-medium text-gray-700">মাস</th>
                        <th class="px-4 py-2 text-center text-sm font-medium text-gray-700">পেমেন্ট পদ্ধতি</th>
                        <th class="px-4 py-2 text-center text-sm font-medium text-gray-700">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $payment->paid_at ? $payment->paid_at->format('d-m-Y') : '-' }}</td>
                            <td class="px-4 py-2">
                                @switch($payment->fee_type)
                                    @case('admission_fee')
                                        ভর্তি ফি
                                    @break

                                    @case('monthly_fee')
                                        মাসিক ফি
                                    @break

                                    @case('form_fillup_fee')
                                        ফরম পূরণ ফি
                                    @break

                                    @case('exam_fee')
                                        পরীক্ষা ফি
                                    @break

                                    @case('weekly_test_fee')
                                        সাপ্তাহিক পরীক্ষা ফি
                                    @break

                                    @default
                                        অন্যান্য
                                @endswitch
                            </td>
                            <td class="px-4 py-2 text-right">{{ number_format($payment->amount, 2) }} টাকা</td>
                            <td class="px-4 py-2 text-center">{{ $payment->year }}</td>
                            <td class="px-4 py-2 text-center">{{ $payment->month ?? '-' }}</td>
                            <td class="px-4 py-2 text-center">{{ $payment->payment_method ?? '-' }}</td>
                            <td class="px-4 py-2 text-center">
                                <a href="{{ route('payments.receipt', [$student, $payment]) }}"
                                    class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm">
                                    রশিদ ডাউনলোড
                                </a>
                                {{-- Print Receipt --}}
                                <a href="{{ route('payments.receipt', [$student, $payment]) }}?print=true" target="_blank"
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                    প্রিন্ট রশিদ
                                </a>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-gray-500">কোনো ফি পাওয়া যায়নি</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <h4 class="mt-4 font-semibold text-right">মোট প্রদত্ত ফি: {{ number_format($total, 2) }} টাকা</h4>
        </div>
    @endsection
