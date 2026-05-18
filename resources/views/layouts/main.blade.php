<!DOCTYPE html>
<html lang="bn" class="scroll-smooth" x-data="{ darkMode: localStorage.getItem('dark') === 'true' }" x-init="$watch('darkMode', val => localStorage.setItem('dark', val))" :class="{ 'dark': darkMode }">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EduPlatform | IT Tech BD')</title>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind Config -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            500: '#ea580c',
                            600: '#ea580c',
                            700: '#c2410c',
                        },
                        dark: {
                            body: '#020617',
                            card: '#0f172a',
                            border: '#1e293b'
                        }
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Inter', 'Hind Siliguri', sans-serif;
            transition: background-color 0.3s ease;
        }

        /* স্ক্রলবার স্টাইল */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 20px;
        }

        .dark ::-webkit-scrollbar-thumb {
            background: #334155;
        }
    </style>

    @yield('styles')
</head>

<body class="bg-[#f8fafc] dark:bg-dark-body text-slate-900 dark:text-slate-200 antialiased selection:bg-primary-500/30">

    <!-- Header Include -->
    @if (View::exists('layouts.partials.header'))
        @include('layouts.partials.header')
    @else
        <!-- Fallback Navbar if partial is missing -->
        <nav
            class="sticky top-0 z-[100] bg-white/80 dark:bg-dark-body/80 backdrop-blur-md border-b dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
                <a href="/" class="text-2xl font-black text-primary-600">IT TECH BD</a>
                <button @click="darkMode = !darkMode" class="p-2 rounded-xl bg-slate-100 dark:bg-slate-800">
                    <i x-show="!darkMode" class="fas fa-moon text-slate-600"></i>
                    <i x-show="darkMode" class="fas fa-sun text-amber-400"></i>
                </button>
            </div>
        </nav>
    @endif

    <main class="min-h-screen relative overflow-hidden">
        <!-- ব্যাকগ্রাউন্ড গ্লো ইফেক্ট -->
        <div
            class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-[600px] 
                    bg-[radial-gradient(circle_at_top,_var(--tw-gradient-stops))] 
                    from-primary-500/10 via-transparent to-transparent -z-10 pointer-events-none">
        </div>

        <!-- Content Area -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
            @yield('content')
        </div>

        <div class="h-24 md:hidden"></div>
    </main>

    <!-- Footer Include -->
    @include('layouts.partials.footer')

    @if (View::exists('layouts.partials.mobile_nav'))
        @include('layouts.partials.mobile_nav')
    @endif

    <!-- Scroll to Top Button -->
    <div x-data="{ showScroll: false }" @scroll.window="showScroll = (window.pageYOffset > 400)"
        class="fixed bottom-8 right-8 z-[100]">
        <button type="button" x-show="showScroll" x-cloak x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-10 scale-50"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            @click="window.scrollTo({top: 0, behavior: 'smooth'})"
            class="flex items-center justify-center w-14 h-14 rounded-2xl bg-primary-600 text-white shadow-2xl hover:bg-primary-700 hover:-translate-y-1 active:scale-95 transition-all group">
            <svg class="w-6 h-6 group-hover:-translate-y-1 transition-transform" fill="none" stroke="currentColor"
                viewBox="0 0 24 24" stroke-width="3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
            </svg>
        </button>
    </div>

    <!-- Promotional Banner -->
    <div x-data="{ showBanner: false }" x-init="setTimeout(() => { if (!localStorage.getItem('banner_closed')) showBanner = true }, 2000)" x-cloak>
        <div x-show="showBanner" x-transition.opacity class="fixed inset-0 z-[200] bg-slate-900/60 backdrop-blur-sm">
        </div>

        <div x-show="showBanner" x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
            class="fixed inset-0 z-[210] flex items-center justify-center p-4">

            <div
                class="relative w-full max-w-md bg-white dark:bg-dark-card rounded-[2.5rem] overflow-hidden shadow-2xl border-4 border-white dark:border-dark-border">
                <button @click="showBanner = false; localStorage.setItem('banner_closed', 'true')"
                    class="absolute top-4 right-4 z-20 p-2 bg-black/20 hover:bg-red-500 text-white rounded-full transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="relative">
                    <div class="aspect-[4/5]">
                        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=600&q=80"
                            alt="Offer" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>
                    </div>

                    <div class="absolute bottom-0 left-0 right-0 p-8 text-center">
                        <h3 class="text-3xl font-black text-white mb-2 italic">বৈশাখী অফার! 🎁</h3>
                        <p class="text-slate-200 text-sm mb-6">প্রোমোকোড <span
                                class="bg-amber-400 text-slate-900 px-2 py-0.5 rounded font-bold">BOISHAKH40</span>
                            ব্যবহার করে পান ৪০% ছাড়!</p>
                        <a href="#" @click="showBanner = false"
                            class="block w-full py-4 bg-primary-600 text-white rounded-2xl font-bold shadow-lg hover:bg-primary-700 transition-all text-center">
                            অফারটি লুফে নিন
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts Section -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @yield('scripts')
</body>

</html>
