@foreach ($course_with_teachers as $course)
    @if ($course->teacher)
        <section class="py-16 md:py-24 bg-white dark:bg-dark-body">
            <div class="container mx-auto px-4 max-w-7xl">

                <!-- Section Header -->
                <div class="text-center mb-12">
                    <span
                        class="inline-block bg-primary-600/10 text-primary-600 text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest mb-4">
                        Expert Mentors
                    </span>
                    <h2 class="text-3xl md:text-4xl font-black text-slate-800 dark:text-white italic">
                        Teachers for: <span class="text-primary-600">{{ $course->name }}</span>
                    </h2>
                    <p class="text-slate-500 dark:text-slate-400 mt-2 font-medium">
                        Total Teachers: {{ $course->teacher ? 1 : 0 }}
                    </p>
                    <div class="mx-auto w-16 h-1 bg-primary-600 rounded-full mt-4 opacity-50"></div>
                </div>

                <!-- Carousel Wrapper -->
                <div class="relative">
                    <div class="rs-carousel owl-carousel" data-loop="true" data-items="3" data-margin="30"
                        data-autoplay="true" data-autoplay-timeout="4000" data-smart-speed="800" data-dots="true"
                        data-nav="false" data-mobile-device="1" data-ipad-device="2" data-md-device="3">

                        <div class="item py-4">
                            <div
                                class="group relative bg-white dark:bg-dark-card rounded-[2.5rem] p-8 border border-slate-100 dark:border-dark-border shadow-sm transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary-600/10 flex flex-col items-center">

                                <!-- Profile Image with Glow -->
                                <div class="relative mb-6">
                                    <div
                                        class="absolute inset-0 bg-primary-600 blur-2xl opacity-0 group-hover:opacity-20 transition-opacity duration-500 rounded-full">
                                    </div>
                                    <div class="relative p-1 border-2 border-dashed border-primary-600/30 rounded-full">
                                        <img src="{{ asset('storage/' . $course->teacher->image) }}"
                                            alt="{{ $course->teacher->name }}"
                                            class="w-32 h-32 md:w-40 md:h-40 rounded-full object-cover shadow-inner grayscale group-hover:grayscale-0 transition-all duration-500">
                                    </div>

                                    <!-- Floating Icon -->
                                    <div
                                        class="absolute bottom-2 right-2 bg-primary-600 text-white w-8 h-8 rounded-xl flex items-center justify-center shadow-lg transform rotate-12 group-hover:rotate-0 transition-transform">
                                        <i class="fas fa-graduation-cap text-xs"></i>
                                    </div>
                                </div>

                                <!-- Teacher Info -->
                                <div class="text-center">
                                    <h4
                                        class="text-xl font-black text-slate-800 dark:text-slate-100 italic group-hover:text-primary-600 transition-colors">
                                        <a href="{{ $course->teacher->profile_link ?? '#' }}">
                                            {{ $course->teacher->name }}
                                        </a>
                                    </h4>
                                    <p
                                        class="text-slate-500 dark:text-slate-400 text-sm font-bold mt-1 uppercase tracking-tighter">
                                        {{ $course->teacher->title }}
                                    </p>

                                    <!-- Social Link -->
                                    @if ($course->teacher->facebook)
                                        <div class="mt-6">
                                            <a href="{{ $course->teacher->facebook }}" target="_blank"
                                                class="inline-flex items-center gap-2 bg-slate-50 dark:bg-slate-800 text-primary-600 px-5 py-2 rounded-full text-xs font-black uppercase tracking-widest hover:bg-primary-600 hover:text-white transition-all duration-300 shadow-sm">
                                                <i class="fab fa-facebook-f"></i>
                                                Facebook Profile
                                            </a>
                                        </div>
                                    @endif
                                </div>

                                <!-- Background Decorative Element -->
                                <div
                                    class="absolute top-0 right-0 p-6 opacity-[0.03] dark:opacity-[0.05] group-hover:opacity-10 transition-opacity">
                                    <i class="fas fa-quote-right text-6xl text-primary-600"></i>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    @endif
@endforeach

<style>
    /* Owl Carousel Dots Customization */
    .rs-carousel .owl-dots {
        margin-top: 40px !important;
        text-align: center;
    }

    .rs-carousel .owl-dot span {
        width: 10px !important;
        height: 10px !important;
        background: #cbd5e1 !important;
        margin: 0 5px !important;
        border-radius: 50% !important;
        transition: all 0.3s ease;
    }

    .rs-carousel .owl-dot.active span {
        background: #ea580c !important;
        /* Your Primary Color */
        width: 30px !important;
        border-radius: 10px !important;
    }
</style>
