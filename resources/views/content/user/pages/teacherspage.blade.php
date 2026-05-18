@extends('layouts.main')
<base href="/public">

@section('title', 'আমাদের অভিজ্ঞ শিক্ষক মন্ডলী | IT TECH BD')

@section('content')
    <div class="space-y-16">
        <!-- Section Header -->
        <div class="text-center space-y-4">
            <h2 class="text-4xl md:text-5xl font-black text-slate-800 dark:text-white tracking-tight uppercase italic">
                OUR EXPERIENCED <span class="text-primary-600">TEAM</span>
            </h2>
            <p class="text-slate-500 dark:text-slate-400 max-w-2xl mx-auto font-medium">
                আমাদের দক্ষ এবং অভিজ্ঞ মেন্টররা আপনাকে আইটি সেক্টরে সফল করতে প্রতিশ্রুতিবদ্ধ।
            </p>
            <div class="flex justify-center">
                <div class="w-24 h-1.5 bg-primary-600 rounded-full"></div>
            </div>
        </div>

        <!-- Team Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($members as $member)
                <div
                    class="group relative bg-white dark:bg-dark-card rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-2xl hover:shadow-primary-600/10 transition-all duration-500 border border-slate-100 dark:border-dark-border">
                    <!-- Team Image Container -->
                    <div class="relative h-[420px] overflow-hidden">
                        <img src="{{ asset('storage/' . $member->image) }}" alt="{{ $member->name }}"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" />

                        <!-- Overlay on Hover -->
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col justify-end p-8 text-center sm:text-left">
                            <h3 class="text-2xl font-bold text-white mb-1">
                                <a href="{{ $member->profile_link ?? '#' }}"
                                    class="hover:text-primary-500 transition-colors">
                                    {{ $member->name }}
                                </a>
                            </h3>
                            <span
                                class="text-primary-500 font-semibold mb-4 block tracking-wide">{{ $member->title }}</span>

                            <p class="text-slate-300 text-sm line-clamp-3 mb-6 font-['Hind_Siliguri']">
                                {{ $member->description }}
                            </p>

                            @if (!empty($member->facebook))
                                <div class="flex justify-center sm:justify-start">
                                    <a href="{{ $member->facebook }}" target="_blank"
                                        class="inline-flex items-center gap-2 px-6 py-2.5 bg-primary-600 text-white rounded-xl font-bold hover:bg-primary-700 transition-all active:scale-95 text-sm">
                                        <i class="fab fa-facebook-f"></i> Facebook
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- Bottom Info Bar (Visible by default) -->
                        <div
                            class="absolute bottom-0 left-0 right-0 p-6 bg-white/80 dark:bg-dark-card/90 backdrop-blur-md group-hover:translate-y-full transition-transform duration-500">
                            <h3 class="text-xl font-bold text-slate-800 dark:text-white truncate">{{ $member->name }}</h3>
                            <p class="text-primary-600 text-sm font-bold uppercase tracking-tighter">{{ $member->title }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination Section -->
        <div class="flex justify-center pt-8">
            <nav class="flex items-center gap-2">
                {{-- Previous --}}
                @if ($members->onFirstPage())
                    <span
                        class="w-12 h-12 flex items-center justify-center rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-400 cursor-not-allowed">
                        <i class="fa fa-angle-left"></i>
                    </span>
                @else
                    <a href="{{ $members->previousPageUrl() }}"
                        class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white dark:bg-dark-card text-slate-600 dark:text-slate-300 shadow-sm border border-slate-100 dark:border-dark-border hover:bg-primary-600 hover:text-white transition-all">
                        <i class="fa fa-angle-left"></i>
                    </a>
                @endif

                {{-- Page Numbers --}}
                @foreach ($members->getUrlRange(max(1, $members->currentPage() - 1), min($members->lastPage(), $members->currentPage() + 1)) as $page => $url)
                    <a href="{{ $url }}"
                        class="w-12 h-12 flex items-center justify-center rounded-2xl font-bold transition-all shadow-sm
                   {{ $page == $members->currentPage()
                       ? 'bg-primary-600 text-white shadow-lg shadow-primary-600/30'
                       : 'bg-white dark:bg-dark-card text-slate-600 dark:text-slate-300 border border-slate-100 dark:border-dark-border hover:border-primary-600' }}">
                        {{ $page }}
                    </a>
                @endforeach

                {{-- Next --}}
                @if ($members->hasMorePages())
                    <a href="{{ $members->nextPageUrl() }}"
                        class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white dark:bg-dark-card text-slate-600 dark:text-slate-300 shadow-sm border border-slate-100 dark:border-dark-border hover:bg-primary-600 hover:text-white transition-all">
                        <i class="fa fa-angle-right"></i>
                    </a>
                @else
                    <span
                        class="w-12 h-12 flex items-center justify-center rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-400 cursor-not-allowed">
                        <i class="fa fa-angle-right"></i>
                    </span>
                @endif
            </nav>
        </div>

        <!-- Instructor for Special Courses Section -->
        @foreach ($course_with_teachers as $course)
            @if ($course->teacher)
                <div
                    class="relative py-12 rounded-[3rem] bg-gradient-to-br from-slate-50 to-white dark:from-slate-900 dark:to-dark-card border border-slate-100 dark:border-dark-border overflow-hidden">
                    <!-- Background Decoration -->
                    <div class="absolute -top-24 -right-24 w-64 h-64 bg-primary-500/5 rounded-full blur-3xl"></div>

                    <div class="relative px-8">
                        <div class="flex flex-col md:flex-row items-center gap-12">
                            <!-- Instructor Image -->
                            <div class="relative shrink-0">
                                <div
                                    class="absolute inset-0 bg-primary-600 rounded-[2.5rem] rotate-6 group-hover:rotate-12 transition-transform">
                                </div>
                                <img src="{{ asset('storage/' . $course->teacher->image) }}"
                                    class="relative w-64 h-80 object-cover rounded-[2.5rem] shadow-2xl border-4 border-white dark:border-slate-800"
                                    alt="{{ $course->teacher->name }}">
                            </div>

                            <!-- Info Area -->
                            <div class="flex-1 text-center md:text-left space-y-6">
                                <div>
                                    <span
                                        class="px-4 py-1.5 bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-500 rounded-full text-xs font-black uppercase tracking-widest">Course
                                        Instructor</span>
                                    <h3 class="text-3xl md:text-4xl font-black text-slate-800 dark:text-white mt-4">
                                        {{ $course->name }} এর মেন্টর
                                    </h3>
                                </div>

                                <div class="space-y-2">
                                    <h4 class="text-2xl font-bold text-slate-700 dark:text-slate-200 leading-tight">
                                        {{ $course->teacher->name }}
                                    </h4>
                                    <p class="text-primary-600 font-bold italic">{{ $course->teacher->title }}</p>
                                </div>

                                @if ($course->teacher->facebook)
                                    <a href="{{ $course->teacher->facebook }}" target="_blank"
                                        class="inline-flex items-center gap-3 px-8 py-4 bg-slate-900 dark:bg-primary-600 text-white rounded-2xl font-bold hover:shadow-xl transition-all hover:-translate-y-1">
                                        <i class="fab fa-facebook"></i> কানেক্ট হোন মেন্টরের সাথে
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
@endsection
