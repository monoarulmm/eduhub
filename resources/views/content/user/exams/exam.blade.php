@extends('layouts.main')
@section('title', 'Guest Exam')

@section('content')

    <!-- Alpine.js for interactive UI -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <div class="bg-slate-50 dark:bg-dark-body min-h-screen py-10 select-none" oncontextmenu="return false"
        style="-webkit-user-select: none; -ms-user-select: none; user-select: none;">

        <div class="container mx-auto px-4 max-w-4xl">
            <div
                class="bg-white dark:bg-dark-card rounded-[2rem] shadow-xl overflow-hidden border border-slate-100 dark:border-dark-border">

                <!-- Exam Header -->
                <div
                    class="bg-primary-600 p-6 md:p-8 text-white flex flex-col md:flex-row justify-between items-center gap-4">
                    <div>
                        <h2 class="text-2xl md:text-3xl font-black italic">{{ $exam->title }}</h2>
                        <p class="text-white/80 text-sm mt-1">{{ $exam->instructions }}</p>
                        <div class="flex items-center gap-4 mt-3 text-xs font-bold uppercase tracking-widest text-white/70">
                            <span><i class="far fa-calendar-alt mr-1"></i>
                                {{ \Carbon\Carbon::parse($exam->exam_date)->format('d M Y') }}</span>
                        </div>
                    </div>
                    <div class="bg-white/20 backdrop-blur-md px-6 py-3 rounded-2xl border border-white/30 text-center">
                        <p class="text-[10px] uppercase font-black tracking-tighter opacity-80">Time Remaining</p>
                        <span id="timer" class="text-2xl font-black tracking-widest text-yellow-300">00:00</span>
                    </div>
                </div>

                <div class="p-6 md:p-10">
                    <div id="exam-container">
                        @if ($questions->isNotEmpty())
                            <form id="guestExamForm" action="{{ route('guest.exam.submit', $exam->id) }}" method="POST"
                                enctype="multipart/form-data" class="space-y-8">
                                @csrf

                                <!-- Guest Info Section -->
                                <div
                                    class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-slate-50 dark:bg-slate-900/50 p-6 rounded-[1.5rem] border border-slate-100 dark:border-dark-border">
                                    <div class="col-span-2">
                                        <h4
                                            class="font-black text-slate-800 dark:text-white uppercase text-sm tracking-widest border-b pb-2 inline-block border-primary-600">
                                            Student Information</h4>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-black text-slate-500 uppercase mb-2">Your
                                            Name</label>
                                        <input type="text" name="guest_name" required
                                            class="w-full bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary-600 outline-none transition-all dark:text-white">
                                    </div>

                                    <div>
                                        <label class="block text-xs font-black text-slate-500 uppercase mb-2">Email
                                            Address</label>
                                        <input type="email" name="guest_email" required
                                            class="w-full bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary-600 outline-none transition-all dark:text-white">
                                    </div>

                                    <div>
                                        <label class="block text-xs font-black text-slate-500 uppercase mb-2">Phone
                                            Number</label>
                                        <input type="text" name="guest_phone" required
                                            class="w-full bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary-600 outline-none transition-all dark:text-white">
                                    </div>

                                    <div>
                                        <label class="block text-xs font-black text-slate-500 uppercase mb-2">Education
                                            Level</label>
                                        <select name="guest_dept" required
                                            class="w-full bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary-600 outline-none transition-all dark:text-white">
                                            <option value="">-- Select --</option>
                                            <optgroup label="Diploma in" class="text-primary-600 font-bold">
                                                <option value="Diploma in Computer text-slate-800">Diploma in Computer
                                                </option>
                                                <option value="Diploma in Electrical">Diploma in Electrical</option>
                                                <option value="Diploma in Civil">Diploma in Civil</option>
                                                <option value="Diploma in Mechanical">Diploma in Mechanical</option>
                                            </optgroup>
                                            <optgroup label="BSc in" class="text-primary-600 font-bold">
                                                <option value="BSc in CSE">BSc in CSE</option>
                                                <option value="BSc in EEE">BSc in EEE</option>
                                                <option value="BSc in Civil">BSc in Civil</option>
                                            </optgroup>
                                        </select>
                                    </div>
                                </div>

                                <!-- Questions List -->
                                <div class="space-y-6 mt-10">
                                    @foreach ($questions as $index => $q)
                                        <div class="question p-6 rounded-3xl border border-slate-100 dark:border-dark-border bg-white dark:bg-dark-card/40 transition-all hover:border-primary-600/30 group"
                                            data-time="{{ $q->time ?? 1 }}">
                                            <div class="flex gap-4">
                                                <span
                                                    class="flex-shrink-0 w-10 h-10 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center font-black text-primary-600 group-hover:bg-primary-600 group-hover:text-white transition-colors">
                                                    {{ $index + 1 }}
                                                </span>
                                                <div class="w-full">
                                                    <p class="text-lg font-bold text-slate-800 dark:text-slate-200 mb-4">
                                                        {{ $q->question }}</p>

                                                    @if ($q->type === 'mcq')
                                                        @php $options = json_decode($q->options, true) ?? []; @endphp
                                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                                            @foreach ($options as $opt)
                                                                <label
                                                                    class="flex items-center gap-3 p-4 rounded-2xl border border-slate-100 dark:border-dark-border cursor-pointer hover:bg-primary-50 dark:hover:bg-primary-600/10 transition-all has-[:checked]:border-primary-600 has-[:checked]:bg-primary-50 dark:has-[:checked]:bg-primary-600/20">
                                                                    <input type="radio"
                                                                        name="answers[{{ $q->id }}][text]"
                                                                        value="{{ $opt }}"
                                                                        class="w-4 h-4 text-primary-600 border-slate-300 focus:ring-primary-600">
                                                                    <span
                                                                        class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $opt }}</span>
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        <div class="space-y-4">
                                                            <textarea name="answers[{{ $q->id }}][text]" rows="4" placeholder="Type your answer here..."
                                                                class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-2xl px-4 py-3 text-slate-800 dark:text-white focus:ring-2 focus:ring-primary-600 outline-none transition-all"></textarea>

                                                            <div class="flex items-center justify-center w-full">
                                                                <label
                                                                    class="flex flex-col items-center justify-center w-full h-32 border-2 border-slate-300 border-dashed rounded-2xl cursor-pointer bg-slate-50 dark:bg-slate-900/30 hover:bg-slate-100 dark:border-slate-700 dark:hover:border-primary-600 transition-all">
                                                                    <div
                                                                        class="flex flex-col items-center justify-center pt-5 pb-6">
                                                                        <i
                                                                            class="fas fa-cloud-upload-alt text-2xl text-slate-400 mb-2"></i>
                                                                        <p
                                                                            class="text-xs text-slate-500 font-bold uppercase tracking-tighter">
                                                                            Upload Hand-written Image</p>
                                                                    </div>
                                                                    <input type="file"
                                                                        name="answers[{{ $q->id }}][images][]"
                                                                        multiple accept="image/*" class="hidden" />
                                                                </label>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Submit Button -->
                                <div class="pt-10 flex justify-center">
                                    <button type="submit"
                                        class="w-full md:w-auto bg-primary-600 hover:bg-primary-700 text-white font-black py-4 px-12 rounded-2xl shadow-xl shadow-primary-600/20 transition-all active:scale-95 uppercase tracking-widest flex items-center justify-center gap-3">
                                        <i class="fas fa-paper-plane"></i>
                                        Submit Examination
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="text-center py-20">
                                <div
                                    class="w-20 h-20 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-folder-open text-3xl text-slate-400"></i>
                                </div>
                                <h4 class="text-xl font-bold text-slate-800 dark:text-white">No Questions Found</h4>
                                <p class="text-slate-500">এখনো কোনো প্রশ্ন আপলোড করা হয়নি।</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS Core Logic -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // 1. Protection Against Copy/Paste/Right-Click
            document.addEventListener('keydown', function(e) {
                if (e.ctrlKey && (e.key === 'c' || e.key === 'v' || e.key === 'u' || e.key === 'i')) {
                    e.preventDefault();
                }
            });

            // 2. Timer Logic
            const examId = "{{ $exam->id }}";
            const storageKey = `exam_${examId}_end_time`;
            const container = document.getElementById("exam-container");
            const timerEl = document.getElementById("timer");

            let totalMinutes = 0;
            document.querySelectorAll('.question').forEach(q => {
                const t = parseInt(q.dataset.time);
                totalMinutes += (!isNaN(t) && t > 0) ? t : 1;
            });

            if (totalMinutes <= 0) return;

            let endTime = localStorage.getItem(storageKey);
            if (!endTime) {
                endTime = Date.now() + (totalMinutes * 60 * 1000);
                localStorage.setItem(storageKey, endTime);
            } else {
                endTime = parseInt(endTime);
            }

            const checkExpired = () => {
                if (Date.now() >= endTime) {
                    container.innerHTML = `
                <div class="text-center py-20 bg-white dark:bg-dark-card rounded-3xl">
                    <div class="w-24 h-24 bg-red-100 dark:bg-red-900/30 text-red-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-hourglass-end text-4xl"></i>
                    </div>
                    <h4 class="text-2xl font-black text-slate-800 dark:text-white">⏰ Exam Time Expired</h4>
                    <p class="text-slate-500 mt-2 px-10">নির্ধারিত সময় শেষ হয়ে গেছে। সিস্টেমটি স্বয়ংক্রিয়ভাবে আপনার উত্তর জমা দিয়েছে।</p>
                </div>`;
                    localStorage.removeItem(storageKey);
                    return true;
                }
                return false;
            };

            if (checkExpired()) return;

            const countdown = setInterval(() => {
                const remaining = Math.floor((endTime - Date.now()) / 1000);
                if (remaining <= 0) {
                    clearInterval(countdown);
                    localStorage.removeItem(storageKey);
                    Swal.fire({
                        title: 'Time is Up!',
                        text: 'Your allocated time has ended. Submitting automatically...',
                        icon: 'info',
                        timer: 3000,
                        showConfirmButton: false,
                        allowOutsideClick: false
                    }).then(() => {
                        document.getElementById("guestExamForm").submit();
                    });
                } else {
                    const m = Math.floor(remaining / 60);
                    const s = remaining % 60;
                    timerEl.textContent =
                        `${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
                }
            }, 1000);
        });
    </script>

    <style>
        /* Prevent selection */
        body {
            -webkit-touch-callout: none;
            -webkit-user-select: none;
            -khtml-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        input,
        textarea {
            user-select: text !important;
            /* Allow typing */
        }
    </style>

@endsection
