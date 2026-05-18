    <!-- Demo Class Section Start -->
    <section class="py-16 md:py-24 bg-slate-50 dark:bg-dark-body">
        <div class="container mx-auto px-4 max-w-7xl">

            <!-- Section Title -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-4">
                <div>
                    <span class="text-primary-600 font-black tracking-widest uppercase text-xs">🎥 Learning in
                        Action</span>
                    <h2 class="text-3xl md:text-4xl font-black text-slate-800 dark:text-white mt-2 italic">
                        Our Class Moments
                    </h2>
                    <p class="text-slate-500 dark:text-slate-400 mt-2 font-medium">Explore how our students practice and
                        learn.</p>
                </div>
                <div class="hidden md:block w-20 h-1.5 bg-primary-600 rounded-full mb-2"></div>
            </div>

            <!-- Video Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($demovideo as $index => $class)
                    <div
                        class="group bg-white dark:bg-dark-card rounded-[2rem] shadow-sm border border-slate-100 dark:border-dark-border overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-xl hover:shadow-primary-600/10 relative">

                        <!-- Demo Badge -->
                        <div
                            class="absolute top-4 left-4 z-10 bg-primary-600 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest shadow-lg shadow-primary-600/30">
                            Demo
                        </div>

                        <div class="p-5">
                            <!-- Video Container -->
                            <div
                                class="relative w-full aspect-video rounded-2xl overflow-hidden bg-slate-900 shadow-inner group-hover:shadow-2xl transition-all duration-500">
                                @if ($class->y_video)
                                    <iframe class="absolute top-0 left-0 w-full h-full"
                                        src="{{ $class->y_video }}?origin={{ url('/') }}&iv_load_policy=3&modestbranding=1&rel=0&showinfo=0&controls=1"
                                        allowfullscreen allow="autoplay; encrypted-media">
                                    </iframe>
                                @elseif ($class->f_video)
                                    <iframe class="absolute top-0 left-0 w-full h-full"
                                        src="https://www.facebook.com/plugins/video.php?href={{ urlencode($class->f_video) }}&show_text=false&width=500"
                                        scrolling="no" frameborder="0" allowfullscreen
                                        allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
                                    </iframe>
                                @else
                                    <div
                                        class="absolute inset-0 flex flex-col items-center justify-center text-slate-500 bg-slate-100 dark:bg-slate-800">
                                        <i class="fas fa-video-slash text-3xl mb-2"></i>
                                        <p class="text-xs font-bold uppercase tracking-widest">No video available</p>
                                    </div>
                                @endif
                            </div>

                            <!-- Video Info -->
                            <div class="mt-5 text-center px-2">
                                <h3
                                    class="text-slate-800 dark:text-slate-200 font-bold text-base line-clamp-2 leading-snug group-hover:text-primary-600 transition-colors">
                                    {{ $class->title }}
                                </h3>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12 flex justify-center">
                <div
                    class="bg-white dark:bg-dark-card p-2 rounded-2xl shadow-sm border border-slate-100 dark:border-dark-border">
                    {{ $demovideo->links('pagination::tailwind') }}
                </div>
            </div>

        </div>
    </section>

    <style>
        /* Tailwind CSS handles almost everything,
                               but we ensure the pagination looks clean */
        .pagination svg {
            display: inline-block;
            width: 1.5rem;
        }
    </style>
