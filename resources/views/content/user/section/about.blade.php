<!-- About Section -->
<section id="about" class="py-24 bg-white dark:bg-dark-body overflow-hidden transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <div class="flex flex-col lg:row items-center gap-16 lg:flex-row">

            <!-- Image Part with Creative Frames -->
            <div class="w-full lg:w-5/12 relative group">
                <div class="relative z-10 overflow-hidden rounded-[2.5rem]">
                    <img src="{{ asset('storage/' . ($page->about_img ?? 'default.jpg')) }}" alt="About IT Tech BD"
                        class="shadow-2xl border-8 border-white dark:border-dark-border w-full object-cover h-[500px] transition-transform duration-700 group-hover:scale-110">
                </div>

                <!-- Decorative Elements -->
                <div
                    class="absolute -bottom-6 -right-6 w-32 h-32 bg-primary-600 rounded-3xl -z-0 hidden md:block opacity-20 group-hover:opacity-100 transition-opacity">
                </div>
                <div
                    class="absolute -top-6 -left-6 w-32 h-32 border-4 border-primary-500/30 rounded-3xl -z-0 hidden md:block">
                </div>

                <!-- Experience Badge -->
                <div
                    class="absolute bottom-10 left-10 bg-white/90 dark:bg-dark-card/90 backdrop-blur-md p-6 rounded-2xl shadow-xl z-20 border border-primary-500/20">
                    <p class="text-4xl font-black text-primary-600">১০+</p>
                    <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest">বছরের
                        অভিজ্ঞতা</p>
                </div>
            </div>

            <!-- Content Part -->
            <div class="w-full lg:w-7/12">
                <div class="mb-8">
                    <span
                        class="inline-block py-1 px-4 rounded-full bg-primary-500/10 text-primary-600 text-xs font-bold uppercase tracking-widest mb-4">
                        আমাদের সম্পর্কে জানুন
                    </span>
                    <h2 class="text-3xl md:text-5xl font-black text-slate-900 dark:text-white leading-tight mb-6">
                        {{ $page->about_title ?? 'সাফল্যের পথে আপনার বিশ্বস্ত সঙ্গী' }}
                    </h2>
                    <p class="text-slate-600 dark:text-slate-400 text-lg leading-relaxed mb-8">
                        {{ $page->about_description ?? 'আমাদের লক্ষ্য হলো আপনাকে আধুনিক প্রযুক্তিতে দক্ষ করে তোলা।' }}
                    </p>
                </div>

                <!-- Dynamic Categories (Badges) -->
                <div class="mb-10">
                    <p class="text-sm font-bold text-slate-800 dark:text-slate-200 mb-4 flex items-center">
                        <span class="w-8 h-[2px] bg-primary-600 mr-3"></span>
                        আমাদের স্পেশালাইজেশন
                    </p>
                    <div class="flex flex-wrap gap-3">
                        @isset($categories)
                            @foreach ($categories as $category)
                                <div
                                    class="group flex items-center bg-slate-50 dark:bg-dark-card hover:bg-primary-600 border border-slate-100 dark:border-dark-border px-5 py-3 rounded-2xl transition-all duration-300 cursor-default">
                                    <i
                                        class="fa-solid fa-check-circle text-primary-600 group-hover:text-white mr-2 transition"></i>
                                    <span
                                        class="text-sm font-bold text-slate-700 dark:text-slate-300 group-hover:text-white transition">
                                        {{ $category->name }}
                                    </span>
                                </div>
                            @endforeach
                        @endisset
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap gap-4 pt-4 border-t border-slate-100 dark:border-dark-border">
                    <a href="#contact"
                        class="flex items-center justify-center bg-primary-600 text-white px-8 py-4 rounded-2xl font-bold shadow-lg shadow-primary-500/20 hover:bg-primary-700 hover:-translate-y-1 transition-all">
                        <i class="fa-solid fa-paper-plane mr-2"></i> যোগাযোগ করুন
                    </a>

                    <a href="{{ route('admission.contact') }}"
                        class="flex items-center justify-center bg-transparent border-2 border-primary-600 text-primary-600 dark:text-primary-500 px-8 py-4 rounded-2xl font-bold hover:bg-primary-600 hover:text-white transition-all">
                        <i class="fa-solid fa-graduation-cap mr-2"></i> অ্যাডমিশন নিন
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Additional Feature Bar -->
<div class="max-w-7xl mx-auto px-4 lg:px-8 -mt-10 mb-20 relative z-20">
    <div
        class="grid grid-cols-1 md:grid-cols-3 gap-0 rounded-[2.5rem] overflow-hidden shadow-2xl dark:shadow-none border dark:border-dark-border">
        <!-- Feature 1 -->
        <div
            class="bg-white dark:bg-dark-card p-8 flex items-center space-x-5 border-r border-slate-100 dark:border-dark-border">
            <div
                class="w-12 h-12 flex items-center justify-center rounded-xl bg-primary-500/10 text-primary-600 text-2xl">
                <i class="fa-solid fa-user-tie"></i>
            </div>
            <div>
                <h5 class="text-slate-900 dark:text-white font-bold text-sm">দক্ষ মেন্টরশিপ</h5>
                <p class="text-slate-500 dark:text-slate-400 text-xs mt-1">সরাসরি গাইডলাইন পাবেন</p>
            </div>
        </div>
        <!-- Feature 2 -->
        <div
            class="bg-white dark:bg-dark-card p-8 flex items-center space-x-5 border-r border-slate-100 dark:border-dark-border">
            <div
                class="w-12 h-12 flex items-center justify-center rounded-xl bg-primary-500/10 text-primary-600 text-2xl">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <div>
                <h5 class="text-slate-900 dark:text-white font-bold text-sm">লাইফটাইম এক্সেস</h5>
                <p class="text-slate-500 dark:text-slate-400 text-xs mt-1">শিখুন নিজের সময় মতো</p>
            </div>
        </div>
        <!-- Feature 3 -->
        <div class="bg-white dark:bg-dark-card p-8 flex items-center space-x-5">
            <div
                class="w-12 h-12 flex items-center justify-center rounded-xl bg-primary-500/10 text-primary-600 text-2xl">
                <i class="fa-solid fa-headset"></i>
            </div>
            <div>
                <h5 class="text-slate-900 dark:text-white font-bold text-sm">২৪/৭ সাপোর্ট</h5>
                <p class="text-slate-500 dark:text-slate-400 text-xs mt-1">সব সমস্যার সমাধান</p>
            </div>
        </div>
    </div>
</div>
