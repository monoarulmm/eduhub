@extends('layouts.main')

@section('title', $course->name . ' | IT TECH BD')

@section('content')
    <div class="relative">
        {{-- Breadcrumb --}}
        <nav class="flex mb-8 text-sm font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2">
                <li><a href="/" class="hover:text-primary-600 transition-colors">হোম</a></li>
                <li><i class="fas fa-chevron-right text-[10px] mx-2"></i></li>
                <li><a href="#" class="hover:text-primary-600 transition-colors">কোর্সসমূহ</a></li>
                <li><i class="fas fa-chevron-right text-[10px] mx-2"></i></li>
                <li class="text-slate-900 dark:text-white font-semibold">{{ $course->name }}</li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Left Side: Main Content -->
            <div class="lg:col-span-8 space-y-8">
                {{-- Course Video/Thumbnail Preview --}}
                <div
                    class="relative aspect-video rounded-[2rem] overflow-hidden shadow-2xl border-4 border-white dark:border-dark-border group">
                    <img src="{{ asset('storage/' . ($course->image ?? 'default.png')) }}"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                        alt="{{ $course->name }}">
                    <div class="absolute inset-0 bg-black/20 flex items-center justify-center">
                        <button
                            class="w-20 h-20 bg-primary-600 text-white rounded-full flex items-center justify-center pl-1 shadow-2xl hover:scale-110 transition-transform">
                            <i class="fas fa-play text-2xl"></i>
                        </button>
                    </div>
                </div>

                {{-- Course Header Info --}}
                <div class="space-y-4">
                    <div class="flex flex-wrap gap-2">
                        <span
                            class="px-4 py-1 bg-primary-500/10 text-primary-600 text-xs font-bold rounded-full uppercase tracking-wider">
                            {{ $course->category ?? 'IT & Software' }}
                        </span>
                        <span
                            class="px-4 py-1 bg-green-500/10 text-green-600 text-xs font-bold rounded-full uppercase tracking-wider">
                            Best Seller
                        </span>
                    </div>
                    <h1 class="text-3xl md:text-4xl font-black text-slate-900 dark:text-white leading-tight">
                        {{ $course->name }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-6 pt-2">
                        @if ($course->member)
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('storage/' . $course->member->image) }}"
                                    class="w-12 h-12 rounded-2xl object-cover border-2 border-primary-500">
                                <div>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">ইন্সট্রাক্টর</p>
                                    <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $course->member->name }}
                                    </p>
                                </div>
                            </div>
                        @endif
                        <div class="flex items-center gap-2">
                            <div class="flex text-amber-400 text-sm">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i
                                        class="fas fa-star {{ $i <= ($course->rating ?? 5) ? '' : 'text-slate-300 dark:text-slate-700' }}"></i>
                                @endfor
                            </div>
                            <span class="text-sm font-bold">({{ $course->reviews_count ?? 0 }} রিভিউ)</span>
                        </div>
                    </div>
                </div>

                {{-- Tabs Section --}}
                <div x-data="{ tab: 'about' }"
                    class="bg-white dark:bg-dark-card rounded-[2rem] p-6 md:p-8 shadow-sm border border-slate-100 dark:border-dark-border">
                    <div
                        class="flex items-center space-x-4 md:space-x-8 border-b dark:border-dark-border mb-8 overflow-x-auto no-scrollbar">
                        <button @click="tab = 'about'"
                            :class="tab === 'about' ? 'text-primary-600 border-primary-600' :
                                'text-slate-500 border-transparent'"
                            class="pb-4 text-sm md:text-base font-bold border-b-2 transition-all whitespace-nowrap">কোর্স
                            ওভারভিউ</button>
                        <button @click="tab = 'curriculum'"
                            :class="tab === 'curriculum' ? 'text-primary-600 border-primary-600' :
                                'text-slate-500 border-transparent'"
                            class="pb-4 text-sm md:text-base font-bold border-b-2 transition-all whitespace-nowrap">কারিকুলাম</button>
                        <button @click="tab = 'instructor'"
                            :class="tab === 'instructor' ? 'text-primary-600 border-primary-600' :
                                'text-slate-500 border-transparent'"
                            class="pb-4 text-sm md:text-base font-bold border-b-2 transition-all whitespace-nowrap">ইন্সট্রাক্টর
                            প্রোফাইল</button>
                    </div>

                    <div x-show="tab === 'about'" x-cloak
                        class="prose dark:prose-invert max-w-none text-slate-600 dark:text-slate-400">
                        {!! $course->description !!}
                    </div>

                    <div x-show="tab === 'curriculum'" x-cloak class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="p-4 bg-slate-50 dark:bg-slate-800/50 rounded-2xl flex items-center gap-4">
                                <div
                                    class="w-10 h-10 rounded-xl bg-primary-600/10 text-primary-600 flex items-center justify-center">
                                    <i class="fas fa-video"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-500">লাইভ ক্লাস</p>
                                    <p class="font-bold">{{ $course->class }} টি</p>
                                </div>
                            </div>
                            <div class="p-4 bg-slate-50 dark:bg-slate-800/50 rounded-2xl flex items-center gap-4">
                                <div
                                    class="w-10 h-10 rounded-xl bg-blue-600/10 text-blue-600 flex items-center justify-center">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-500">প্র্যাকটিস শিট</p>
                                    <p class="font-bold">{{ $course->practice_sheet }} টি</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div x-show="tab === 'instructor'" x-cloak>
                        @if ($course->member)
                            <div class="flex flex-col md:flex-row gap-6">
                                <img src="{{ asset('storage/' . $course->member->image) }}"
                                    class="w-32 h-32 rounded-3xl object-cover shadow-lg">
                                <div>
                                    <h4 class="text-xl font-black text-slate-900 dark:text-white mb-1">
                                        {{ $course->member->name }}</h4>
                                    <p class="text-primary-600 font-medium mb-4 text-sm">{{ $course->member->title }}</p>
                                    <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed">
                                        {{ $course->member->description }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Available Batches --}}
                <div class="space-y-6">
                    <h3 class="text-2xl font-black text-slate-900 dark:text-white">ভর্তি চলছে এমন ব্যাচসমূহ</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @forelse($batches->where('course_id', $course->id) as $batch)
                            <div
                                class="group bg-white dark:bg-dark-card rounded-[2.5rem] p-6 shadow-sm border border-slate-100 dark:border-dark-border hover:border-primary-500 transition-all hover:shadow-xl">
                                <div class="flex justify-between items-start mb-4">
                                    <div
                                        class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-2xl group-hover:bg-primary-600 group-hover:text-white transition-colors">
                                        🚀
                                    </div>
                                    <span
                                        class="px-3 py-1 bg-green-100 text-green-600 text-[10px] font-black rounded-full uppercase">Active</span>
                                </div>
                                <h4 class="text-lg font-black text-slate-900 dark:text-white mb-2">{{ $batch->name }}</h4>
                                <div class="space-y-2 mb-6">
                                    <p class="text-sm text-slate-500 flex items-center gap-2"><i
                                            class="far fa-calendar-alt text-primary-600"></i> শুরু:
                                        {{ $batch->start_date }}</p>
                                    <p class="text-sm text-slate-500 flex items-center gap-2"><i
                                            class="far fa-clock text-primary-600"></i> সময়: {{ $batch->time }}</p>
                                </div>
                                <div class="flex items-center justify-between pt-4 border-t dark:border-dark-border">
                                    <div>
                                        <p class="text-[10px] text-slate-400 uppercase font-bold tracking-widest">কোর্স ফি
                                        </p>
                                        <p class="text-xl font-black text-primary-600">
                                            ৳{{ number_format($batch->offer_price ?? $batch->price) }}</p>
                                    </div>
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="batch_id" value="{{ $batch->id }}">
                                        <button
                                            class="px-6 py-3 bg-slate-900 dark:bg-primary-600 text-white text-sm font-bold rounded-xl hover:bg-primary-700 transition-all shadow-lg active:scale-95">
                                            কার্টে যুক্ত করুন
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div
                                class="col-span-full p-8 text-center bg-slate-100 dark:bg-slate-800/50 rounded-3xl border-2 border-dashed border-slate-300 dark:border-slate-700 text-slate-500">
                                আপাতত কোনো ব্যাচ এভেইলেবল নেই।
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Right Side: Sidebar -->
            <div class="lg:col-span-4 space-y-6">
                {{-- Sticky Stats Card --}}
                <div class="sticky top-28 space-y-6">
                    <div
                        class="bg-white dark:bg-dark-card rounded-[2.5rem] p-8 shadow-xl border border-slate-100 dark:border-dark-border">
                        <div class="text-center mb-8">
                            <p class="text-slate-500 dark:text-slate-400 text-sm mb-1">কোর্স ফি শুরু মাত্র</p>
                            <h2 class="text-4xl font-black text-slate-900 dark:text-white italic">
                                ৳{{ number_format($course->price) }}</h2>
                        </div>

                        <div class="space-y-4 mb-8">
                            <div
                                class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/50 text-sm">
                                <span class="text-slate-500 dark:text-slate-400 font-medium">লেভেল:</span>
                                <span class="font-bold text-slate-900 dark:text-white">Advanced</span>
                            </div>
                            <div
                                class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/50 text-sm">
                                <span class="text-slate-500 dark:text-slate-400 font-medium">ভাষা:</span>
                                <span class="font-bold text-slate-900 dark:text-white">বাংলা</span>
                            </div>
                            <div
                                class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/50 text-sm">
                                <span class="text-slate-500 dark:text-slate-400 font-medium">এক্সেস:</span>
                                <span class="font-bold text-slate-900 dark:text-white">আজীবন</span>
                            </div>
                        </div>

                        <button
                            class="w-full py-5 bg-primary-600 text-white rounded-2xl font-black shadow-lg shadow-primary-600/30 hover:bg-primary-700 hover:-translate-y-1 transition-all flex items-center justify-center gap-3">
                            <i class="fas fa-bolt"></i> সরাসরি ভর্তি হোন
                        </button>

                        <p class="text-[10px] text-center text-slate-400 mt-4 font-bold uppercase tracking-tighter">৭ দিনের
                            মানিব্যাক গ্যারান্টি</p>
                    </div>

                    {{-- Categories Card --}}
                    <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white">
                        <h4 class="text-xl font-black mb-6">জনপ্রিয় ক্যাটাগরি</h4>
                        <div class="space-y-3">
                            @foreach ($categories as $category)
                                <a href="{{ route('category.show', $category->id) }}"
                                    class="flex items-center justify-between p-4 bg-white/5 rounded-2xl hover:bg-white/10 transition-colors group">
                                    <span
                                        class="font-bold group-hover:text-primary-500 transition-colors">{{ $category->name }}</span>
                                    <i class="fas fa-arrow-right text-xs opacity-50"></i>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // ডার্ক মোড সাপোর্ট করার জন্য কন্টেন্ট এর ভেতরের ইমেজ রি-সাইজ বা অন্যান্য স্ক্রিপ্ট এখানে দিতে পারেন
    </script>
@endsection
