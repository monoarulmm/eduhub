<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>GreenEdu - Advanced Learning Platform</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap');
        body { font-family: 'Hind Siliguri', sans-serif; -webkit-text-size-adjust: 100%; touch-action: manipulation; }

        /* Ultra Fast Preloader */
        #preloader {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: #ffffff; z-index: 10000; display: flex;
            justify-content: center; align-items: center; transition: opacity 0.3s;
        }
        .loader { width: 35px; height: 35px; border: 3px solid #f3f3f3; border-top: 3px solid #059669; border-radius: 50%; animation: spin 0.7s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        [x-cloak] { display: none !important; }
        @media (max-width: 768px) { body { padding-bottom: 75px; } }
    </style>
</head>
<body class="bg-[#F8FAFC]" x-data="{ mobileMenu: false, mobileSearch: false, userMenu: false, notiDrop: false }">

    <div id="preloader"> <div class="loader"></div> </div>

    <div class="bg-emerald-800 text-white py-2 px-4 text-center text-[10px] md:text-xs font-bold tracking-widest uppercase">
        🌟 লারাভেল ও ফ্লাটার কম্বো ব্যাচে ভর্তি চলছে! ২০% ছাড় কোড: <span class="bg-white text-emerald-800 px-2 py-0.5 rounded ml-1">EDU26</span>
    </div>

    <nav class="bg-white border-b border-slate-100 sticky top-0 z-[100] shadow-sm">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <div class="flex justify-between h-16 md:h-20 items-center">
                
                <div class="flex items-center space-x-3 shrink-0">
                    <button @click="mobileMenu = true" class="lg:hidden text-slate-600 text-xl p-1">
                        <i class="fa-solid fa-bars-staggered"></i>
                    </button>
                    <a href="/" class="flex items-center space-x-2">
                        <div class="bg-emerald-600 w-9 h-9 rounded-xl flex items-center justify-center text-white font-black shadow-lg">G</div>
                        <span class="text-xl md:text-2xl font-black text-emerald-700 tracking-tighter uppercase italic">Green<span class="text-slate-800 tracking-normal">Edu</span></span>
                    </a>
                </div>

                <div class="hidden lg:flex items-center space-x-6 font-bold text-slate-600 text-sm">
                    <a href="/" class="hover:text-emerald-600 transition">হোম</a>
                    
                    <div class="relative group py-5">
                        <button class="flex items-center group-hover:text-emerald-600">পরীক্ষা <i class="fa fa-chevron-down ml-1.5 text-[9px]"></i></button>
                        <div class="absolute left-0 mt-0 w-48 bg-white rounded-2xl shadow-2xl border border-slate-50 py-3 opacity-0 invisible group-hover:opacity-100 group-hover:visible group-hover:mt-1 transition-all duration-300 z-[150]">
                            <a href="#" class="block px-5 py-2.5 hover:bg-emerald-50 text-sm">অনলাইন পরীক্ষা</a>
                            <a href="#" class="block px-5 py-2.5 hover:bg-emerald-50 text-sm">অফলাইন পরীক্ষা</a>
                        </div>
                    </div>

                    <div class="relative group py-5">
                        <button class="flex items-center group-hover:text-emerald-600">ফলাফল <i class="fa fa-chevron-down ml-1.5 text-[9px]"></i></button>
                        <div class="absolute left-0 mt-0 w-48 bg-white rounded-2xl shadow-2xl border border-slate-50 py-3 opacity-0 invisible group-hover:opacity-100 group-hover:visible group-hover:mt-1 transition-all duration-300 z-[150]">
                            <a href="#" class="block px-5 py-2.5 hover:bg-emerald-50 text-sm">ব্যক্তিগত ফলাফল</a>
                            <a href="#" class="block px-5 py-2.5 hover:bg-emerald-50 text-sm">মেধা তালিকা</a>
                        </div>
                    </div>

                    <a href="#" class="hover:text-emerald-600 transition">যোগাযোগ</a>

                    <div class="relative group ml-4">
                        <input type="text" placeholder="সার্চ..." class="bg-slate-100 border-none rounded-xl py-2 pl-10 pr-4 w-32 focus:w-48 transition-all focus:ring-2 focus:ring-emerald-500 outline-none text-xs">
                        <i class="fa fa-search absolute left-3.5 top-2.5 text-slate-400 group-focus-within:text-emerald-600 text-[10px]"></i>
                    </div>
                </div>

                <div class="flex items-center space-x-1.5 md:space-x-4">
                    
                    <div class="relative">
                        <button @click="notiDrop = !notiDrop" @click.away="notiDrop = false" class="p-2 text-slate-500 hover:text-emerald-600 transition relative">
                            <i class="fa-regular fa-bell text-xl"></i>
                            <span class="absolute top-2 right-2 bg-red-500 w-2 h-2 rounded-full border-2 border-white animate-pulse"></span>
                        </button>
                        <div x-show="notiDrop" x-cloak x-transition class="absolute right-0 mt-4 w-72 bg-white rounded-2xl shadow-2xl border border-slate-100 p-4 z-[160]">
                            <p class="font-bold text-slate-800 border-b pb-2 text-xs uppercase tracking-widest">নোটিফিকেশন</p>
                            <div class="py-6 text-[11px] text-slate-400 text-center italic">নতুন কোনো মেসেজ নেই</div>
                        </div>
                    </div>

                    <button @click="mobileSearch = !mobileSearch" class="lg:hidden p-2 text-slate-500 hover:text-emerald-600 transition">
                        <i :class="mobileSearch ? 'fa fa-times' : 'fa fa-search'" class="text-xl"></i>
                    </button>

                    <a href="#" class="p-2 text-slate-500 hover:text-emerald-600 transition relative">
                        <i class="fa-solid fa-cart-shopping text-xl"></i>
                        <span class="absolute top-1 right-0 bg-emerald-600 text-white text-[9px] w-4 h-4 rounded-full flex items-center justify-center font-bold">০</span>
                    </a>

                    @auth
                        <div class="relative">
                            <button @click="userMenu = !userMenu" @click.away="userMenu = false" class="focus:outline-none flex items-center">
                                <img src="https://ui-avatars.com/api/?name=User&background=10b981&color=fff" class="h-9 w-9 rounded-full border-2 border-emerald-50">
                            </button>
                            <div x-show="userMenu" x-cloak x-transition class="absolute right-0 mt-4 w-52 bg-white rounded-2xl shadow-2xl border border-slate-100 py-2 z-[150]">
                                <a href="#" class="block px-5 py-2.5 hover:bg-emerald-50 text-sm font-bold">ড্যাশবোর্ড</a>
                                <form action="{{ route('logout') }}" method="POST"> @csrf
                                    <button class="w-full text-left px-5 py-2.5 text-sm font-bold text-red-500 hover:bg-red-50">লগআউট</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="/login" class="bg-emerald-600 text-white px-4 py-2 md:px-6 md:py-2.5 rounded-xl font-bold hover:bg-emerald-700 shadow-lg text-xs md:text-sm transition">লগইন</a>
                    @endauth
                </div>
            </div>

            <div x-show="mobileSearch" x-cloak x-transition class="lg:hidden pb-4 pt-1 px-2">
                <div class="relative">
                    <input type="text" placeholder="কোর্স বা পরীক্ষা সার্চ করুন..." class="w-full bg-slate-100 border-2 border-emerald-50 rounded-xl p-3 pl-11 outline-none focus:bg-white focus:border-emerald-500 transition-all text-sm font-medium">
                    <i class="fa fa-search absolute left-4 top-4 text-emerald-500"></i>
                </div>
            </div>
        </div>
    </nav>

    <div x-show="mobileMenu" x-cloak class="fixed inset-0 z-[1000] lg:hidden">
        <div @click="mobileMenu = false" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
        <div x-show="mobileMenu" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" class="absolute left-0 top-0 h-full w-72 bg-white shadow-2xl p-6 overflow-y-auto">
            <div class="flex items-center justify-between mb-8 border-b pb-4">
                <span class="text-xl font-black text-emerald-700 uppercase italic">GreenEdu</span>
                <button @click="mobileMenu = false" class="text-slate-400 p-1"><i class="fa-solid fa-xmark text-2xl"></i></button>
            </div>
            <nav class="flex flex-col space-y-5 font-bold text-slate-700">
                <a href="/" class="flex items-center text-emerald-600 font-black"><i class="fa-solid fa-house mr-4 w-5"></i>হোম</a>
                <a href="#" class="flex items-center"><i class="fa-solid fa-book-open mr-4 w-5"></i>কোর্সসমূহ</a>
                
                <div x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full">
                        <span class="flex items-center"><i class="fa-solid fa-file-pen mr-4 w-5"></i>পরীক্ষা</span>
                        <i :class="open ? 'rotate-180' : ''" class="fa fa-chevron-down text-[10px] transition"></i>
                    </button>
                    <div x-show="open" class="pl-9 mt-3 space-y-3 text-[13px] text-slate-500 font-semibold border-l-2 border-emerald-100 ml-2.5">
                        <a href="#" class="block">অনলাইন পরীক্ষা</a>
                        <a href="#" class="block">অফলাইন পরীক্ষা</a>
                    </div>
                </div>

                <div x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full">
                        <span class="flex items-center"><i class="fa-solid fa-chart-bar mr-4 w-5"></i>ফলাফল</span>
                        <i :class="open ? 'rotate-180' : ''" class="fa fa-chevron-down text-[10px] transition"></i>
                    </button>
                    <div x-show="open" class="pl-9 mt-3 space-y-3 text-[13px] text-slate-500 font-semibold border-l-2 border-emerald-100 ml-2.5">
                        <a href="#" class="block">ব্যক্তিগত ফলাফল</a>
                        <a href="#" class="block">মেধা তালিকা</a>
                    </div>
                </div>

                <a href="#" class="flex items-center"><i class="fa-solid fa-headset mr-4 w-5"></i>যোগাযোগ</a>
            </nav>
        </div>
    </div>

    <main class="min-h-screen"> @yield('content') </main>

    <footer class="bg-slate-900 text-slate-300 pt-16 pb-8 px-4 lg:px-8 mt-16 border-t-4 border-emerald-600">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 text-center md:text-left">
            <div class="space-y-4">
                <span class="text-xl font-black text-white uppercase italic">GreenEdu</span>
                <p class="text-xs leading-relaxed opacity-60">আধুনিক প্রযুক্তি ও মানসম্মত শিক্ষার সমন্বয়ে আপনার ভবিষ্যৎ গড়ার বিশ্বস্ত সঙ্গী।</p>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4">পপুলার কোর্স</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="#" class="hover:text-emerald-400">লারাভেল ডেভেলপমেন্ট</a></li>
                    <li><a href="#" class="hover:text-emerald-400">ফ্লাটার অ্যাপ ডেভেলপমেন্ট</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4">সহযোগিতা</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="#" class="hover:text-emerald-400">হেল্প সেন্টার</a></li>
                    <li><a href="#" class="hover:text-emerald-400">প্রাইভেসি পলিসি</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4">যোগাযোগ</h4>
                <p class="text-xs opacity-60 italic">ইমেইল: support@greenedu.com</p>
                <div class="flex justify-center md:justify-start space-x-4 mt-4">
                    <a href="#" class="text-white hover:text-emerald-500 transition"><i class="fa-brands fa-facebook text-xl"></i></a>
                    <a href="#" class="text-white hover:text-emerald-500 transition"><i class="fa-brands fa-whatsapp text-xl"></i></a>
                </div>
            </div>
        </div>
        <div class="text-center mt-12 pt-6 border-t border-slate-800 text-[10px] font-bold opacity-30 tracking-widest uppercase">
            &copy; 2026 GREENEDU. DESIGN BY MONOAR.
        </div>
    </footer>

    <div class="lg:hidden fixed bottom-0 left-0 right-0 bg-white/95 backdrop-blur-md border-t border-slate-100 px-4 py-3 flex justify-between items-center z-[200] shadow-2xl">
        <a href="/" class="flex flex-col items-center flex-1 text-emerald-600">
            <i class="fa-solid fa-house-chimney text-xl"></i>
            <span class="text-[9px] font-bold mt-1 uppercase leading-none">হোম</span>
        </a>
        <a href="#" class="flex flex-col items-center flex-1 text-slate-400">
            <i class="fa-solid fa-graduation-cap text-xl"></i>
            <span class="text-[9px] font-bold mt-1 uppercase leading-none">কোর্স</span>
        </a>
        <a href="#" class="flex flex-col items-center -mt-10 flex-1">
            <div class="bg-emerald-600 h-14 w-14 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-emerald-200 border-4 border-white transition active:scale-95">
                <i class="fa-solid fa-file-signature text-xl"></i>
            </div>
            <span class="text-[9px] font-bold mt-1 text-emerald-600 uppercase leading-none">এক্সাম</span>
        </a>
        <a href="#" class="flex flex-col items-center flex-1 text-slate-400">
            <i class="fa-solid fa-star text-xl"></i>
            <span class="text-[9px] font-bold mt-1 uppercase leading-none">রেজাল্ট</span>
        </a>
        <a href="#" class="flex flex-col items-center flex-1 text-slate-400">
            <i class="fa-solid fa-circle-user text-xl"></i>
            <span class="text-[9px] font-bold mt-1 uppercase leading-none">একাউন্ট</span>
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const preloader = document.getElementById('preloader');
            preloader.style.opacity = '0';
            setTimeout(() => { preloader.style.display = 'none'; }, 300);
        });
    </script>
</body>
</html>