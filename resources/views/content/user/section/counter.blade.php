<!-- Counter Up Section Start -->
<section class="py-16 md:py-24 bg-white dark:bg-dark-body relative overflow-hidden">

    <!-- Background Decorative Circle (Optional) -->
    <div class="absolute -top-24 -left-24 w-64 h-64 bg-orange-100 dark:bg-orange-900/10 rounded-full blur-3xl"></div>

    <div class="container mx-auto px-4 max-w-7xl relative z-10">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">

            <!-- Teachers & Staff -->
            <div class="group">
                <div
                    class="h-full p-8 rounded-[2rem] bg-slate-50 dark:bg-dark-card border border-slate-100 dark:border-dark-border transition-all duration-500 hover:bg-orange-600 hover:-translate-y-2 flex flex-col items-center text-center">
                    <div
                        class="w-16 h-16 mb-6 rounded-2xl bg-orange-600 text-white flex items-center justify-center text-2xl group-hover:bg-white group-hover:text-orange-600 transition-colors duration-500 shadow-lg shadow-orange-600/20">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div class="flex items-baseline gap-1">
                        <h2
                            class="text-3xl md:text-5xl font-black text-slate-800 dark:text-white italic group-hover:text-white tracking-tighter">
                            {{ $totalstaff }}</h2>
                        <span class="text-orange-600 group-hover:text-white font-bold text-xl">+</span>
                    </div>
                    <h4
                        class="mt-2 text-xs md:text-sm font-black text-slate-500 dark:text-slate-400 group-hover:text-white/90 uppercase tracking-widest">
                        Teachers & Staff
                    </h4>
                </div>
            </div>

            <!-- Courses with Batch -->
            <div class="group">
                <div
                    class="h-full p-8 rounded-[2rem] bg-slate-50 dark:bg-dark-card border border-slate-100 dark:border-dark-border transition-all duration-500 hover:bg-orange-600 hover:-translate-y-2 flex flex-col items-center text-center">
                    <div
                        class="w-16 h-16 mb-6 rounded-2xl bg-orange-600 text-white flex items-center justify-center text-2xl group-hover:bg-white group-hover:text-orange-600 transition-colors duration-500 shadow-lg shadow-orange-600/20">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div class="flex items-baseline gap-1">
                        <h2
                            class="text-3xl md:text-5xl font-black text-slate-800 dark:text-white italic group-hover:text-white tracking-tighter">
                            {{ $totalcoursebatch }}</h2>
                        <span class="text-orange-600 group-hover:text-white font-bold text-xl">+</span>
                    </div>
                    <h4
                        class="mt-2 text-xs md:text-sm font-black text-slate-500 dark:text-slate-400 group-hover:text-white/90 uppercase tracking-widest">
                        Courses With Batch
                    </h4>
                </div>
            </div>

            <!-- Students -->
            <div class="group">
                <div
                    class="h-full p-8 rounded-[2rem] bg-slate-50 dark:bg-dark-card border border-slate-100 dark:border-dark-border transition-all duration-500 hover:bg-orange-600 hover:-translate-y-2 flex flex-col items-center text-center">
                    <div
                        class="w-16 h-16 mb-6 rounded-2xl bg-orange-600 text-white flex items-center justify-center text-2xl group-hover:bg-white group-hover:text-orange-600 transition-colors duration-500 shadow-lg shadow-orange-600/20">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="flex items-baseline gap-1">
                        <h2
                            class="text-3xl md:text-5xl font-black text-slate-800 dark:text-white italic group-hover:text-white tracking-tighter">
                            {{ $totalstudent }}</h2>
                        <span class="text-orange-600 group-hover:text-white font-bold text-xl">+</span>
                    </div>
                    <h4
                        class="mt-2 text-xs md:text-sm font-black text-slate-500 dark:text-slate-400 group-hover:text-white/90 uppercase tracking-widest">
                        Active Students
                    </h4>
                </div>
            </div>

            <!-- Satisfied Clients -->
            <div class="group">
                <div
                    class="h-full p-8 rounded-[2rem] bg-slate-50 dark:bg-dark-card border border-slate-100 dark:border-dark-border transition-all duration-500 hover:bg-orange-600 hover:-translate-y-2 flex flex-col items-center text-center">
                    <div
                        class="w-16 h-16 mb-6 rounded-2xl bg-orange-600 text-white flex items-center justify-center text-2xl group-hover:bg-white group-hover:text-orange-600 transition-colors duration-500 shadow-lg shadow-orange-600/20">
                        <i class="fas fa-laugh-beam"></i>
                    </div>
                    <div class="flex items-baseline gap-1">
                        <h2
                            class="text-3xl md:text-5xl font-black text-slate-800 dark:text-white italic group-hover:text-white tracking-tighter">
                            {{ $totalstudentsatisfied }}</h2>
                        <span class="text-orange-600 group-hover:text-white font-bold text-xl">%</span>
                    </div>
                    <h4
                        class="mt-2 text-xs md:text-sm font-black text-slate-500 dark:text-slate-400 group-hover:text-white/90 uppercase tracking-widest">
                        Satisfied Clients
                    </h4>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- Counter Up Section End -->
