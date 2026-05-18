@extends('layouts.home')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-white pt-10 pb-20 lg:pt-20 lg:pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 lg:px-8 flex flex-col lg:flex-row items-center">
            <!-- Text Content -->
            <div class="w-full lg:w-1/2 z-10 text-center lg:text-left">
                <span
                    class="inline-block py-1 px-3 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold uppercase tracking-widest mb-4">
                    ভবিষ্যৎ গড়ার কারিগর
                </span>
                <h1 class="text-4xl md:text-6xl font-black text-slate-900 leading-tight mb-6">
                    দক্ষতা অর্জন করুন <br>
                    <span class="text-emerald-600 italic">সঠিক নির্দেশনায়</span>
                </h1>
                <p class="text-slate-600 text-lg mb-8 max-w-lg mx-auto lg:mx-0">
                    লারাভেল এবং ফ্লাটার শেখার সবচেয়ে সহজ ও কার্যকর প্ল্যাটফর্ম। আজই শুরু করুন আপনার পছন্দের কোর্সটি।
                </p>
                <div class="flex flex-col sm:flex-row justify-center lg:justify-start space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="#"
                        class="bg-emerald-600 text-white px-8 py-4 rounded-2xl font-bold shadow-xl shadow-emerald-200 hover:bg-emerald-700 transition-all hover:-translate-y-1">কোর্স
                        শুরু করুন</a>
                    <a href="#"
                        class="bg-white border-2 border-slate-100 text-slate-700 px-8 py-4 rounded-2xl font-bold hover:bg-slate-50 transition-all">ফ্রি
                        ট্রায়াল নিন</a>
                </div>
            </div>

            <!-- Hero Image/Illustration -->
            <div class="w-full lg:w-1/2 mt-12 lg:mt-0 relative">
                <div
                    class="relative z-10 w-full h-[300px] md:h-[450px] bg-emerald-50 rounded-[2rem] flex items-center justify-center overflow-hidden border-8 border-white shadow-2xl">
                    <!-- Placeholder for actual image -->
                    <i class="fa-solid fa-laptop-code text-[150px] text-emerald-200"></i>
                    <div
                        class="absolute bottom-6 left-6 bg-white p-4 rounded-2xl shadow-lg flex items-center space-x-3 animate-bounce">
                        <div class="bg-orange-100 w-10 h-10 rounded-full flex items-center justify-center text-orange-500">
                            <i class="fa fa-star"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-800">৪.৯/৫ রেটিং</p>
                            <p class="text-[10px] text-slate-400">১০,০০০+ শিক্ষার্থী</p>
                        </div>
                    </div>
                </div>
                <!-- Decorative Elements -->
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-emerald-100 rounded-full blur-3xl opacity-50"></div>
                <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-blue-100 rounded-full blur-3xl opacity-50"></div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 bg-slate-900 rounded-[2.5rem] p-8 md:p-12 text-center">
                <div>
                    <h3 class="text-3xl md:text-4xl font-black text-white mb-1">৫০+</h3>
                    <p class="text-emerald-400 text-xs md:text-sm font-bold uppercase tracking-tighter">প্রফেশনাল কোর্স</p>
                </div>
                <div>
                    <h3 class="text-3xl md:text-4xl font-black text-white mb-1">৫০০+</h3>
                    <p class="text-emerald-400 text-xs md:text-sm font-bold uppercase tracking-tighter">সফল শিক্ষার্থী</p>
                </div>
                <div>
                    <h3 class="text-3xl md:text-4xl font-black text-white mb-1">১৫+</h3>
                    <p class="text-emerald-400 text-xs md:text-sm font-bold uppercase tracking-tighter">অভিজ্ঞ মেন্টর</p>
                </div>
                <div>
                    <h3 class="text-3xl md:text-4xl font-black text-white mb-1">২৪/৭</h3>
                    <p class="text-emerald-400 text-xs md:text-sm font-bold uppercase tracking-tighter">সাপোর্ট টিম</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular Courses -->
    <section class="py-20 bg-[#F8FAFC]">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl font-black text-slate-800 mb-2">আমাদের জনপ্রিয় কোর্সসমূহ</h2>
                    <p class="text-slate-500 text-sm">সেরা মেন্টরদের তত্ত্বাবধানে নিজেকে দক্ষ করে তুলুন</p>
                </div>
                <a href="#" class="hidden md:block text-emerald-600 font-bold hover:underline">সবগুলো দেখুন <i
                        class="fa fa-arrow-right ml-2 text-xs"></i></a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Course Card 1 -->
                <div
                    class="bg-white rounded-3xl overflow-hidden border border-slate-100 group hover:shadow-2xl hover:shadow-emerald-100 transition-all duration-300">
                    <div class="relative h-48 bg-emerald-800 flex items-center justify-center overflow-hidden">
                        <i
                            class="fa-brands fa-laravel text-white text-7xl opacity-20 group-hover:scale-110 transition-transform"></i>
                        <span
                            class="absolute top-4 left-4 bg-white/20 backdrop-blur-md text-white text-[10px] px-3 py-1 rounded-full font-bold uppercase">Web
                            Development</span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-slate-800 mb-3 hover:text-emerald-600 transition">মাস্টারিং
                            লারাভেল ১১ - জিরো টু হিরো</h3>
                        <div class="flex items-center space-x-4 mb-5 text-slate-500 text-xs">
                            <span><i class="fa-regular fa-clock mr-1 text-emerald-500"></i> ৩০ ঘণ্টা</span>
                            <span><i class="fa-regular fa-file-video mr-1 text-emerald-500"></i> ১২০ লেসন</span>
                        </div>
                        <div class="flex items-center justify-between border-t pt-5">
                            <div class="flex flex-col">
                                <span class="text-[10px] text-slate-400 line-through">৳৫০০০</span>
                                <span class="text-xl font-black text-emerald-600">৳৩,৯৯৯</span>
                            </div>
                            <a href="#"
                                class="bg-slate-100 text-slate-800 p-3 rounded-xl hover:bg-emerald-600 hover:text-white transition">
                                <i class="fa fa-shopping-cart"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Course Card 2 -->
                <div
                    class="bg-white rounded-3xl overflow-hidden border border-slate-100 group hover:shadow-2xl hover:shadow-emerald-100 transition-all duration-300">
                    <div class="relative h-48 bg-blue-600 flex items-center justify-center overflow-hidden">
                        <i
                            class="fa-solid fa-mobile-screen-button text-white text-7xl opacity-20 group-hover:scale-110 transition-transform"></i>
                        <span
                            class="absolute top-4 left-4 bg-white/20 backdrop-blur-md text-white text-[10px] px-3 py-1 rounded-full font-bold uppercase">App
                            Development</span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-slate-800 mb-3 hover:text-emerald-600 transition">ফ্লাটার ৩.x -
                            কমপ্লিট অ্যাপ ডেভেলপমেন্ট</h3>
                        <div class="flex items-center space-x-4 mb-5 text-slate-500 text-xs">
                            <span><i class="fa-regular fa-clock mr-1 text-emerald-500"></i> ৪৫ ঘণ্টা</span>
                            <span><i class="fa-regular fa-file-video mr-1 text-emerald-500"></i> ১৫০ লেসন</span>
                        </div>
                        <div class="flex items-center justify-between border-t pt-5">
                            <div class="flex flex-col">
                                <span class="text-[10px] text-slate-400 line-through">৳৬০০০</span>
                                <span class="text-xl font-black text-emerald-600">৳৪,৫০০</span>
                            </div>
                            <a href="#"
                                class="bg-slate-100 text-slate-800 p-3 rounded-xl hover:bg-emerald-600 hover:text-white transition">
                                <i class="fa fa-shopping-cart"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Course Card 3 -->
                <div
                    class="bg-white rounded-3xl overflow-hidden border border-slate-100 group hover:shadow-2xl hover:shadow-emerald-100 transition-all duration-300">
                    <div class="relative h-48 bg-slate-800 flex items-center justify-center overflow-hidden">
                        <i
                            class="fa-solid fa-database text-white text-7xl opacity-20 group-hover:scale-110 transition-transform"></i>
                        <span
                            class="absolute top-4 left-4 bg-white/20 backdrop-blur-md text-white text-[10px] px-3 py-1 rounded-full font-bold uppercase">Database</span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-slate-800 mb-3 hover:text-emerald-600 transition">অ্যাডভান্সড
                            ডাটাবেস ডিজাইন ও ম্যানেজমেন্ট</h3>
                        <div class="flex items-center space-x-4 mb-5 text-slate-500 text-xs">
                            <span><i class="fa-regular fa-clock mr-1 text-emerald-500"></i> ২০ ঘণ্টা</span>
                            <span><i class="fa-regular fa-file-video mr-1 text-emerald-500"></i> ৮০ লেসন</span>
                        </div>
                        <div class="flex items-center justify-between border-t pt-5">
                            <div class="flex flex-col">
                                <span class="text-[10px] text-slate-400 line-through">৳৩০০০</span>
                                <span class="text-xl font-black text-emerald-600">৳১,৯৯৯</span>
                            </div>
                            <a href="#"
                                class="bg-slate-100 text-slate-800 p-3 rounded-xl hover:bg-emerald-600 hover:text-white transition">
                                <i class="fa fa-shopping-cart"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 lg:px-8 text-center mb-16">
            <h2 class="text-3xl font-black text-slate-800 mb-4">কেন আমাদের বেছে নিবেন?</h2>
            <p class="text-slate-500">আমরা মানসম্মত শিক্ষা ও শিক্ষার্থীর সফলতাকে সর্বোচ্চ প্রাধান্য দেই।</p>
        </div>
        <div class="max-w-7xl mx-auto px-4 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div
                class="p-8 rounded-[2rem] bg-emerald-50 border border-emerald-100 text-center hover:-translate-y-2 transition duration-300">
                <div
                    class="bg-emerald-600 w-14 h-14 rounded-2xl flex items-center justify-center text-white mx-auto mb-6 shadow-lg shadow-emerald-200">
                    <i class="fa-solid fa-video text-xl"></i>
                </div>
                <h4 class="text-lg font-bold text-slate-800 mb-3">লাইভ ক্লাস</h4>
                <p class="text-xs text-slate-500 leading-relaxed">মেন্টরের সাথে সরাসরি কথা বলে সমাধান পাওয়ার সুবিধা।</p>
            </div>
            <div
                class="p-8 rounded-[2rem] bg-blue-50 border border-blue-100 text-center hover:-translate-y-2 transition duration-300">
                <div
                    class="bg-blue-600 w-14 h-14 rounded-2xl flex items-center justify-center text-white mx-auto mb-6 shadow-lg shadow-blue-200">
                    <i class="fa-solid fa-life-ring text-xl"></i>
                </div>
                <h4 class="text-lg font-bold text-slate-800 mb-3">ডেডিকেটেড সাপোর্ট</h4>
                <p class="text-xs text-slate-500 leading-relaxed">যেকোনো টেকনিক্যাল সমস্যায় আমাদের সাপোর্ট টিম সবসময় পাশে
                    আছে।</p>
            </div>
            <div
                class="p-8 rounded-[2rem] bg-purple-50 border border-purple-100 text-center hover:-translate-y-2 transition duration-300">
                <div
                    class="bg-purple-600 w-14 h-14 rounded-2xl flex items-center justify-center text-white mx-auto mb-6 shadow-lg shadow-purple-200">
                    <i class="fa-solid fa-certificate text-xl"></i>
                </div>
                <h4 class="text-lg font-bold text-slate-800 mb-3">সার্টিফিকেশন</h4>
                <p class="text-xs text-slate-500 leading-relaxed">কোর্স শেষে ইন্ডাস্ট্রি স্ট্যান্ডার্ড সার্টিফিকেট প্রদান
                    করা হবে।</p>
            </div>
            <div
                class="p-8 rounded-[2rem] bg-orange-50 border border-orange-100 text-center hover:-translate-y-2 transition duration-300">
                <div
                    class="bg-orange-600 w-14 h-14 rounded-2xl flex items-center justify-center text-white mx-auto mb-6 shadow-lg shadow-orange-200">
                    <i class="fa-solid fa-briefcase text-xl"></i>
                </div>
                <h4 class="text-lg font-bold text-slate-800 mb-3">জব প্লেসমেন্ট</h4>
                <p class="text-xs text-slate-500 leading-relaxed">সেরা শিক্ষার্থীদের জন্য রয়েছে জব ও ইন্টার্নশিপের সুযোগ।
                </p>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <div class="bg-emerald-600 rounded-[3rem] p-10 md:p-20 text-center relative overflow-hidden">
                <div class="relative z-10">
                    <h2 class="text-3xl md:text-5xl font-black text-white mb-6 leading-tight">আপনার ক্যারিয়ার আজই <br> এক
                        ধাপ এগিয়ে নিন</h2>
                    <p class="text-emerald-100 mb-10 max-w-xl mx-auto italic">হাজারো শিক্ষার্থী তাদের স্বপ্নের ক্যারিয়ার
                        শুরু করেছে আমাদের সাথে। আপনি কেন পিছিয়ে থাকবেন?</p>
                    <a href="#"
                        class="bg-white text-emerald-700 px-10 py-4 rounded-2xl font-black text-lg shadow-2xl hover:bg-slate-900 hover:text-white transition-all">রেজিস্ট্রেশন
                        করুন</a>
                </div>
                <!-- Circle Decorations -->
                <div class="absolute -top-20 -left-20 w-64 h-64 border-[30px] border-emerald-500 rounded-full opacity-30">
                </div>
                <div
                    class="absolute -bottom-20 -right-20 w-64 h-64 border-[30px] border-emerald-500 rounded-full opacity-30">
                </div>
            </div>
        </div>
    </section>
    <div class="relative bg-white overflow-hidden pt-16 pb-20 lg:pt-24 lg:pb-32">
        <div class="absolute top-0 right-0 w-1/3 h-full bg-emerald-50 rounded-l-[5rem] -z-10 hidden lg:block"></div>
        <div class="absolute top-20 left-10 w-24 h-24 bg-emerald-100 rounded-full blur-3xl opacity-50 -z-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-12 lg:gap-12 items-center">
                <div class="sm:text-center md:max-w-2xl md:mx-auto lg:col-span-6 lg:text-left">
                    <div
                        class="inline-flex items-center space-x-2 bg-emerald-50 text-emerald-700 px-4 py-2 rounded-full text-xs font-black uppercase tracking-widest mb-6">
                        <span class="relative flex h-2 w-2">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <span>আগামীর স্কিল আজই শিখুন</span>
                    </div>
                    <h1 class="text-4xl md:text-6xl font-black text-slate-900 leading-[1.1] mb-6">
                        দক্ষতা অর্জন করুন, <br>
                        <span class="text-emerald-600 italic">নিজের ক্যারিয়ার</span> <br>
                        গড়ুন আত্মবিশ্বাসে
                    </h1>
                    <p class="text-slate-500 text-lg md:text-xl leading-relaxed mb-10 max-w-xl">
                        লারাভেল ডেভেলপমেন্ট থেকে শুরু করে জীবনমুখী শিক্ষা—সব পাবেন এক প্ল্যাটফর্মে। অভিজ্ঞ মেন্টরদের সাথে
                        শুরু হোক আপনার নতুন যাত্রা।
                    </p>
                    <div class="flex flex-col sm:flex-row items-center gap-4">
                        <a href="#courses"
                            class="w-full sm:w-auto bg-emerald-600 text-white px-8 py-4 rounded-2xl font-bold text-lg hover:bg-emerald-700 shadow-xl shadow-emerald-200 transition-all text-center">কোর্স
                            শুরু করুন</a>
                        <a href="#"
                            class="w-full sm:w-auto flex items-center justify-center space-x-3 px-8 py-4 rounded-2xl font-bold text-slate-700 hover:bg-slate-50 transition-all border border-slate-100">
                            <i class="fa-solid fa-circle-play text-emerald-600 text-2xl"></i>
                            <span>কিভাবে কাজ করে?</span>
                        </a>
                    </div>
                    <div class="mt-12 flex items-center space-x-8 border-t border-slate-100 pt-8">
                        <div>
                            <p class="text-2xl font-black text-slate-900">১২+</p>
                            <p class="text-xs text-slate-400 font-bold uppercase">মেন্টরস</p>
                        </div>
                        <div class="h-8 w-px bg-slate-100"></div>
                        <div>
                            <p class="text-2xl font-black text-slate-900">৫০০০+</p>
                            <p class="text-xs text-slate-400 font-bold uppercase">শিক্ষার্থী</p>
                        </div>
                        <div class="h-8 w-px bg-slate-100"></div>
                        <div>
                            <p class="text-2xl font-black text-slate-900">৫০+</p>
                            <p class="text-xs text-slate-400 font-bold uppercase">কোর্স</p>
                        </div>
                    </div>
                </div>
                <div class="mt-16 lg:mt-0 lg:col-span-6 relative">
                    <div class="relative mx-auto w-full max-w-[500px]">
                        <div class="absolute -top-10 -left-10 w-32 h-32 bg-yellow-400/10 rounded-full blur-2xl"></div>
                        <div class="bg-gradient-to-br from-emerald-500 to-teal-700 rounded-[3rem] p-2 rotate-2 shadow-2xl">
                            <img src="https://via.placeholder.com/600x600" alt="Student"
                                class="rounded-[2.8rem] -rotate-2 object-cover w-full h-[500px]">
                        </div>
                        <div
                            class="absolute -bottom-6 -left-6 bg-white p-4 rounded-2xl shadow-xl border border-slate-50 flex items-center space-x-3 animate-bounce">
                            <div class="bg-blue-100 p-2 rounded-lg text-blue-600"><i class="fa-solid fa-award"></i></div>
                            <div>
                                <p class="text-[10px] text-slate-400 font-bold">সার্টিফিকেশন</p>
                                <p class="text-xs font-black">ভেরিফাইড সার্টিফিকেট</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <main class="max-w-7xl mx-auto py-20 px-4 space-y-32">

        <section id="courses">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-8">
                <div class="max-w-xl">
                    <h2 class="text-3xl md:text-4xl font-black text-slate-900 mb-4 tracking-tight">আপনার পছন্দের কোর্সটি
                        বেছে নিন</h2>
                    <div class="flex items-center space-x-3 overflow-x-auto pb-2 scrollbar-hide">
                        <button class="bg-emerald-600 text-white px-6 py-2 rounded-xl font-bold shadow-lg">সবগুলো</button>
                        <button
                            class="bg-white text-slate-500 px-6 py-2 rounded-xl font-bold hover:bg-emerald-50 transition-colors border border-slate-100">প্রোগ্রামিং</button>
                        <button
                            class="bg-white text-slate-500 px-6 py-2 rounded-xl font-bold hover:bg-emerald-50 transition-colors border border-slate-100 whitespace-nowrap">ভাষা
                            শিক্ষা</button>
                    </div>
                </div>
                <a href="#"
                    class="group text-emerald-600 font-bold flex items-center bg-emerald-50 px-5 py-2.5 rounded-xl hover:bg-emerald-600 hover:text-white transition-all">
                    সবগুলো দেখুন <i
                        class="fa-solid fa-arrow-right-long ml-3 group-hover:translate-x-2 transition-transform"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div
                    class="group bg-white rounded-[2.5rem] p-3 border border-slate-100 hover:border-emerald-200 hover:shadow-2xl hover:shadow-emerald-100/50 transition-all duration-500">
                    <div class="relative h-48 overflow-hidden rounded-[2rem]">
                        <img src="https://via.placeholder.com/400x250"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-md px-3 py-1 rounded-lg shadow-sm">
                            <span class="text-[9px] font-black uppercase text-emerald-600">Premium Batch</span>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center justify-between mb-3 text-xs font-bold text-slate-400">
                            <span><i class="fa-solid fa-layer-group text-emerald-500 mr-1.5"></i>১০+ মডিউল</span>
                            <span><i class="fa-regular fa-star text-yellow-500 mr-1.5"></i>৪.৯</span>
                        </div>
                        <h3
                            class="font-bold text-slate-800 text-lg leading-snug mb-5 group-hover:text-emerald-600 transition-colors line-clamp-2">
                            Laravel 11 Masterclass with Flutter API Development</h3>
                        <div class="flex items-center justify-between border-t border-slate-50 pt-4">
                            <p class="text-xl font-black text-slate-900 italic">৳ ২৫০০</p>
                            <button
                                class="bg-slate-900 text-white h-10 w-10 rounded-xl flex items-center justify-center hover:bg-emerald-600 transition-all shadow-lg active:scale-90">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <section class="relative bg-slate-900 rounded-[4rem] p-8 md:p-20 overflow-hidden">
            <div class="absolute top-0 right-0 w-96 h-96 bg-emerald-500/20 rounded-full blur-[120px] -mr-40 -mt-40"></div>
            <div class="flex flex-col lg:flex-row items-center gap-16 relative z-10">
                <div class="lg:w-1/2 space-y-8">
                    <div
                        class="inline-flex items-center space-x-2 bg-emerald-500/20 text-emerald-400 px-5 py-2 rounded-full text-xs font-black uppercase tracking-widest">
                        <i class="fa-solid fa-bolt"></i> <span>Beyond Tech</span>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-black text-white leading-tight italic">পজিটিভ মাইন্ডসেট ও
                        <br><span class="text-emerald-500 underline decoration-white/20 underline-offset-8">সফল
                            ক্যারিয়ার</span></h2>
                    <p class="text-slate-400 text-lg leading-relaxed">আমরা বিশ্বাস করি একজন ভালো ডেভেলপার হওয়ার আগে একজন
                        ভালো মানুষ হওয়া জরুরি। তাই আমাদের কোর্সে থাকছে বিশেষ এথিক্স ও টাইম ম্যানেজমেন্ট সেশন।</p>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex items-center space-x-3 text-white font-bold"><i
                                class="fa-solid fa-check-circle text-emerald-500"></i> <span>এথিক্স ও ম্যানারস</span></div>
                        <div class="flex items-center space-x-3 text-white font-bold"><i
                                class="fa-solid fa-check-circle text-emerald-500"></i> <span>টাইম ম্যানেজমেন্ট</span></div>
                        <div class="flex items-center space-x-3 text-white font-bold"><i
                                class="fa-solid fa-check-circle text-emerald-500"></i> <span>কমিউনিকেশন স্কিল</span></div>
                        <div class="flex items-center space-x-3 text-white font-bold"><i
                                class="fa-solid fa-check-circle text-emerald-500"></i> <span>মেন্টাল হেলথ</span></div>
                    </div>
                </div>
                <div class="lg:w-1/2 w-full grid grid-cols-2 gap-6">
                    <div
                        class="bg-white/5 backdrop-blur-xl p-8 rounded-[3rem] border border-white/10 text-center hover:bg-emerald-600/20 transition-all group">
                        <i
                            class="fa-solid fa-brain text-4xl text-emerald-500 mb-4 block group-hover:scale-125 transition-transform"></i>
                        <p class="text-white font-black uppercase tracking-widest text-xs">Mindset</p>
                    </div>
                    <div
                        class="bg-white/5 backdrop-blur-xl p-8 rounded-[3rem] border border-white/10 text-center hover:bg-blue-600/20 transition-all group mt-10">
                        <i
                            class="fa-solid fa-shield-heart text-4xl text-blue-500 mb-4 block group-hover:scale-125 transition-transform"></i>
                        <p class="text-white font-black uppercase tracking-widest text-xs">Ethics</p>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-black text-slate-900 mb-4 tracking-tight">শিখতে কোনো বাধা নেই</h2>
                <p class="text-slate-500 font-medium italic text-lg uppercase tracking-tighter">যোগ দিন আমাদের ফ্রি
                    রিসোর্সগুলোতে</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div
                    class="bg-white p-8 rounded-[3rem] border border-slate-100 shadow-sm hover:shadow-2xl transition-all relative group">
                    <div
                        class="bg-emerald-50 w-16 h-16 rounded-2xl flex items-center justify-center text-emerald-600 text-2xl mb-8 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                        <i class="fa-solid fa-video"></i>
                    </div>
                    <h4 class="font-black text-slate-800 text-2xl mb-3 leading-tight">ফ্রি গাইডলাইন <br>সেমিনার</h4>
                    <p class="text-slate-400 text-sm font-bold mb-8">সরাসরি কথা বলুন মেন্টরদের সাথে এবং ক্যারিয়ার নিয়ে
                        সিদ্ধান্ত নিন।</p>
                    <a href="#" class="flex items-center justify-between text-emerald-600 font-bold">
                        <span>জয়েন করুন</span>
                        <i class="fa-solid fa-circle-arrow-right text-3xl"></i>
                    </a>
                </div>

                <div
                    class="bg-white p-8 rounded-[3rem] border border-slate-100 shadow-sm hover:shadow-2xl transition-all relative group">
                    <div
                        class="bg-blue-50 w-16 h-16 rounded-2xl flex items-center justify-center text-blue-600 text-2xl mb-8 group-hover:bg-blue-600 group-hover:text-white transition-all">
                        <i class="fa-solid fa-laptop-code"></i>
                    </div>
                    <h4 class="font-black text-slate-800 text-2xl mb-3 leading-tight">ফ্রি ডেমো <br>ক্লাস</h4>
                    <p class="text-slate-400 text-sm font-bold mb-8">আমাদের টিচিং মেথড দেখে নিতে পারেন কোর্স এনরোল করার
                        আগেই।</p>
                    <a href="#" class="flex items-center justify-between text-blue-600 font-bold">
                        <span>ভিডিও দেখুন</span>
                        <i class="fa-solid fa-play-circle text-3xl"></i>
                    </a>
                </div>

                <div
                    class="bg-emerald-600 p-8 rounded-[3rem] shadow-xl text-white flex flex-col justify-between relative overflow-hidden group">
                    <i
                        class="fa-solid fa-certificate absolute -right-10 -bottom-10 text-[200px] opacity-10 group-hover:rotate-12 transition-transform duration-700"></i>
                    <div>
                        <h4 class="text-2xl font-black mb-4 tracking-tight leading-tight">সার্টিফিকেশন নিয়ে <br>সংশয়?</h4>
                        <p class="text-emerald-100 text-sm font-bold opacity-80 leading-relaxed mb-8">আমাদের প্রতিটি
                            সাকসেসফুল স্টুডেন্ট পাবে গ্লোবাল স্ট্যান্ডার্ড ই-সার্টিফিকেট।</p>
                    </div>
                    <button
                        class="bg-white text-emerald-700 w-full py-4 rounded-2xl font-black uppercase text-xs tracking-widest shadow-lg active:scale-95 transition-all">সার্টিফিকেট
                        স্যাম্পল</button>
                </div>
            </div>
        </section>

    </main>
@endsection
