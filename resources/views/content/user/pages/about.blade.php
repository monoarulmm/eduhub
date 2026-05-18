@extends('layouts.main')

@section('title', 'About Us | IT Tech BD')

@section('content')

    {{-- ১. ফাংশনটি সবার আগে ডিফাইন করে নেওয়া যাতে নিচের কোডে এরর না দেয় --}}
    @php
        if (!function_exists('getYouTubeID')) {
            function getYouTubeID($url)
            {
                preg_match('/(?:youtu\.be\/|youtube\.com\/(?:embed\/|watch\?v=))([\w\-]+)/', $url, $matches);
                return $matches[1] ?? '';
            }
        }
        $videoId = getYouTubeID($page->video ?? '');
    @endphp

    <!-- ======================
        Cinematic Video Section (Tailwind Optimized)
    ====================== -->
    <section id="rs-video" class="relative w-full h-[450px] md:h-[650px] bg-black overflow-hidden group">

        <!-- Fallback Hero Image -->
        <div class="absolute inset-0 z-0 bg-cover bg-center transition-transform duration-1000 group-hover:scale-105"
            style="background-image: url('{{ asset('storage/' . ($page->hero_img ?? '')) }}');">
        </div>

        <!-- YouTube Video Layer -->
        @if ($videoId)
            <div class="absolute inset-0 z-10 w-full h-full pointer-events-none opacity-70">
                <iframe id="yt-player"
                    class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[177.77vh] h-[56.25vw] min-w-full min-h-full"
                    src="https://www.youtube.com/embed/{{ $videoId }}?autoplay=1&mute=1&controls=0&loop=1&playlist={{ $videoId }}&modestbranding=1&rel=0&enablejsapi=1"
                    frameborder="0" allow="autoplay; encrypted-media" allowfullscreen>
                </iframe>
            </div>
        @endif

        <!-- Gradient Overlays for smooth blending -->
        <div class="absolute inset-0 z-20 bg-gradient-to-t from-[#020617] via-transparent to-black/30"></div>
        <div class="absolute inset-0 z-20 bg-gradient-to-r from-[#020617]/50 to-transparent"></div>

        <!-- Interactive Play/Sound Button -->
        <div class="absolute inset-0 z-30 flex flex-col items-center justify-center">
            <button id="play-sound-btn"
                class="group relative flex items-center justify-center w-24 h-24 transition-all hover:scale-110 active:scale-95">
                <!-- Animated Ring -->
                <span class="absolute inset-0 rounded-full bg-orange-600/40 animate-ping"></span>
                <span
                    class="relative flex items-center justify-center w-full h-full rounded-full bg-orange-600 text-white shadow-2xl">
                    <svg class="w-10 h-10 fill-current" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z" />
                    </svg>
                </span>
                <span
                    class="absolute -bottom-12 left-1/2 -translate-x-1/2 whitespace-nowrap text-white font-black tracking-widest text-xs uppercase bg-black/60 backdrop-blur-md px-5 py-2 rounded-full border border-white/10">
                    Tap For Sound
                </span>
            </button>
        </div>

        <!-- Decorative Bottom Bar -->
        <div class="absolute bottom-12 left-12 z-30 hidden lg:flex items-center gap-5">
            <div class="h-[1px] w-20 bg-orange-500"></div>
            <p class="text-white/80 text-sm font-bold tracking-[0.3em] uppercase">About Our Vision</p>
        </div>
    </section>

    <!-- ======================
        About Detail Content Section
    ====================== -->
    <div class="bg-[#020617] relative z-40">
        @include('content.user.section.about')
    </div>

    <script>
        /**
         * ভিডিও আনমিউট এবং UI কন্ট্রোল করার স্ক্রিপ্ট
         */
        document.getElementById('play-sound-btn').addEventListener('click', function() {
            const iframe = document.getElementById('yt-player');
            const vId = '{{ $videoId }}';

            if (iframe && vId) {
                // ভিডিও আনমিউট করে পুনরায় লোড করা
                iframe.src =
                    `https://www.youtube.com/embed/${vId}?autoplay=1&mute=0&controls=1&loop=1&playlist=${vId}&modestbranding=1&rel=0`;

                // বাটন হাইড করার এনিমেশন
                this.parentElement.classList.add('opacity-0', 'pointer-events-none');
                setTimeout(() => {
                    this.parentElement.remove();
                }, 500);
            }
        });
    </script>

    <style>
        /* স্মুথ ট্রানজিশন এর জন্য অতিরিক্ত CSS */
        #play-sound-btn {
            transition: opacity 0.5s ease-in-out, transform 0.3s ease;
        }
    </style>

@endsection
