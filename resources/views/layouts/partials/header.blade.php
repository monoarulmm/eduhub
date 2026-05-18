{{-- <header x-data="{ profileOpen: false, mobileSearch: false, userMenu: false, notificationsOpen: false }"
    class="sticky top-0 z-40 w-full backdrop-blur-md bg-white/90 dark:bg-slate-900/90 border-b border-slate-200 dark:border-slate-800 transition-all duration-300">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 md:h-20 gap-4">

            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="/" class="text-2xl font-extrabold tracking-tight flex items-center gap-1.5 group">
                    <span
                        class="bg-primary-600 text-white px-2 py-0.5 rounded-lg group-hover:rotate-6 transition-transform">IT</span>
                    <span class="text-slate-800 dark:text-white">Tech</span>
                </a>
            </div>

            <!-- Desktop Search -->
            <div class="hidden lg:flex flex-1 max-w-md mx-4">
                <div class="relative w-full group">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-slate-400 group-focus-within:text-primary-500 transition-colors"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text"
                        class="block w-full pl-10 pr-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 sm:text-sm transition-all"
                        placeholder="কোর্স সার্চ করুন...">
                </div>
            </div>

            <!-- Navigation & Actions -->
            <nav class="hidden md:flex items-center space-x-6 xl:space-x-8">
                <a href="/"
                    class="text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-primary-600 dark:hover:text-primary-400 transition">কোর্সসমূহ</a>
                <a href="bootcamp"
                    class="text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-primary-600 dark:hover:text-primary-400 transition">বুটক্যাম্প</a>

                <button @click="darkMode = !darkMode"
                    class="flex flex-col items-center justify-center flex-1 text-slate-400 dark:text-slate-500">
                    <div class="relative w-6 h-6">
                        <svg x-show="!darkMode" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                        <svg x-show="darkMode" x-cloak class="w-6 h-6 text-yellow-400" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path
                                d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" />
                        </svg>
                    </div>
                    <span class="text-[10px] font-black mt-1 uppercase">মোড</span>
                </button>
                <!-- Notification Dropdown (টগলারের পরিবর্তে যুক্ত করা হয়েছে) -->
                <div class="relative">
                    <button @click="notificationsOpen = !notificationsOpen" @click.away="notificationsOpen = false"
                        class="p-2 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-500 transition-all relative">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <!-- Badge -->
                        <span class="absolute top-2 right-2 flex h-2.5 w-2.5">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary-400 opacity-75"></span>
                            <span
                                class="relative inline-flex rounded-full h-2.5 w-2.5 bg-primary-500 border-2 border-white dark:border-slate-900"></span>
                        </span>
                    </button>

                    <!-- Dropdown Content -->
                    <div x-show="notificationsOpen" x-cloak x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        class="absolute right-0 mt-3 w-80 bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                        <div
                            class="p-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 flex justify-between items-center">
                            <h3 class="font-bold text-sm text-slate-800 dark:text-slate-100">নোটিশবোর্ড</h3>
                            <span
                                class="text-[10px] bg-primary-500/10 text-primary-600 px-2 py-0.5 rounded-full font-bold uppercase">নতুন
                                ২ টি</span>
                        </div>
                        <div class="max-h-[300px] overflow-y-auto">
                            <!-- Notice Item 1 -->
                            <a href="#"
                                class="block p-4 hover:bg-slate-50 dark:hover:bg-slate-700/50 border-b border-slate-100 dark:border-slate-700 transition">
                                <p class="text-sm text-slate-700 dark:text-slate-300 font-medium">আপনার কোর্সে নতুন
                                    মডিউল যুক্ত করা হয়েছে।</p>
                                <span class="text-[10px] text-slate-500 mt-1 block">৫ মিনিট আগে</span>
                            </a>
                            <!-- Notice Item 2 -->
                            <a href="#"
                                class="block p-4 hover:bg-slate-50 dark:hover:bg-slate-700/50 border-b border-slate-100 dark:border-slate-700 transition">
                                <p class="text-sm text-slate-700 dark:text-slate-300 font-medium">আগামীকাল রাত ৯টায় লাইভ
                                    সেশন শুরু হবে।</p>
                                <span class="text-[10px] text-slate-500 mt-1 block">২ ঘণ্টা আগে</span>
                            </a>
                        </div>
                        <a href="#"
                            class="block py-3 text-center text-xs font-bold text-primary-600 dark:text-primary-500 bg-slate-50 dark:bg-slate-900/50 hover:underline">সকল
                            নোটিশ দেখুন</a>
                    </div>
                </div>

                <div class="h-5 w-px bg-slate-200 dark:bg-slate-700"></div>

                @auth
                    <div class="relative">
                        <button @click="profileOpen = !profileOpen" @click.away="profileOpen = false"
                            class="flex items-center gap-3 focus:outline-none">
                            <div
                                class="w-10 h-10 rounded-full border-2 border-primary-500/20 p-0.5 hover:border-primary-500 transition">
                                <img class="w-full h-full rounded-full object-cover"
                                    src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=2563eb&color=fff">
                            </div>
                        </button>
                        <div x-show="profileOpen" x-cloak x-transition
                            class="absolute right-0 mt-3 w-56 bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 py-2">
                            <a href="/dashboard"
                                class="flex items-center gap-3 px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition">ড্যাশবোর্ড</a>
                            <form method="POST" action="/logout">@csrf
                                <button
                                    class="w-full flex items-center gap-3 px-4 py-3 text-sm text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 transition">লগআউট</button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="flex items-center gap-4">
                        <a href="/login"
                            class="text-sm font-bold text-slate-700 dark:text-slate-300 hover:text-primary-600 transition">লগইন</a>
                        <a href="/register"
                            class="bg-primary-600 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-primary-500/25 active:scale-95 transition">জয়েন
                            করুন</a>
                    </div>
                @endauth
            </nav>

            <!-- Mobile Buttons -->
            <div class="flex items-center space-x-2 md:hidden">
                <button @click="mobileSearch = !mobileSearch"
                    class="p-2 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>

                @auth
                    <button @click="userMenu = !userMenu"
                        class="w-9 h-9 rounded-full border-2 border-primary-500/20 p-0.5">
                        <img class="w-full h-full rounded-full object-cover"
                            src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=2563eb&color=fff">
                    </button>
                @else
                    <a href="/login" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm font-bold">লগইন</a>
                @endauth
            </div>
        </div>

        <!-- Mobile Search Bar -->
        <div x-show="mobileSearch" x-cloak x-transition class="md:hidden pb-4">
            <div class="relative">
                <input type="text" autofocus
                    class="w-full pl-10 pr-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white text-sm"
                    placeholder="সার্চ করুন...">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center"><svg class="h-4 w-4 text-slate-400"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg></div>
            </div>
        </div>

        <!-- Mobile User Menu -->
        <div x-show="userMenu" x-cloak x-transition
            class="md:hidden absolute right-4 mt-2 w-48 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-200 dark:border-slate-700 py-2">
            <a href="/dashboard" class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300">ড্যাশবোর্ড</a>
            <form method="POST" action="/logout">@csrf
                <button class="w-full text-left px-4 py-2 text-sm text-red-500">লগআউট</button>
            </form>
        </div>
    </div>
</header> --}}
<!-- ========================= HEADER START ========================= -->
<!-- ========================= HEADER START ========================= -->
<header x-data="{
    profileOpen: false,
    sidebarOpen: false,
    notificationsOpen: false,
    searchOpen: false,
    darkMode: localStorage.getItem('theme') === 'dark'
}" x-init="$watch('darkMode', val => {
    localStorage.setItem('theme', val ? 'dark' : 'light');
    if (val) document.documentElement.classList.add('dark');
    else document.documentElement.classList.remove('dark');
})" :class="{ 'dark': darkMode }"
    class="sticky top-0 z-40 w-full backdrop-blur-md bg-white/90 dark:bg-slate-900/90 border-b border-slate-200 dark:border-slate-800 transition-all duration-300">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 md:h-20 gap-4">

            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="/" class="text-2xl font-extrabold tracking-tight flex items-center gap-1.5 group">
                    <img src="{{ asset('storage/' . $page->logo) }}" alt="logo"
                        class="w-9 h-9 md:w-10 md:h-10 group-hover:rotate-6 transition-transform">
                    <span class="text-slate-800 dark:text-white hidden sm:block">HEA</span>
                </a>
            </div>

            <!-- Cart Icon -->
            <div class="relative">
                <a href="{{ url('cart') }}"
                    class="p-2 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-500 hover:text-primary-600 transition block relative">
                    <i class="fa fa-shopping-cart text-lg"></i>

                    <!-- Cart Count Badge -->
                    @php
                        // সেশন থেকে কার্ট আইটেমের সংখ্যা বের করা (আপনার লজিক অনুযায়ী পরিবর্তন হতে পারে)
                        $cartCount = count(session('cart', []));
                    @endphp

                    <span id="cart-count-badge"
                        class="{{ $cartCount > 0 ? '' : 'hidden' }} absolute -top-1 -right-1 flex h-5 w-5 items-center justify-center rounded-full bg-primary-600 text-[10px] font-bold text-white border-2 border-white dark:border-slate-900">
                        {{ $cartCount }}
                    </span>
                </a>
            </div>

            <!-- Desktop Search Bar -->
            <div class="hidden lg:flex flex-1 max-w-md mx-4 relative">
                <div class="relative w-full group">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-slate-400 group-focus-within:text-primary-500 transition-colors"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text"
                        class="liveSearchInput block w-full pl-10 pr-3 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 sm:text-sm transition-all"
                        placeholder="সার্চ করুন...">
                </div>
                <div
                    class="searchResults absolute top-full left-0 w-full bg-white dark:bg-slate-800 mt-2 rounded-xl shadow-2xl border border-slate-200 dark:border-slate-700 max-h-96 overflow-y-auto hidden z-50">
                </div>
            </div>

            <!-- Navigation Actions -->
            <div class="flex items-center gap-2 md:gap-4">

                <!-- Desktop Nav Links -->
                <nav class="hidden md:flex items-center space-x-6 mr-2">
                    <a href="/"
                        class="text-sm font-bold text-slate-600 dark:text-slate-300 hover:text-primary-600 transition">Home</a>
                    <div class="relative group">
                        <button
                            class="flex items-center gap-1 text-sm font-bold text-slate-600 dark:text-slate-300 group-hover:text-primary-600">
                            Result <i class="fa fa-chevron-down text-[10px]"></i>
                        </button>
                        <div
                            class="absolute top-full left-0 mt-2 w-48 bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all py-2">
                            <a href="{{ url('result-search') }}"
                                class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-medium">Offline
                                Result</a>
                            <a href="{{ url('exam/result/search') }}"
                                class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-medium">Online
                                Result</a>
                        </div>
                    </div>
                    <div class="relative group">
                        <button
                            class="flex items-center gap-1 text-sm font-bold text-slate-600 dark:text-slate-300 group-hover:text-primary-600">
                            Exam <i class="fa fa-chevron-down text-[10px]"></i>
                        </button>
                        <div
                            class="absolute top-full left-0 mt-2 w-48 bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all py-2">
                            <a href="{{ url('guest/exams') }}"
                                class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-medium">
                                Offline Exam All</a>
                            <a href="{{ url('exam/attempt/search') }}"
                                class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-medium">Offline
                                Online Exam All</a>
                            <a href="{{ url('admit/search') }}"
                                class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-medium">Online
                                Admit Search</a>
                        </div>
                    </div>

                </nav>

                <button @click="darkMode = !darkMode"
                    class="flex flex-col items-center justify-center flex-1 text-slate-400 dark:text-slate-500">
                    <div class="relative w-6 h-6">
                        <svg x-show="!darkMode" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                        <svg x-show="darkMode" x-cloak class="w-6 h-6 text-yellow-400" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path
                                d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" />
                        </svg>
                    </div>
                    <span class="text-[10px] font-black mt-1 uppercase">মোড</span>
                </button>


                <!-- Notifications -->
                <div class="relative">
                    <button @click="notificationsOpen = !notificationsOpen; profileOpen = false"
                        class="p-2 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-500 relative transition">
                        <i class="fa fa-bell text-lg"></i>
                        <span class="absolute top-1.5 right-1.5 flex h-2.5 w-2.5">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-500"></span>
                        </span>
                    </button>
                    <!-- Notification Dropdown -->
                    <div x-show="notificationsOpen" @click.away="notificationsOpen = false" x-cloak x-transition
                        class="absolute right-0 mt-3 w-64 md:w-72 bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border dark:border-slate-700 overflow-hidden">
                        <div
                            class="p-4 bg-slate-50 dark:bg-slate-900/50 font-bold text-sm dark:text-white border-b dark:border-slate-700">
                            নোটিশবোর্ড</div>
                        <div class="max-h-60 overflow-y-auto p-4 text-center text-slate-500 text-xs italic">নতুন কোন
                            নোটিশ নেই</div>
                        <a href="{{ route('user.notices') }}"
                            class="block p-3 text-center text-xs text-primary-600 font-bold border-t dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700">সকল
                            নোটিশ দেখুন</a>
                    </div>
                </div>

                <!-- Theme Toggle -->
                <button @click="darkMode = !darkMode"
                    class="p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition">
                    <i x-show="!darkMode" class="fa fa-moon-o text-lg"></i>
                    <i x-show="darkMode" class="fa fa-sun-o text-lg text-yellow-400" x-cloak></i>
                </button>

                <!-- Profile Section -->
                @auth
                    <div class="relative ml-1">
                        <button @click="profileOpen = !profileOpen; notificationsOpen = false"
                            class="flex items-center focus:outline-none">
                            <img class="w-8 h-8 md:w-9 md:h-9 rounded-full border-2 border-primary-500 shadow-sm"
                                src="{{ asset('images/avatar.jpg') }}">
                        </button>
                        <!-- Profile Dropdown (Mobile & Desktop) -->
                        <div x-show="profileOpen" @click.away="profileOpen = false" x-cloak x-transition
                            class="absolute right-0 mt-3 w-48 md:w-56 bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border dark:border-slate-700 py-2">
                            <div class="px-4 py-2 border-b dark:border-slate-700 mb-1">
                                <p class="text-[10px] text-slate-500 uppercase font-bold">আমার প্রোফাইল</p>
                                <p class="text-sm font-bold dark:text-white truncate">{{ Auth::user()->name }}</p>
                            </div>
                            <a href="{{ Auth::user()->role === 'admin' ? url('dashboard') : url('student/dashboard') }}"
                                class="flex items-center gap-2 px-4 py-2 text-sm dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-medium transition">
                                <i class="fa fa-th-large opacity-50"></i> Dashboard
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full text-left flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 font-medium transition">
                                    <i class="fa fa-sign-out"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="flex items-center gap-4">
                        <a href="/login"
                            class="text-sm font-bold text-slate-700 dark:text-slate-300 hover:text-primary-600 transition">লগইন</a>
                    </div>
                @endauth


            </div>
        </div>
    </div>

    <!-- Mobile Search Bar (Expandable) -->
    <div x-show="searchOpen" x-transition x-cloak
        class="lg:hidden border-t border-slate-100 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 py-3">
        <div class="relative">
            <input type="text"
                class="liveSearchInput block w-full pl-10 pr-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-primary-500"
                placeholder="এখানে সার্চ করুন...">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fa fa-search text-slate-400"></i>
            </div>
        </div>
        <div
            class="searchResults mt-2 rounded-xl shadow-xl bg-white dark:bg-slate-800 border dark:border-slate-700 max-h-64 overflow-y-auto hidden">
        </div>
    </div>
