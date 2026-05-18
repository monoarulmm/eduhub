@extends('layouts.main')

@section('content')
    {{-- Hero Section --}}
    {{-- Correction: bg-white dark:bg-dark-body (Custom dark color use kora hoyeche) --}}
    <section class="relative py-16 lg:py-28 overflow-hidden bg-white dark:bg-dark-body transition-colors duration-500">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full pointer-events-none">
            <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-primary-500/10 blur-[120px] rounded-full"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[30%] h-[30%] bg-blue-500/10 blur-[120px] rounded-full"></div>
        </div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                <div class="flex-1 text-center lg:text-left space-y-8">
                    <div
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-50 dark:bg-primary-500/10 border border-primary-100 dark:border-primary-500/20 shadow-sm animate-fade-in">
                        <span class="flex h-2 w-2 rounded-full bg-primary-600 animate-pulse"></span>
                        <span class="text-primary-700 dark:text-primary-400 text-xs font-bold tracking-wider uppercase">
                            🚀 আগামী প্রজন্মের লার্নিং প্ল্যাটফর্ম
                        </span>
                    </div>

                    <h1
                        class="text-4xl md:text-5xl lg:text-7xl font-black text-slate-900 dark:text-white leading-[1.1] tracking-tight">
                        আপনার দক্ষতাকে নিয়ে যান <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-600 to-blue-500">পরবর্তী
                            ধাপে</span>
                    </h1>

                    <p
                        class="text-lg md:text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                        সেরা মেন্টরদের সাথে শিখুন প্রোগ্রামিং, ডিজাইন এবং টেকনোলজির সর্বশেষ বিষয়গুলো। প্রজেক্ট ভিত্তিক
                        লার্নিংয়ের মাধ্যমে আজই শুরু করুন আপনার স্বপ্নের ক্যারিয়ার।
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-5 pt-4">
                        <a href="#"
                            class="group relative w-full sm:w-auto px-10 py-4 bg-primary-600 hover:bg-primary-700 text-white rounded-2xl font-bold shadow-2xl shadow-primary-500/30 transition-all transform hover:-translate-y-1 active:scale-95 text-center">
                            কোর্সগুলো দেখুন
                            <svg class="inline-block ml-2 w-5 h-5 group-hover:translate-x-1 transition-transform"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                        <a href="#"
                            class="w-full sm:w-auto px-10 py-4 bg-white dark:bg-dark-card text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-dark-border rounded-2xl font-bold hover:bg-slate-50 dark:hover:border-primary-500/50 transition-all shadow-sm text-center">
                            ফ্রি ট্রায়াল শুরু করুন
                        </a>
                    </div>
                </div>

                {{-- Image Box --}}
                <div class="flex-1 relative w-full max-w-2xl lg:max-w-none animate-float">
                    <div
                        class="absolute inset-0 bg-gradient-to-tr from-primary-500/20 to-blue-500/20 blur-[80px] rounded-full">
                    </div>
                    <div class="relative z-10 p-4">
                        <div
                            class="relative rounded-[2.5rem] overflow-hidden shadow-2xl border-[12px] border-white dark:border-dark-card transition duration-500 hover:scale-[1.02]">
                            <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=80"
                                alt="Learning" class="w-full h-full object-cover aspect-[4/3]">
                            <div
                                class="absolute bottom-6 left-6 right-6 bg-white/80 dark:bg-dark-card/80 backdrop-blur-xl p-4 rounded-2xl border border-white/20 shadow-xl hidden sm:flex items-center gap-4">
                                <div class="flex -space-x-3">
                                    <img class="w-10 h-10 rounded-full border-2 border-white"
                                        src="https://i.pravatar.cc/100?u=1">
                                    <img class="w-10 h-10 rounded-full border-2 border-white"
                                        src="https://i.pravatar.cc/100?u=2">
                                    <img class="w-10 h-10 rounded-full border-2 border-white"
                                        src="https://i.pravatar.cc/100?u=3">
                                </div>
                                <p class="text-sm font-bold text-slate-800 dark:text-white">১০+ শিক্ষার্থী এইমাত্র জয়েন
                                    করেছে!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Course Grid Section --}}
    <section class="py-12 bg-white dark:bg-dark-body">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
                <div>
                    <h1 class="text-3xl font-black text-slate-900 dark:text-white">আমাদের কোর্সসমূহ</h1>
                    <p class="text-slate-500 dark:text-slate-400 mt-2">আপনার পছন্দের ক্যাটাগরি অনুযায়ী শিখতে শুরু করুন।</p>
                </div>

                <div class="flex items-center gap-3">
                    <select
                        class="bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border text-slate-700 dark:text-slate-200 rounded-xl px-4 py-2 text-sm outline-none focus:ring-2 focus:ring-primary-500">
                        <option>সকল ক্যাটাগরি</option>
                        <option>ওয়েব ডিজাইন</option>
                        <option>প্রোগ্রামিং</option>
                        <option>ল্যাংগুয়েজ</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                    $courses = [
                        ['title' => 'বেসিক কম্পিউটার', 'cat' => 'IT Basic', 'price' => '১৫০০', 'img' => '💻'],
                        ['title' => 'ওয়েব ডিজাইন', 'cat' => 'Development', 'price' => '৪৫০০', 'img' => '🎨'],
                        ['title' => 'ওয়েব ডেভোলপমেন্ট', 'cat' => 'Development', 'price' => '৬০০০', 'img' => '🚀'],
                        ['title' => 'বেসিক পাইথন', 'cat' => 'Programming', 'price' => '৩০০০', 'img' => '🐍'],
                        ['title' => 'মেশিন লার্নিং', 'cat' => 'Data Science', 'price' => '৮০০০', 'img' => '🤖'],
                        ['title' => 'ডাটা সাইন্স', 'cat' => 'Data Science', 'price' => '৭৫০০', 'img' => '📊'],
                        ['title' => 'English Speaking', 'cat' => 'Language', 'price' => '২৫০০', 'img' => '🗣️'],
                        ['title' => 'English Writing', 'cat' => 'Language', 'price' => '২০০০', 'img' => '✍️'],
                    ];
                @endphp

                @foreach ($courses as $course)
                    <div
                        class="group bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border rounded-[2rem] overflow-hidden hover:shadow-2xl hover:shadow-primary-500/10 transition-all duration-300">
                        <div
                            class="aspect-video bg-slate-100 dark:bg-slate-800/50 flex items-center justify-center text-5xl group-hover:scale-110 transition-transform">
                            {{ $course['img'] }}
                        </div>
                        <div class="p-6">
                            <span
                                class="text-[10px] font-bold uppercase tracking-widest text-primary-600 bg-primary-50 dark:bg-primary-500/10 px-3 py-1 rounded-full">
                                {{ $course['cat'] }}
                            </span>
                            <h3
                                class="text-xl font-bold text-slate-900 dark:text-white mt-4 group-hover:text-primary-600 transition-colors">
                                {{ $course['title'] }}
                            </h3>
                            <div class="flex items-center justify-between mt-6">
                                <div>
                                    <span
                                        class="text-2xl font-black text-slate-900 dark:text-white">৳{{ $course['price'] }}</span>
                                </div>
                                <a href="#"
                                    class="px-5 py-2 bg-slate-900 dark:bg-primary-600 text-white text-sm font-bold rounded-xl hover:bg-primary-600 transition-colors">
                                    বিস্তারিত দেখুন
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <style>
        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        .animate-fade-in {
            animation: fadeIn 1s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    @include('content.user.section.product')
    {{-- @include('content.user.section.allgallery')
    @include('content.user.section.contact') --}}
    @include('content.user.section.batche')
    @include('content.user.section.video')
    @include('content.user.section.onlineexam')
    @include('content.user.section.offer')
    {{-- @include('content.user.section.course') --}}
    @include('content.user.section.course_teacher')
    @include('content.user.section.member')
    @include('content.user.section.counter')
    @include('content.user.section.course')

    {{-- Course Grid Section --}}
@endsection
