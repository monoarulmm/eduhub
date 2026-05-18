<!-- Online Exams Section Start -->
<section class="py-16 md:py-24 bg-slate-50 dark:bg-dark-body">
    <div class="container mx-auto px-4 max-w-7xl">

        <!-- Section Title -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <div class="text-center md:text-left">
                <span class="text-primary-600 font-black tracking-widest uppercase text-xs">📝 Evaluation</span>
                <h2 class="text-3xl md:text-4xl font-black text-slate-800 dark:text-white mt-2 italic">
                    Online Exams
                </h2>
                <p class="text-slate-500 dark:text-slate-400 mt-2 font-medium">Participate in our latest exams and test
                    your knowledge!</p>
            </div>
            <div class="h-1 w-20 bg-primary-600 rounded-full hidden md:block"></div>
        </div>

        @if ($onlineexams->isEmpty())
            <!-- Empty State -->
            <div
                class="text-center py-20 bg-white dark:bg-dark-card rounded-[2rem] border border-dashed border-slate-200 dark:border-dark-border">
                <img src="{{ asset('images/empty.svg') }}" alt="No exams" class="mx-auto w-32 md:w-40 opacity-50">
                <h5 class="mt-6 text-slate-400 font-bold text-lg italic uppercase tracking-widest">No exams available
                    right now 😅</h5>
            </div>
        @else
            <!-- Exam Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($onlineexams as $exam)
                    <div
                        class="group bg-white dark:bg-dark-card rounded-[2rem] shadow-sm border border-slate-100 dark:border-dark-border overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-xl hover:shadow-primary-600/10">

                        <!-- Exam Header -->
                        <div class="bg-gradient-to-r from-primary-600 to-orange-400 p-6">
                            <h5 class="text-white font-black text-xl leading-tight italic truncate">
                                {{ $exam->title }}
                            </h5>
                        </div>

                        <!-- Exam Details -->
                        <div class="p-8">
                            <ul class="space-y-4 mb-8">
                                <li class="flex items-center gap-3 text-slate-600 dark:text-slate-400">
                                    <span
                                        class="w-8 h-8 rounded-lg bg-primary-50 dark:bg-primary-900/20 flex items-center justify-center text-primary-600 text-sm">
                                        <i class="fas fa-book"></i>
                                    </span>
                                    <span class="text-sm"><strong>Course:</strong>
                                        {{ $exam->course->name ?? '-' }}</span>
                                </li>
                                <li class="flex items-center gap-3 text-slate-600 dark:text-slate-400">
                                    <span
                                        class="w-8 h-8 rounded-lg bg-primary-50 dark:bg-primary-900/20 flex items-center justify-center text-primary-600 text-sm">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                    <span class="text-sm"><strong>Date:</strong>
                                        {{ \Carbon\Carbon::parse($exam->exam_date)->format('d M Y') }}</span>
                                </li>
                                <li class="flex items-center gap-3 text-slate-600 dark:text-slate-400">
                                    <span
                                        class="w-8 h-8 rounded-lg bg-primary-50 dark:bg-primary-900/20 flex items-center justify-center text-primary-600 text-sm">
                                        <i class="fas fa-bullseye"></i>
                                    </span>
                                    <span class="text-sm"><strong>Marks:</strong> {{ $exam->total_marks }}</span>
                                </li>
                                <li class="flex items-center gap-3 text-slate-600 dark:text-slate-400">
                                    <span
                                        class="w-8 h-8 rounded-lg bg-primary-50 dark:bg-primary-900/20 flex items-center justify-center text-primary-600 text-sm">
                                        <i class="fas fa-tags"></i>
                                    </span>
                                    <span class="text-sm"><strong>Fee:</strong>
                                        <span
                                            class="{{ $exam->fee == 0 ? 'text-green-500 font-black' : 'text-slate-800 dark:text-white' }}">
                                            {{ $exam->fee == 0 ? 'FREE' : number_format($exam->fee) . ' ৳' }}
                                        </span>
                                    </span>
                                </li>
                            </ul>

                            <!-- Start Button Logic -->
                            @if ($exam->fee == 0)
                                @if (auth()->check())
                                    <a href="{{ route('student.exam.take', $exam->id) }}"
                                        class="block text-center bg-primary-600 hover:bg-primary-700 text-white font-black py-3.5 rounded-2xl shadow-lg shadow-primary-600/20 transition-all active:scale-95 text-sm uppercase tracking-widest">
                                        ▶️ Start Exam
                                    </a>
                                @else
                                    <a href="{{ route('guest.exam.take', $exam->id) }}"
                                        class="block text-center bg-green-600 hover:bg-green-700 text-white font-black py-3.5 rounded-2xl shadow-lg shadow-green-600/20 transition-all active:scale-95 text-sm uppercase tracking-widest">
                                        ▶️ Start as Guest
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('exam.payment.page', $exam->id) }}"
                                    class="block text-center bg-amber-500 hover:bg-amber-600 text-white font-black py-3.5 rounded-2xl shadow-lg shadow-amber-500/20 transition-all active:scale-95 text-sm uppercase tracking-widest">
                                    💳 Pay & Start Exam
                                </a>
                            @endif
                        </div>

                        <!-- Card Footer -->
                        <div class="px-8 pb-6 flex justify-between items-center">
                            <span
                                class="px-4 py-1 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-black uppercase rounded-full tracking-tighter">
                                {{ $exam->type ?? 'General' }}
                            </span>
                            <div
                                class="w-10 h-10 flex items-center justify-center text-primary-600/20 group-hover:text-primary-600 transition-colors">
                                <i class="fas fa-pencil-alt text-2xl"></i>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Show More -->
            @if (\App\Models\Exam::where('fee', 0)->count() > 3)
                <div class="text-center mt-12">
                    <a href="{{ route('guest.exam.online') }}"
                        class="inline-flex items-center gap-2 border-2 border-primary-600 text-primary-600 dark:text-primary-500 font-black px-8 py-3 rounded-2xl hover:bg-primary-600 hover:text-white transition-all duration-300 uppercase text-xs tracking-widest">
                        See All Free Exams <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            @endif
        @endif
    </div>
</section>