</header>



<!-- ========================= JS ========================= -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Unified Live Search Logic for both Desktop and Mobile inputs
        $('.liveSearchInput').on('keyup', function() {
            let query = $(this).val();
            let resultContainer = $(this).closest('div').parent().find('.searchResults');

            if (query.length < 1) {
                resultContainer.hide();
                return;
            }

            $.ajax({
                url: "{{ route('home.search') }}",
                type: "GET",
                data: {
                    q: query
                },
                success: function(res) {
                    let html = '';
                    if (res.courses && res.courses.length) {
                        html +=
                            '<div class="p-3 bg-slate-50 dark:bg-slate-900/50 font-bold text-xs uppercase tracking-wider text-slate-500 border-b dark:border-slate-700">Courses</div>';
                        res.courses.forEach(c => {
                            html +=
                                `<a href="${c.url}" class="flex items-center p-3 hover:bg-primary-50 dark:hover:bg-primary-900/20 text-slate-700 dark:text-slate-300 font-medium transition">${c.name}</a>`;
                        });
                    }
                    if (res.products && res.products.length) {
                        html +=
                            '<div class="p-3 bg-slate-50 dark:bg-slate-900/50 font-bold text-xs uppercase tracking-wider text-slate-500 border-b border-t dark:border-slate-700">Products</div>';
                        res.products.forEach(p => {
                            html +=
                                `<a href="${p.url}" class="flex items-center gap-3 p-3 hover:bg-primary-50 dark:hover:bg-primary-900/20 text-slate-700 dark:text-slate-300 transition"><img src="/storage/${p.image}" class="w-10 h-10 rounded-lg object-cover"> <div><p class="font-medium leading-none">${p.title}</p><p class="text-xs text-primary-600 mt-1">৳${p.price}</p></div></a>`;
                        });
                    }
                    if (!html) html =
                        '<div class="p-4 text-center text-slate-500 text-sm italic">কিছু পাওয়া যায়নি!</div>';
                    resultContainer.html(html).show();
                }
            });
        });

        // Close search results when clicking outside
        $(document).click(function(e) {
            if (!$(e.target).closest('.liveSearchInput, .searchResults').length) {
                $('.searchResults').hide();
            }
        });
    });
</script>
