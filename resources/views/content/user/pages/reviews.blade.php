@extends('layouts.main')

@section('title', 'Student Reviews | IT Tech BD')

@section('content')
    {{-- CSS Assets --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    {{-- Main Container: bg-slate-50 (Light) | dark:bg-[#020617] (Dark) --}}
    <div
        class="min-h-screen bg-slate-50 dark:bg-[#020617] py-16 md:py-24 transition-colors duration-500 selection:bg-orange-500/30 overflow-x-hidden">
        <div class="container mx-auto px-4">

            <!-- Page Header -->
            <div class="text-center mb-20 relative">
                {{-- Decorative Glow --}}
                <div
                    class="absolute top-0 left-1/2 -translate-x-1/2 w-64 h-64 bg-orange-600/10 dark:bg-orange-600/20 blur-[100px] -z-10">
                </div>

                <h1
                    class="text-4xl md:text-6xl font-black text-slate-900 dark:text-white mb-6 tracking-tight leading-tight transition-colors">
                    শিক্ষার্থীদের <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-orange-500 to-amber-400">মতামত</span>
                </h1>
                <p
                    class="text-slate-600 dark:text-slate-400 max-w-2xl mx-auto text-lg font-medium leading-relaxed transition-colors">
                    আমাদের বিভিন্ন কোর্সের শিক্ষার্থীদের বাস্তব অভিজ্ঞতা এবং সাফল্যের গল্প শুনুন। তাদের অনুপ্রেরণা হতে পারে
                    আপনার আগামীর পথচলা।
                </p>
            </div>

            @foreach ($course_with_reviews as $course)
                @if ($course->studentreviews && $course->studentreviews->count() > 0)
                    <section class="mb-32 last:mb-0">
                        <!-- Course Title Banner -->
                        <div
                            class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 pb-6 border-b border-slate-200 dark:border-slate-800 transition-colors">
                            <div class="flex items-center gap-5">
                                <div class="w-2 h-12 bg-gradient-to-b from-orange-600 to-orange-400 rounded-full"></div>
                                <div>
                                    <h2
                                        class="text-2xl md:text-4xl font-black text-slate-800 dark:text-white uppercase tracking-tight transition-colors">
                                        {{ $course->name }}
                                    </h2>
                                    <p
                                        class="text-orange-600 dark:text-orange-500 font-bold text-sm mt-1 uppercase tracking-widest">
                                        Total Reviews: {{ $course->studentreviews->count() }}
                                    </p>
                                </div>
                            </div>

                            {{-- Custom Navigation Buttons --}}
                            <div class="hidden md:flex gap-3">
                                <button
                                    class="prev-btn-{{ $course->id }} w-10 h-10 rounded-full border border-slate-300 dark:border-slate-700 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:bg-orange-600 hover:text-white dark:hover:text-white transition-all">
                                    <i class="fas fa-chevron-left text-sm"></i>
                                </button>
                                <button
                                    class="next-btn-{{ $course->id }} w-10 h-10 rounded-full border border-slate-300 dark:border-slate-700 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:bg-orange-600 hover:text-white dark:hover:text-white transition-all">
                                    <i class="fas fa-chevron-right text-sm"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Carousel -->
                        <div class="owl-carousel owl-theme review-carousel !overflow-visible"
                            id="carousel-{{ $course->id }}">
                            @foreach ($course->studentreviews as $review)
                                <div class="h-full py-4 px-2">
                                    {{-- Review Card --}}
                                    <div
                                        class="bg-white dark:bg-slate-900/40 border border-slate-200 dark:border-slate-800/60 p-8 rounded-[2rem] relative h-full flex flex-col hover:border-orange-500/40 transition-all duration-500 shadow-xl shadow-slate-200/50 dark:shadow-none group">

                                        <!-- Quote Icon -->
                                        <div class="mb-6">
                                            <svg class="w-10 h-10 text-orange-600/20 group-hover:text-orange-600/40 transition-colors"
                                                fill="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H15.017C14.4647 8 14.017 8.44772 14.017 9V11C14.017 11.5523 13.5693 12 13.017 12H12.017V5H22.017V15C22.017 18.3137 19.3307 21 16.017 21H14.017ZM2.017 21L2.017 18C2.017 16.8954 2.91243 16 4.017 16H7.017C7.56928 16 8.017 15.5523 8.017 15V9C8.017 8.44772 7.56928 8 7.017 8H3.017C2.46472 8 2.017 8.44772 2.017 9V11C2.017 11.5523 1.56928 12 1.017 12H0.017V5H10.017V15C10.017 18.3137 7.33072 21 4.017 21H2.017Z" />
                                            </svg>
                                        </div>

                                        <!-- Review Text -->
                                        <div class="flex-grow">
                                            <p
                                                class="text-slate-700 dark:text-slate-300 font-medium leading-relaxed text-lg mb-8 line-clamp-4 group-hover:line-clamp-none transition-all duration-500">
                                                "{{ $review->title }}"
                                            </p>
                                        </div>

                                        <!-- Student Profile -->
                                        <div
                                            class="flex items-center gap-4 border-t border-slate-100 dark:border-slate-800/50 pt-6 transition-colors">
                                            <div class="relative">
                                                <div
                                                    class="w-14 h-14 rounded-2xl overflow-hidden border-2 border-slate-100 dark:border-slate-800 group-hover:border-orange-600/50 transition-all shadow-sm">
                                                    @if ($review->image)
                                                        <img src="{{ asset('storage/' . $review->image) }}"
                                                            class="w-full h-full object-cover" alt="{{ $review->name }}">
                                                    @else
                                                        <img src="{{ asset('images/profile.jpg') }}"
                                                            class="w-full h-full object-cover" alt="Default User">
                                                    @endif
                                                </div>
                                                <div
                                                    class="absolute -bottom-1 -right-1 w-5 h-5 bg-orange-600 rounded-full flex items-center justify-center border-2 border-white dark:border-[#020617]">
                                                    <i class="fas fa-check text-[8px] text-white"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <h4
                                                    class="text-slate-900 dark:text-white font-bold text-lg leading-none transition-colors">
                                                    {{ $review->name }}</h4>
                                                <span
                                                    class="text-slate-500 dark:text-slate-500 text-xs mt-2 block font-bold uppercase tracking-wider">Verified
                                                    Graduate</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endforeach
        </div>
    </div>

    <style>
        /* Modern Dots Styling */
        .review-carousel .owl-dots {
            margin-top: 50px !important;
            display: flex;
            justify-content: center;
            gap: 8px;
        }

        .review-carousel .owl-dot span {
            background: #cbd5e1 !important;
            /* Light mode dots */
            width: 8px !important;
            height: 8px !important;
            margin: 0 !important;
            border-radius: 20px !important;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }

        .dark .review-carousel .owl-dot span {
            background: #1e293b !important;
            /* Dark mode dots */
        }

        .review-carousel .owl-dot.active span {
            background: linear-gradient(to right, #ea580c, #fbbf24) !important;
            width: 32px !important;
        }

        /* Prevent Layout Shift */
        .owl-carousel {
            display: block !important;
        }

        .owl-stage {
            display: flex !important;
        }
    </style>

    {{-- Scripts --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.review-carousel').each(function() {
                var owl = $(this);
                owl.owlCarousel({
                    loop: true,
                    margin: 20,
                    autoplay: true,
                    autoplayTimeout: 4000,
                    autoplayHoverPause: true,
                    smartSpeed: 800,
                    dots: true,
                    nav: false,
                    responsive: {
                        0: {
                            items: 1,
                            margin: 10
                        },
                        768: {
                            items: 2
                        },
                        1280: {
                            items: 3
                        }
                    }
                });

                var courseId = owl.attr('id').split('-')[1];
                $(`.next-btn-${courseId}`).click(function() {
                    owl.trigger('next.owl.carousel');
                });
                $(`.prev-btn-${courseId}`).click(function() {
                    owl.trigger('prev.owl.carousel');
                });
            });
        });
    </script>
@endsection
