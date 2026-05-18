<!-- ============================= -->
<!--       OUR BATCHES SECTION     -->
<!-- ============================= -->
<section id="batch" class="py-16 bg-slate-50 dark:bg-dark-body">
    <div class="container mx-auto px-4 max-w-7xl">

        <!-- Section Title -->
        <div class="text-center mb-12">
            <span class="text-orange-600 font-black tracking-widest uppercase text-xs">Our Batches</span>
            <h2 class="text-3xl md:text-4xl font-black text-slate-800 dark:text-white mt-2 italic">Purchase Your Desired
                Course</h2>
            <div class="mt-4 mx-auto w-20 h-1.5 bg-orange-600 rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ($batches as $batch)
                @php
                    $batchImage = $batch->image ? asset('storage/' . $batch->image) : asset('images/default.png');
                    $price = $batch->price ?? 0;
                    $offerPrice = $batch->offer_price ?? null;
                    $discount = $offerPrice && $price > 0 ? round((($price - $offerPrice) / $price) * 100) : 0;
                    $filled = $batch->students_count ?? 0;
                    $max = $batch->max_students ?? 0;
                    $available = max($max - $filled, 0);
                @endphp

                <!-- Batch Card -->
                <div
                    class="group bg-white dark:bg-dark-card rounded-[2.5rem] border border-slate-100 dark:border-dark-border overflow-hidden shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 flex flex-col h-full">

                    <!-- Image Area -->
                    <div class="relative overflow-hidden aspect-[16/10]">
                        <a href="{{ route('batch.students', $batch->id) }}" class="block h-full">
                            <img src="{{ $batchImage }}" alt="{{ e($batch->name) }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        </a>

                        <!-- Discount Badge -->
                        @if ($offerPrice)
                            <div
                                class="absolute top-4 right-4 bg-red-600 text-white text-[10px] font-black px-3 py-1.5 rounded-xl shadow-lg uppercase tracking-wider animate-pulse">
                                {{ $discount }}% OFF
                            </div>
                        @endif

                        <!-- Category/Course Badge -->
                        @if ($batch->course)
                            <div class="absolute bottom-4 left-4">
                                <span
                                    class="bg-white/90 backdrop-blur-md text-slate-800 text-[10px] font-bold px-3 py-1 rounded-lg">
                                    {{ $batch->course->name }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- Content Area -->
                    <div class="p-6 flex-grow flex flex-col">
                        <h4 class="text-xl font-black text-slate-800 dark:text-slate-100 mb-3 leading-tight italic">
                            <a href="{{ route('batch.students', $batch->id) }}"
                                class="hover:text-orange-600 transition-colors">
                                {{ $batch->name }}
                            </a>
                        </h4>

                        <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed mb-6 line-clamp-2">
                            {{ Str::limit(strip_tags($batch->description), 100) }}
                        </p>

                        <!-- Price Section -->
                        <div class="mt-auto flex items-center gap-3 mb-6">
                            @if ($offerPrice)
                                <span
                                    class="text-2xl font-black text-orange-600 italic">৳{{ number_format($offerPrice) }}</span>
                                <span
                                    class="text-sm text-slate-400 line-through font-bold">৳{{ number_format($price) }}</span>
                            @else
                                <span
                                    class="text-2xl font-black text-slate-800 dark:text-white italic">৳{{ number_format($price) }}</span>
                            @endif
                        </div>

                        <!-- Info Footer Inside Card -->
                        <div
                            class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-800/50 rounded-2xl mb-6">
                            <div class="flex flex-col">
                                <span class="text-[10px] uppercase font-bold text-slate-400">Seats Filled</span>
                                <span class="text-sm font-black text-slate-700 dark:text-slate-200">{{ $filled }}
                                    / {{ $max }}</span>
                            </div>
                            <div class="h-8 w-[1px] bg-slate-200 dark:bg-slate-700"></div>
                            <div class="flex flex-col text-right">
                                <span class="text-[10px] uppercase font-bold text-slate-400">Status</span>
                                <span
                                    class="text-sm font-black {{ $available > 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $available > 0 ? $available . ' Available' : 'Full' }}
                                </span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="grid grid-cols-2 gap-3">
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="batch_id" value="{{ $batch->id }}">
                                <input type="hidden" name="type" value="course">
                                <button type="submit"
                                    class="w-full flex items-center justify-center gap-2 bg-orange-600 hover:bg-orange-700 text-white font-black py-3 rounded-xl transition-all active:scale-95 text-xs uppercase tracking-widest shadow-lg shadow-orange-600/20">
                                    <i class="fas fa-shopping-basket"></i> Buy
                                </button>
                            </form>

                            <a href="{{ route('batch.students', $batch->id) }}"
                                class="flex items-center justify-center gap-2 border-2 border-slate-200 dark:border-slate-700 hover:border-orange-600 dark:hover:border-orange-600 text-slate-700 dark:text-slate-300 hover:text-orange-600 font-black py-3 rounded-xl transition-all text-xs uppercase tracking-widest">
                                <i class="fas fa-users"></i> Students
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-20">
                    <div class="text-6xl mb-4">📭</div>
                    <p class="text-slate-500 dark:text-slate-400 font-bold uppercase tracking-widest">No batches
                        available at the moment.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if ($batches->hasPages())
            <div class="mt-16 flex justify-center">
                <div
                    class="bg-white dark:bg-dark-card p-2 rounded-2xl shadow-sm border border-slate-100 dark:border-dark-border">
                    {{ $batches->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
</section>
