@extends('layouts.main')

@section('content')
    <!-- প্রয়োজনীয় CSS (CDN) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    <div class="min-h-screen bg-[#020617] text-slate-200 selection:bg-orange-500/30">

        <!-- Hero/Header Section -->
        <div class="py-16 border-b border-slate-800/50 bg-gradient-to-b from-slate-900/50 to-transparent">
            <div class="container mx-auto px-4 text-center">
                <h1 class="text-4xl md:text-6xl font-black text-white mb-4 tracking-tight">
                    আমাদের <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-orange-500 to-amber-400">গ্যালারি</span>
                </h1>
                <p class="text-slate-400 max-w-2xl mx-auto text-lg italic">
                    "Explore the moments of excellence at IT Tech BD"
                </p>
            </div>
        </div>

        <!-- COURSE-WISE GALLERY SECTION -->
        <div id="rs-course-gallery" class="py-12">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">

                @foreach ($courses as $course)
                    @if ($course->galleries->count() > 0)
                        <section class="mb-20 last:mb-0">
                            <!-- Course Title Section -->
                            <div
                                class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4 border-l-4 border-orange-600 pl-6">
                                <div>
                                    <h2 class="text-2xl md:text-4xl font-bold text-white uppercase tracking-wider">
                                        {{ $course->name }}
                                    </h2>
                                    <p class="text-orange-500/80 font-medium mt-1">
                                        Total {{ $course->galleries->count() }} Moments Captured
                                    </p>
                                </div>
                            </div>

                            <!-- Image Carousel -->
                            <div class="owl-carousel owl-theme gallery-carousel !overflow-visible">
                                @foreach ($course->galleries as $gallery)
                                    <div
                                        class="group relative aspect-[4/5] overflow-hidden rounded-3xl bg-slate-900 border border-slate-800 transition-all duration-500 hover:border-orange-500/50 hover:shadow-[0_20px_50px_rgba(234,88,12,0.15)]">

                                        <!-- Image (Path Check Added) -->
                                        <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $course->name }}"
                                            loading="lazy"
                                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">

                                        <!-- Gradient Overlay -->
                                        <div
                                            class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent opacity-60 group-hover:opacity-90 transition-opacity">
                                        </div>

                                        <!-- Click Action Button -->
                                        <button onclick="openImagePopup('{{ asset('storage/' . $gallery->image) }}')"
                                            class="absolute inset-0 z-10 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300">
                                            <div
                                                class="bg-white/10 backdrop-blur-md p-4 rounded-full border border-white/20 text-white shadow-2xl transform scale-50 group-hover:scale-100 transition-transform">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                                </svg>
                                            </div>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    <!-- Modern Popup Modal -->
    <div id="imagePopup"
        class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-slate-950/95 backdrop-blur-xl transition-all duration-300"
        onclick="closeImagePopup()">

        <div class="relative max-w-5xl w-full flex flex-col items-center" onclick="event.stopPropagation()">
            <!-- Close Button -->
            <button onclick="closeImagePopup()"
                class="absolute -top-12 right-0 text-white hover:text-orange-500 transition-colors">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <img id="popupImg" src="" alt="Popup Image"
                class="w-full max-h-[80vh] object-contain rounded-2xl shadow-2xl border border-white/10">

            <button onclick="closeImagePopup()"
                class="mt-6 px-10 py-3 bg-orange-600 text-white font-black rounded-xl hover:bg-orange-700 transition-all">
                ফিরে যান
            </button>
        </div>
    </div>

    <style>
        /* Owl Dots Customization */
        .owl-theme .owl-dots .owl-dot span {
            background: #1e293b !important;
            width: 10px;
            height: 10px;
            transition: all 0.3s ease;
        }

        .owl-theme .owl-dots .owl-dot.active span {
            background: #ea580c !important;
            width: 30px;
        }

        #imagePopup.active {
            display: flex !important;
        }
    </style>

    <!-- জাভাস্ক্রিপ্ট (CDN) - jQuery এবং Owl Carousel -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <script>
        $(document).ready(function() {
            $(".gallery-carousel").owlCarousel({
                loop: true,
                margin: 24,
                autoplay: true,
                autoplayTimeout: 4000,
                smartSpeed: 1000,
                dots: true,
                nav: false,
                responsive: {
                    0: {
                        items: 1
                    },
                    640: {
                        items: 2
                    },
                    1024: {
                        items: 4
                    }
                }
            });
        });

        function openImagePopup(src) {
            const popup = document.getElementById('imagePopup');
            const img = document.getElementById('popupImg');
            img.src = src;
            popup.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeImagePopup() {
            const popup = document.getElementById('imagePopup');
            popup.classList.remove('active');
            document.body.style.overflow = 'auto';
            setTimeout(() => {
                document.getElementById('popupImg').src = '';
            }, 300);
        }
    </script>
@endsection
