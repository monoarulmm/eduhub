<!-- Alpine.js CDN (Jodi layouts-e na thake tabe ekhane add korun) -->
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<!-- Products Start -->
<div id="rs-our-products" class="py-16 md:py-24 bg-slate-50 dark:bg-dark-body relative">
    <div class="container mx-auto px-4 max-w-7xl">

        <!-- SUCCESS MESSAGE ALERT -->
        @if (session('success'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show"
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4"
                x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-4"
                class="fixed bottom-10 right-5 md:right-10 z-[9999] bg-emerald-600 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-4 border-2 border-white/20 backdrop-blur-md">
                <div class="bg-white/20 p-2 rounded-full">
                    <i class="fas fa-check text-lg"></i>
                </div>
                <div>
                    <p class="font-black text-sm uppercase tracking-wider">Success!</p>
                    <p class="text-xs opacity-90">{{ session('success') }}</p>
                </div>
                <button @click="show = false" class="ml-4 opacity-50 hover:opacity-100">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        <!-- Section Title -->
        <div class="text-center mb-12">
            <span class="text-primary-600 font-black tracking-widest uppercase text-xs">Our Products</span>
            <h2 class="text-3xl md:text-4xl font-black text-slate-800 dark:text-white mt-2 mb-4 italic">
                Explore Our Collection
            </h2>
            <div class="mx-auto w-16 h-1 bg-primary-600 rounded-full"></div>
        </div>

        <!-- Carousel Wrapper -->
        <div class="rs-carousel owl-carousel" data-loop="true" data-items="3" data-margin="25" data-autoplay="false"
            data-smart-speed="800" data-dots="true" data-nav="true" data-mobile-device="1" data-ipad-device="2"
            data-md-device="4">

            @foreach ($products as $product)
                <div
                    class="group bg-white dark:bg-dark-card rounded-[2rem] shadow-sm border border-slate-100 dark:border-dark-border overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-xl mx-auto max-w-[300px]">

                    <!-- Image Section -->
                    <div class="relative aspect-square overflow-hidden bg-slate-50 dark:bg-slate-900/50 p-6">
                        <a href="{{ route('products.show', $product->id) }}" class="block w-full h-full">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}"
                                    class="w-full h-full object-contain mix-blend-multiply dark:mix-blend-normal group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div
                                    class="flex items-center justify-center h-full bg-slate-100 dark:bg-slate-800 rounded-2xl">
                                    <span class="text-slate-400 font-bold text-xs">No Image</span>
                                </div>
                            @endif
                        </a>
                        <div
                            class="absolute top-4 left-4 bg-white/90 dark:bg-dark-card/90 backdrop-blur-sm text-[10px] font-black px-3 py-1 rounded-full text-slate-800 dark:text-white shadow-sm uppercase">
                            New Arrival
                        </div>
                    </div>

                    <!-- Content Section -->
                    <div class="p-6 text-center">
                        <h5 class="mb-2">
                            <a href="{{ route('products.show', $product->id) }}"
                                class="text-slate-800 dark:text-slate-200 font-bold text-lg hover:text-primary-600 transition-colors line-clamp-1">
                                {{ Str::limit($product->title, 35) }}
                            </a>
                        </h5>

                        <div class="text-primary-600 font-black text-xl mb-6">
                            ৳{{ number_format($product->price, 2) }}
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col gap-3">
                            <form action="{{ route('cart.add') }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                <!-- Hidden Fields are CRITICAL -->
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="type" value="product">

                                @if (in_array($product->type, ['book', 'shoe']))
                                    <input type="number" name="quantity" value="1" min="1"
                                        class="w-14 py-2 bg-slate-100 dark:bg-slate-800 border-none rounded-xl text-center font-bold text-slate-800 dark:text-white focus:ring-2 focus:ring-primary-600 text-sm transition-all">
                                @else
                                    <input type="hidden" name="quantity" value="1">
                                @endif

                                <button type="submit"
                                    class="flex-1 bg-primary-600 hover:bg-primary-700 text-white font-black py-2.5 px-4 rounded-xl shadow-lg transition-all active:scale-95 flex items-center justify-center gap-2 text-sm uppercase tracking-tighter">
                                    <i class="fas fa-cart-plus"></i>
                                    <span>Add To Cart</span>
                                </button>
                            </form>

                            <a href="{{ route('products.show', $product->id) }}"
                                class="w-full bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 font-bold py-2.5 rounded-xl transition-all flex items-center justify-center gap-2 text-[10px] uppercase tracking-widest">
                                <i class="fas fa-eye"></i> View Details
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
