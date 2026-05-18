@extends('layouts.main')

@section('title', $course->name)

@section('content')

    <div class="bg-slate-50 dark:bg-slate-950 min-h-screen py-12 md:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Section Header -->
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-black text-slate-800 dark:text-white mb-4 tracking-tight">
                    {{ $course->name }} <span class="text-primary-600">শিক্ষার্থীবৃন্দ</span>
                </h2>
                <div class="h-1.5 w-20 bg-primary-600 mx-auto rounded-full mb-6"></div>
                <p class="text-slate-500 dark:text-slate-400 font-medium">
                    এই কোর্সে সফলভাবে এনরোল করা শিক্ষার্থীদের প্রোফাইল দেখে নিন।
                </p>
            </div>

            <!-- Student Grid -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                @foreach ($students as $student)
                    <div
                        class="group relative bg-white dark:bg-slate-900 rounded-3xl p-4 border border-slate-200 dark:border-slate-800 shadow-sm hover:shadow-xl hover:shadow-primary-500/10 transition-all duration-300">

                        <!-- Decorative Element -->
                        <div class="absolute top-0 right-0 p-2 opacity-10 group-hover:opacity-100 transition-opacity">
                            <i class="fa fa-graduation-cap text-primary-600 text-2xl"></i>
                        </div>

                        <!-- Student Image Container -->
                        <div class="relative mx-auto mb-4">
                            <div
                                class="w-24 h-24 md:w-32 md:h-32 mx-auto rounded-2xl overflow-hidden border-4 border-slate-50 dark:border-slate-800 shadow-inner group-hover:border-primary-500/20 transition-colors">
                                <img src="{{ asset($student->image ?? 'images/default-student.png') }}"
                                    alt="{{ $student->name }}"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            </div>

                            <!-- Batch Badge -->
                            <div
                                class="absolute -bottom-2 left-1/2 -translate-x-1/2 bg-primary-600 text-white text-[10px] font-bold px-3 py-1 rounded-full shadow-lg whitespace-nowrap">
                                {{ $student->batch->name ?? 'N/A' }}
                            </div>
                        </div>

                        <!-- Student Info -->
                        <div class="text-center mt-4">
                            <h5 class="text-base font-bold text-slate-800 dark:text-white truncate group-hover:text-primary-600 transition-colors"
                                title="{{ $student->name }}">
                                {{ $student->name }}
                            </h5>

                            <div class="flex items-center justify-center gap-1.5 mt-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                <span
                                    class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Enrolled Student
                                </span>
                            </div>
                        </div>

                        <!-- Profile Button (Optional) -->
                        <div
                            class="mt-4 opacity-0 group-hover:opacity-100 transition-all transform translate-y-2 group-hover:translate-y-0">
                            <button
                                class="w-full py-2 bg-slate-100 dark:bg-slate-800 hover:bg-primary-600 hover:text-white text-slate-600 dark:text-slate-300 text-xs font-bold rounded-xl transition-all">
                                View Profile
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- No Students State -->
            @if ($students->isEmpty())
                <div
                    class="text-center py-20 bg-white dark:bg-slate-900 rounded-[2rem] border-2 border-dashed border-slate-200 dark:border-slate-800">
                    <div
                        class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-50 dark:bg-slate-800 text-slate-400 mb-4">
                        <i class="fa fa-users text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-700 dark:text-slate-300">এখনও কেউ এনরোল করেনি</h3>
                    <p class="text-slate-500 dark:text-slate-400 mt-1 italic">খুব শীঘ্রই এখানে শিক্ষার্থীদের তালিকা দেখা
                        যাবে।</p>
                </div>
            @endif
        </div>
    </div>
@endsection
