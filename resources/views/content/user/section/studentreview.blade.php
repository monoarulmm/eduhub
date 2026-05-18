@foreach ($course_with_reviews as $course)
    @if ($course->studentreviews && $course->studentreviews->count() > 0)
        <section id="rs-testimonial-{{ $course->id }}" class="py-16 md:py-24 bg-white dark:bg-dark-body">
            <div class="container mx-auto px-4 max-w-7xl">

                <!-- Section Header -->
                <div class="text-center mb-12 md:mb-16">
                    <span class="text-primary-600 font-black tracking-widest uppercase text-xs">Success Stories</span>
                    <h2 class="text-3xl md:text-4xl font-black text-slate-800 dark:text-white mt-2 mb-4 italic">
                        {{ $course->name }} - Student Reviews
                    </h2>
                    <p class="text-slate-500 dark:text-slate-400 font-medium">Hear what students say about their learning
                        experience.</p>
                    <div class="mx-auto w-20 h-1 bg-primary-600 rounded-full mt-4"></div>
                </div>

                <!-- Carousel Row -->
                <div class="relative">
                    <div class="rs-carousel owl-carousel" data-loop="true" data-items="2" data-margin="30"
                        data-autoplay="true" data-autoplay-timeout="5000" data-smart-speed="1200" data-dots="true"
                        data-nav="true" data-mobile-device="1" data-ipad-device="2" data-md-device="2">

                        @foreach ($course->studentreviews as $review)
                            <div
                                class="testimonial-item p-8 md:p-10 bg-slate-50 dark:bg-dark-card rounded-[2.5rem] border border-slate-100 dark:border-dark-border transition-all duration-300 hover:shadow-xl hover:shadow-primary-600/5 group relative mt-10 mb-10">

                                <!-- Quote Icon -->
                                <div
                                    class="absolute -top-6 left-10 w-12 h-12 bg-primary-600 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-primary-600/30 group-hover:-translate-y-1 transition-transform">
                                    <i class="fa fa-quote-left text-xl"></i>
                                </div>

                                <!-- Review Content -->
                                <div class="relative z-10">
                                    <p
                                        class="text-slate-600 dark:text-slate-400 leading-relaxed italic mb-8 font-['Hind_Siliguri'] text-lg">
                                        "{{ $review->title }}"
                                    </p>

                                    <!-- User Info -->
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="w-16 h-16 rounded-2xl overflow-hidden border-2 border-white dark:border-slate-800 shadow-md">
                                            @if ($review->image)
                                                <img src="{{ asset('storage/' . $review->image) }}"
                                                    alt="{{ $review->name }}" class="w-full h-full object-cover">
                                            @else
                                                <img src="{{ asset('images/profile.jpg') }}" alt="Default User"
                                                    class="w-full h-full object-cover">
                                            @endif
                                        </div>
                                        <div>
                                            <h4 class="text-slate-800 dark:text-white font-black text-lg">
                                                {{ $review->name }}</h4>
                                            <div class="flex text-primary-500 text-xs mt-1 gap-1">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </section>
    @endif
@endforeach

<style>
    /* Owl Carousel Dots Customization */
    .owl-theme .owl-dots .owl-dot span {
        width: 10px;
        height: 10px;
        background: #cbd5e1 !important;
        /* Slate 300 */
        transition: all 0.3s ease;
        border-radius: 50%;
    }

    .owl-theme .owl-dots .owl-dot.active span {
        width: 30px;
        background: #ea580c !important;
        /* Primary 600 - Orange */
        border-radius: 20px;
    }

    /* Navigation Arrows */
    .owl-nav button {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: white !important;
        color: #ea580c !important;
        width: 45px;
        height: 45px;
        border-radius: 15px !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
        font-size: 20px !important;
        transition: all 0.3s ease !important;
    }

    .dark .owl-nav button {
        background: #1e293b !important;
        /* dark-card */
        border: 1px solid #334155 !important;
    }

    .owl-nav button:hover {
        background: #ea580c !important;
        color: white !important;
    }

    .owl-nav .owl-prev {
        left: -20px;
    }

    .owl-nav .owl-next {
        right: -20px;
    }

    @media (max-width: 768px) {
        .owl-nav {
            display: none;
        }
    }
</style>
