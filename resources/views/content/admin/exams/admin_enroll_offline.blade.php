@extends('layouts.admin')
@section('title', 'Offline Exam Enrollment')
<base href="/public">

@section('content')
    <div class="p-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-indigo-600 text-white flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold">📝 Offline Exam Enrollment (Admin)</h3>
                        <p class="text-indigo-200 text-sm">Enroll a candidate and generate admit card immediately</p>
                    </div>
                    <div class="text-sm text-indigo-100">Admin Panel</div>
                </div>

                <div class="p-6">
                    {{-- Flash messages --}}
                    @if (session('success'))
                        <div class="mb-4 p-3 rounded bg-green-50 text-green-800 border border-green-200">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="mb-4 p-3 rounded bg-red-50 text-red-800 border border-red-200">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.offline.enroll') }}" method="POST" id="adminEnrollForm">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Full Name</label>
                                <input type="text" name="name" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                    placeholder="Enter full name">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                                <input type="text" name="phone" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                    placeholder="01XXXXXXXXX">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Department</label>
                                <select name="dept" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">-- Select Education Level --</option>

                                    <!-- Diploma Section -->
                                    <optgroup label="Diploma in">
                                        <option value="Diploma in Computer">Diploma in Computer</option>
                                        <option value="Diploma in Electrical">Diploma in Electrical</option>
                                        <option value="Diploma in Civil">Diploma in Civil</option>
                                        <option value="Diploma in Mechanical">Diploma in Mechanical</option>
                                        <option value="Diploma in Electronics">Diploma in Electronics</option>
                                        <option value="Diploma in Textile">Diploma in Textile</option>
                                    </optgroup>

                                    <!-- BSc Section -->
                                    <optgroup label="BSc in">
                                        <option value="BSc in Computer">BSc in Computer</option>
                                        <option value="BSc in Electrical">BSc in Electrical</option>
                                        <option value="BSc in Civil">BSc in Civil</option>
                                        <option value="BSc in Mechanical">BSc in Mechanical</option>
                                        <option value="BSc in Electronics">BSc in Electronics</option>
                                        <option value="BSc in Textile">BSc in Textile</option>
                                    </optgroup>

                                    <!-- Other Levels -->
                                    <optgroup label="Others">
                                        <option value="HSC">HSC</option>
                                        <option value="SSC">SSC</option>
                                        <option value="Others">Others</option>
                                    </optgroup>
                                </select>
                            </div>

                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">
                                            <input type="checkbox" id="select_all" class="h-4 w-4 text-indigo-600">
                                        </th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Exam Title</th>
                                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">Fee (৳)</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @forelse($exams as $exam)
                                        <tr>
                                            <td class="px-4 py-3">
                                                <input type="checkbox" class="exam_checkbox h-4 w-4 text-indigo-600"
                                                    name="exam_ids[]" value="{{ $exam->id }}"
                                                    data-fee="{{ $exam->fee }}">
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-700">{{ $exam->title }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-700 text-right">
                                                {{ number_format($exam->fee, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-4 py-6 text-center text-sm text-gray-400">No exams
                                                available.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 bg-gray-50 p-4 rounded">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                                <div>
                                    <p class="text-sm text-gray-600">🎁 <span class="font-semibold">Full Exam
                                            Discount:</span> <span
                                            id="full_discount">{{ $setting->full_exam_discount ?? 0 }}</span>৳</p>
                                </div>

                                <div class="text-right">
                                    <p class="text-sm text-gray-600">Selected: <span id="selected_count">0</span></p>
                                    <p class="text-xl font-semibold">Total Fee: <span id="total_fee">0.00</span>৳</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 text-right">
                            <button type="submit"
                                class="inline-flex items-center px-5 py-2 bg-indigo-600 text-white rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none">Enroll
                                & Generate Admit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAll = document.getElementById('select_all');
            const checkboxes = document.querySelectorAll('.exam_checkbox');
            const totalFeeEl = document.getElementById('total_fee');
            const fullDiscount = parseFloat(document.getElementById('full_discount').innerText) || 0;
            const selectedCountEl = document.getElementById('selected_count');

            function calculateTotal() {
                let total = 0;
                let checkedCount = 0;

                checkboxes.forEach(cb => {
                    if (cb.checked) {
                        total += parseFloat(cb.dataset.fee) || 0;
                        checkedCount++;
                    }
                });

                if (checkedCount === checkboxes.length && checkboxes.length > 0) {
                    total = fullDiscount;
                }

                totalFeeEl.innerText = total.toFixed(2);
                selectedCountEl.innerText = checkedCount;
            }

            selectAll && selectAll.addEventListener('change', function() {
                checkboxes.forEach(cb => cb.checked = this.checked);
                calculateTotal();
            });

            checkboxes.forEach(cb => cb.addEventListener('change', calculateTotal));
        });
    </script>
@endsection
