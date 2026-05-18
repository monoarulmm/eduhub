@extends('layouts.main')
@section('title', 'Offline Exam Enrollment')

@section('content')

    <div class="bg-slate-50 dark:bg-dark-body min-h-screen py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">

                <!-- Enrollment Card -->
                <div
                    class="bg-white dark:bg-dark-card rounded-[2.5rem] shadow-2xl shadow-primary-600/5 overflow-hidden border border-slate-100 dark:border-dark-border">

                    <!-- Header Section -->
                    <div class="bg-gradient-to-r from-primary-600 to-indigo-600 p-8 md:p-10 text-white relative">
                        <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-4">
                            <div class="text-center md:text-left">
                                <h2
                                    class="text-2xl md:text-3xl font-black italic uppercase tracking-tight flex items-center gap-3">
                                    <i class="fas fa-file-signature"></i> Offline Exam Enrollment
                                </h2>
                                <p class="text-primary-100 font-bold text-sm mt-1 uppercase tracking-widest opacity-80">
                                    Enroll now & get your Admit Card</p>
                            </div>
                            <div class="hidden md:block">
                                <div
                                    class="bg-white/10 backdrop-blur-md px-6 py-3 rounded-2xl border border-white/20 text-xs font-black uppercase tracking-tighter">
                                    Exam Registry v3.0
                                </div>
                            </div>
                        </div>
                        <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
                    </div>

                    <div class="p-6 md:p-10">

                        {{-- Success & Error Messages --}}
                        @if (session('success'))
                            <div
                                class="mb-8 p-4 bg-emerald-50 dark:bg-emerald-900/20 border-l-4 border-emerald-500 rounded-xl text-emerald-700 dark:text-emerald-400 font-bold flex items-center gap-3">
                                <i class="fas fa-check-circle"></i> {{ session('success') }}
                            </div>
                        @endif
                        @if (session('error'))
                            <div
                                class="mb-8 p-4 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 rounded-xl text-red-700 dark:text-red-400 font-bold flex items-center gap-3">
                                <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                            </div>
                        @endif

                        <form action="{{ route('guest.enroll') }}" method="POST" id="enrollForm">
                            @csrf

                            <!-- User Info Grid -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase ml-2 tracking-widest">Full
                                        Name</label>
                                    <input type="text" name="name" required
                                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-2xl px-5 py-4 text-slate-800 dark:text-white font-bold focus:ring-4 focus:ring-primary-600/10 focus:border-primary-600 outline-none transition-all"
                                        placeholder="Enter your name">
                                </div>

                                <div class="space-y-2">
                                    <label
                                        class="text-[10px] font-black text-slate-400 uppercase ml-2 tracking-widest">Phone
                                        Number</label>
                                    <input type="text" name="phone" required
                                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-2xl px-5 py-4 text-slate-800 dark:text-white font-bold focus:ring-4 focus:ring-primary-600/10 focus:border-primary-600 outline-none transition-all"
                                        placeholder="01XXXXXXXXX">
                                </div>

                                <div class="space-y-2">
                                    <label
                                        class="text-[10px] font-black text-slate-400 uppercase ml-2 tracking-widest">Education
                                        Level</label>
                                    <select name="dept" id="dept" required
                                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-2xl px-5 py-4 text-slate-800 dark:text-white font-bold focus:ring-4 focus:ring-primary-600/10 focus:border-primary-600 outline-none transition-all appearance-none cursor-pointer">
                                        <option value="">-- Select Education --</option>
                                        <optgroup label="Diploma in" class="font-bold text-primary-600">
                                            <option value="Diploma in Computer">Diploma in Computer</option>
                                            <option value="Diploma in Electrical">Diploma in Electrical</option>
                                            <option value="Diploma in Civil">Diploma in Civil</option>
                                            <option value="Diploma in Mechanical">Diploma in Mechanical</option>
                                            <option value="Diploma in Electronics">Diploma in Electronics</option>
                                            <option value="Diploma in Textile">Diploma in Textile</option>
                                        </optgroup>
                                        <optgroup label="BSc in" class="font-bold text-primary-600">
                                            <option value="BSc in CSE">BSc in CSE</option>
                                            <option value="BSc in Civil">BSc in CE</option>
                                            <option value="BSc in Mechanical">BSc in ME</option>
                                            <option value="BSc in EEE">BSc in EEE</option>
                                            <option value="BSc in Textile">BSc in TE</option>
                                        </optgroup>
                                        <optgroup label="Others" class="font-bold text-primary-600">
                                            <option value="HSC">HSC</option>
                                            <option value="SSC">SSC</option>
                                            <option value="Others">Others</option>
                                        </optgroup>
                                    </select>
                                </div>
                            </div>

                            <!-- Exam Selection Table -->
                            <div
                                class="overflow-x-auto rounded-3xl border border-slate-100 dark:border-dark-border shadow-sm mb-8">
                                <table class="w-full text-left border-collapse">
                                    <thead class="bg-slate-50 dark:bg-slate-900/50">
                                        <tr>
                                            <th
                                                class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center w-20">
                                                <input type="checkbox" id="select_all"
                                                    class="w-5 h-5 rounded-md border-slate-300 text-primary-600 focus:ring-primary-600 cursor-pointer">
                                            </th>
                                            <th
                                                class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                                Exam Title</th>
                                            <th
                                                class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                                Exam Date</th>
                                            <th
                                                class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">
                                                Fee (৳)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 dark:divide-dark-border">
                                        @forelse($exams as $exam)
                                            <tr
                                                class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors group">
                                                <td class="px-6 py-5 text-center">
                                                    <input type="checkbox" name="exam_ids[]" value="{{ $exam->id }}"
                                                        data-fee="{{ $exam->fee }}"
                                                        class="exam_checkbox w-5 h-5 rounded-md border-slate-300 text-primary-600 focus:ring-primary-600 cursor-pointer transition-transform group-hover:scale-110">
                                                </td>
                                                <td class="px-6 py-5">
                                                    <p
                                                        class="font-black text-slate-700 dark:text-slate-200 group-hover:text-primary-600 transition-colors">
                                                        {{ $exam->title }}</p>
                                                </td>
                                                <td class="px-6 py-5">
                                                    <span
                                                        class="px-3 py-1 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 text-xs font-bold rounded-lg border border-slate-200 dark:border-dark-border">
                                                        {{ \Carbon\Carbon::parse($exam->exam_date)->format('d-m-Y') }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-5 text-right font-black text-primary-600">
                                                    {{ $exam->fee }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4"
                                                    class="px-6 py-20 text-center text-slate-400 font-bold uppercase tracking-widest">
                                                    No exams available right now.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <!-- Summary Section -->
                            <div
                                class="flex flex-col md:flex-row justify-between items-center gap-6 bg-slate-50 dark:bg-slate-900/50 p-8 rounded-[2rem] border border-slate-100 dark:border-dark-border">
                                <div class="space-y-1 text-center md:text-left">
                                    <p
                                        class="text-xs font-black text-slate-400 uppercase tracking-widest flex items-center justify-center md:justify-start gap-2">
                                        <i class="fas fa-gift text-primary-600"></i> Full Exam Package Fee:
                                        <span class="text-slate-800 dark:text-white"><span
                                                id="full_discount">{{ $setting->full_exam_discount ?? 0 }}</span>৳</span>
                                    </p>
                                    <p class="text-[10px] text-slate-400 font-medium italic">*Select all exams to get the
                                        package price.</p>
                                </div>

                                <div class="text-center md:text-right">
                                    <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Total
                                        Payable Amount</p>
                                    <p class="text-4xl font-black text-primary-600 tracking-tighter"><span
                                            id="total_fee">0.00</span>৳</p>
                                </div>
                            </div>

                            <!-- Submit Button Section -->
                            <div class="mt-10 text-center md:text-right">
                                <button type="submit" id="submitBtn"
                                    class="w-full md:w-auto inline-flex items-center justify-center gap-3 bg-emerald-600 hover:bg-emerald-700 text-white font-black py-5 px-12 rounded-2xl shadow-xl shadow-emerald-600/20 transition-all active:scale-95 uppercase tracking-widest text-sm">
                                    <i class="fas fa-id-card"></i>
                                    <span id="btnText">Proceed & Get Admit Card</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <p class="text-center mt-10 text-[10px] text-slate-400 font-bold uppercase tracking-[0.3em]">
                    Registry Enrollment System &copy; {{ date('Y') }}
                </p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAll = document.getElementById('select_all');
            const checkboxes = document.querySelectorAll('.exam_checkbox');
            const totalFeeEl = document.getElementById('total_fee');
            const btnText = document.getElementById('btnText');
            const submitBtn = document.getElementById('submitBtn');
            const fullDiscount = parseFloat(document.getElementById('full_discount').innerText);

            function calculateTotal() {
                let total = 0;
                let checkedCount = 0;

                checkboxes.forEach(cb => {
                    if (cb.checked) {
                        total += parseFloat(cb.dataset.fee);
                        checkedCount++;
                    }
                });

                // Apply full package discount logic if all are selected
                if (checkboxes.length > 0 && checkedCount === checkboxes.length) {
                    total = fullDiscount;
                }

                totalFeeEl.innerText = total.toFixed(2);

                // ✅ Logic: Update button if amount is 0
                if (total <= 0 && checkedCount > 0) {
                    btnText.innerText = "Download Free Admit Card";
                    submitBtn.classList.replace('bg-emerald-600', 'bg-indigo-600');
                    submitBtn.classList.replace('shadow-emerald-600/20', 'shadow-indigo-600/20');
                } else {
                    btnText.innerText = "Proceed & Get Admit Card";
                    submitBtn.classList.replace('bg-indigo-600', 'bg-emerald-600');
                    submitBtn.classList.replace('shadow-indigo-600/20', 'shadow-emerald-600/20');
                }
            }

            selectAll.addEventListener('change', function() {
                checkboxes.forEach(cb => cb.checked = this.checked);
                calculateTotal();
            });

            checkboxes.forEach(cb => {
                cb.addEventListener('change', function() {
                    // Uncheck 'Select All' if one item is unchecked
                    if (!this.checked) selectAll.checked = false;
                    // Check 'Select All' if all items are checked
                    if (document.querySelectorAll('.exam_checkbox:checked').length === checkboxes
                        .length) {
                        selectAll.checked = true;
                    }
                    calculateTotal();
                });
            });
        });
    </script>
@endsection
