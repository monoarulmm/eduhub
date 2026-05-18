@extends('layouts.main')

@section('title', $category->name)

@section('content')

    <div class="bg-slate-50 dark:bg-slate-950 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-20">

            <!-- Category Title Section -->
            <div class="mb-10 border-l-4 border-primary-600 pl-4">
                <h2 class="text-3xl md:text-4xl font-black text-slate-800 dark:text-white tracking-tight">
                    {{ $category->name }} <span class="text-primary-600">কোর্সসমূহ</span>
                </h2>
                <p class="text-slate-500 dark:text-slate-400 mt-2 font-medium">আপনার পছন্দের কোর্সটি বেছে নিন এবং শেখা শুরু
                    করুন।</p>
            </div>

            <!-- Course Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($courses as $course)
                    <div
                        class="group bg-white dark:bg-slate-900 rounded-3xl overflow-hidden border border-slate-200 dark:border-slate-800 shadow-sm hover:shadow-2xl hover:shadow-primary-500/10 transition-all duration-300 transform hover:-translate-y-2">

                        <!-- Course Image -->
                        <div class="relative overflow-hidden aspect-video">
                            <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->name }}"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">

                            <!-- Overlay on Hover -->
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                                <span class="text-white text-sm font-bold flex items-center gap-2">
                                    View Details <i class="fa fa-arrow-right"></i>
                                </span>
                            </div>
                        </div>

                        <!-- Course Body -->
                        <div class="p-6">
                            <!-- Category Tag (Optional) -->
                            <span
                                class="inline-block px-3 py-1 rounded-full bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 text-[10px] font-bold uppercase tracking-wider mb-3">
                                {{ $category->name }}
                            </span>

                            <h4
                                class="text-xl font-bold text-slate-800 dark:text-white leading-snug group-hover:text-primary-600 transition-colors">
                                <a href="{{ route('courses.show', $course->id) }}">
                                    {{ $course->name }}
                                </a>
                            </h4>

                            <!-- Footer Info (Instructor or Price Example) -->
                            <div
                                class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400">
                                        <i class="fa fa-user text-xs"></i>
                                    </div>
                                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Instructor</span>
                                </div>

                                <a href="{{ route('courses.show', $course->id) }}"
                                    class="bg-slate-900 dark:bg-white dark:text-slate-900 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-primary-600 dark:hover:bg-primary-500 dark:hover:text-white transition-colors">
                                    Enroll Now
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Empty State (যদি কোর্স না থাকে) -->
            @if ($courses->isEmpty())
                <div class="text-center py-20">
                    <div
                        class="bg-slate-100 dark:bg-slate-800 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                        <i class="fa fa-book-open text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-700 dark:text-slate-300">কোন কোর্স পাওয়া যায়নি</h3>
                    <p class="text-slate-500 mt-2">অন্য কোন ক্যাটাগরি ট্রাই করুন।</p>
                    <a href="/" class="mt-6 inline-block text-primary-600 font-bold hover:underline">হোম পেজে ফিরে
                        যান</a>
                </div>
            @endif
        </div>
    </div>
@endsection
