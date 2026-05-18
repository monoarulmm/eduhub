@extends('layouts.main')

@section('title', $batch->name . ' - Students')

@section('content')
    <section id="rs-students" class="py-16 md:py-24 bg-slate-50 dark:bg-dark-body">
        <div class="container mx-auto px-4 max-w-7xl">

            <!-- Section Header -->
            <div class="text-center mb-16">
                <span class="text-orange-600 font-black tracking-widest uppercase text-xs">Enrolled Members</span>
                <h2 class="text-3xl md:text-4xl font-black text-slate-800 dark:text-white mt-2 italic">
                    Students in <span class="text-orange-600">{{ $batch->name }}</span>
                </h2>
                <p class="text-slate-500 dark:text-slate-400 mt-3 font-medium">Meet the brilliant minds learning together in
                    this batch</p>
                <div class="mt-4 mx-auto w-20 h-1.5 bg-orange-600 rounded-full opacity-50"></div>
            </div>

            <!-- Students Grid -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6 md:gap-8">
                @forelse ($students as $student)
                    <div class="group">
                        <div
                            class="relative bg-white dark:bg-dark-card rounded-[2rem] p-5 border border-slate-100 dark:border-dark-border shadow-sm transition-all duration-500 hover:-translate-y-2 hover:shadow-xl hover:shadow-orange-600/10 flex flex-col items-center">

                            <!-- Decorative Element -->
                            <div
                                class="absolute top-4 right-4 w-2 h-2 bg-orange-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                            </div>

                            <!-- Student Image -->
                            <div class="relative mb-4">
                                <div
                                    class="w-24 h-32 md:w-28 md:h-36 overflow-hidden rounded-2xl border-2 border-slate-50 dark:border-slate-800 shadow-inner group-hover:border-orange-600/30 transition-colors duration-500">
                                    <img src="{{ asset($student->image ?? 'images/user_avatar.png') }}"
                                        alt="{{ $student->name }}"
                                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                </div>

                                <!-- Small Batch Icon -->
                                <div
                                    class="absolute -bottom-2 -right-2 bg-orange-600 text-white w-7 h-7 rounded-lg flex items-center justify-center shadow-lg transform group-hover:rotate-12 transition-transform">
                                    <i class="fas fa-graduation-cap text-[10px]"></i>
                                </div>
                            </div>

                            <!-- Student Info -->
                            <div class="text-center w-full">
                                <h5
                                    class="text-sm md:text-base font-black text-slate-800 dark:text-slate-100 italic line-clamp-1 group-hover:text-orange-600 transition-colors">
                                    {{ $student->name }}
                                </h5>
                                <div class="flex items-center justify-center gap-1.5 mt-1">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                    <span
                                        class="text-[10px] md:text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-tighter truncate">
                                        {{ $student->course->name ?? 'N/A' }}
                                    </span>
                                </div>
                            </div>

                            <!-- View Profile / Action (Optional) -->
                            <div
                                class="mt-4 pt-4 border-t border-slate-50 dark:border-slate-800 w-full opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                <span
                                    class="text-[10px] font-black text-orange-600 uppercase tracking-widest block text-center">Verified
                                    Student</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div
                        class="col-span-full text-center py-20 bg-white dark:bg-dark-card rounded-[3rem] border border-dashed border-slate-200 dark:border-dark-border">
                        <div class="text-5xl mb-4">👥</div>
                        <h3 class="text-slate-400 font-bold uppercase tracking-widest text-sm">No students found in this
                            batch</h3>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <style>
        /* অতিরিক্ত সুন্দর দেখানোর জন্য লাইন ক্ল্যাম্প */
        .line-clamp-1 {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endsection
