@extends('layouts.main')
@section('title', 'Student Review')

@section('content')

    <div class="bg-slate-50 dark:bg-dark-body min-h-screen py-12 md:py-20">
        <div class="container mx-auto px-4">
            <div class="max-w-2xl mx-auto">

                {{-- Success Message --}}
                @if (session('success'))
                    <div
                        class="mb-8 p-4 bg-emerald-50 dark:bg-emerald-900/20 border-l-4 border-emerald-500 rounded-2xl flex items-center justify-between shadow-sm animate-bounce">
                        <div class="flex items-center gap-3 text-emerald-700 dark:text-emerald-400 font-bold">
                            <i class="fas fa-check-circle"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button class="text-emerald-500 hover:text-emerald-700" onclick="this.parentElement.remove()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                {{-- Main Card --}}
                <div
                    class="bg-white dark:bg-dark-card rounded-[2.5rem] shadow-2xl shadow-slate-200 dark:shadow-none border border-slate-100 dark:border-dark-border overflow-hidden">

                    {{-- Header --}}
                    <div class="bg-gradient-to-r from-primary-600 to-indigo-600 p-8 text-center">
                        <div
                            class="inline-flex items-center justify-center w-16 h-16 bg-white/20 rounded-2xl mb-4 backdrop-blur-md">
                            <span class="text-3xl">🎓</span>
                        </div>
                        <h2 class="text-2xl md:text-3xl font-black text-white uppercase tracking-tight italic">
                            Student Success Review
                        </h2>
                        <p class="text-white/70 text-sm mt-2 font-medium tracking-widest uppercase">Share your journey with
                            us</p>
                    </div>

                    {{-- Form Body --}}
                    <div class="p-8 md:p-12">
                        <form action="{{ route('studentreviews.store') }}" method="POST" enctype="multipart/form-data"
                            class="space-y-6">
                            @csrf

                            {{-- Name Field --}}
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase ml-2 tracking-[0.2em]">Your
                                    Full Name *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-slate-400"></i>
                                    </div>
                                    <input type="text" name="name" required
                                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-2xl pl-12 pr-4 py-4 text-slate-800 dark:text-white font-bold focus:ring-4 focus:ring-primary-600/10 focus:border-primary-600 outline-none transition-all"
                                        placeholder="Enter your name">
                                </div>
                            </div>

                            {{-- Course Select --}}
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase ml-2 tracking-[0.2em]">Select
                                    Your Course *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                        <i class="fas fa-graduation-cap text-slate-400"></i>
                                    </div>
                                    <select name="course" required
                                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-2xl pl-12 pr-4 py-4 text-slate-800 dark:text-white font-bold focus:ring-4 focus:ring-primary-600/10 focus:border-primary-600 outline-none transition-all appearance-none cursor-pointer">
                                        <option value="">Choose your course</option>
                                        @foreach ($courses as $course)
                                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                        <i class="fas fa-chevron-down text-slate-400 text-xs"></i>
                                    </div>
                                </div>
                            </div>

                            {{-- Success Story / Description --}}
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase ml-2 tracking-[0.2em]">Your
                                    Success Story *</label>
                                <textarea name="title" rows="5" required
                                    class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-[2rem] px-6 py-4 text-slate-800 dark:text-white font-bold focus:ring-4 focus:ring-primary-600/10 focus:border-primary-600 outline-none transition-all"
                                    placeholder="Write your success story here..."></textarea>
                            </div>

                            {{-- Photo Upload --}}
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase ml-2 tracking-[0.2em]">Upload
                                    Your Photo (Optional)</label>
                                <div class="relative group">
                                    <input type="file" name="image"
                                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                    <div
                                        class="w-full bg-slate-50 dark:bg-slate-900 border-2 border-dashed border-slate-200 dark:border-dark-border rounded-2xl px-6 py-8 text-center group-hover:border-primary-500 transition-colors">
                                        <i
                                            class="fas fa-cloud-upload-alt text-3xl text-slate-300 group-hover:text-primary-500 transition-colors mb-2"></i>
                                        <p class="text-sm font-bold text-slate-500 dark:text-slate-400">Click to upload or
                                            drag & drop</p>
                                        <p class="text-[10px] text-slate-400 uppercase mt-1">PNG, JPG or JPEG (Max 2MB)</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Submit Button --}}
                            <div class="pt-4">
                                <button type="submit"
                                    class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-black py-5 rounded-2xl shadow-xl shadow-emerald-500/20 transition-all active:scale-95 flex items-center justify-center gap-3 uppercase tracking-[0.2em] text-sm">
                                    <i class="fas fa-paper-plane"></i>
                                    <span>Submit My Review</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Footer Disclaimer --}}
                <div class="text-center mt-8 space-y-2 px-6">
                    <div class="inline-flex items-center gap-2 bg-slate-100 dark:bg-slate-900 px-4 py-2 rounded-full">
                        <i class="fas fa-info-circle text-primary-500 text-xs"></i>
                        <p
                            class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest leading-relaxed">
                            Your review will be published after admin approval
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
