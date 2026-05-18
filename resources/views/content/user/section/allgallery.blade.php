<!-- ========================= FACEBOOK GALLERY SECTION START ========================= -->
<section id="rs-instagram" class="py-16 bg-emerald-900 relative overflow-hidden">
    <!-- Decorative Background Circles -->
    <div
        class="absolute top-0 -left-10 w-64 h-64 bg-emerald-800 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse">
    </div>
    <div
        class="absolute bottom-0 -right-10 w-64 h-64 bg-green-700 rounded-full mix-blend-multiply filter blur-3xl opacity-30">
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <!-- Section Header -->
        <div class="text-center mb-12">
            <div
                class="inline-flex items-center gap-2 bg-emerald-800/50 border border-emerald-500/30 px-4 py-2 rounded-full mb-4">
                <i class="fa fa-facebook-official text-blue-400"></i>
                <span class="text-emerald-300 text-sm font-bold uppercase tracking-widest">Connect with us</span>
            </div>
            <h2 class="text-4xl font-extrabold text-white mb-2">Our Facebook Gallery</h2>
            <p class="text-emerald-100/80 max-w-xl mx-auto">
                <a href="{{ $page->facebook }}" target="_blank"
                    class="hover:text-emerald-400 transition-colors duration-300 flex items-center justify-center gap-2">
                    Follow us on Facebook <i class="fa fa-external-link text-xs"></i>
                </a>
            </p>
        </div>

        <!-- First Carousel (Row 1) -->
        <div class="owl-carousel rs-carousel mb-6" data-loop="true" data-items="4" data-margin="20" data-autoplay="true"
            data-autoplay-timeout="4000" data-smart-speed="1500" data-dots="false" data-nav="false"
            data-mobile-device="2" data-ipad-device="3" data-md-device="4">

            @foreach ($galleries as $gallery)
                <div
                    class="group relative overflow-hidden rounded-2xl border-2 border-emerald-700/50 hover:border-emerald-400 transition-all duration-500">
                    <a href="{{ $gallery->link ?? '#' }}" target="_blank" class="block">
                        <img src="{{ asset('storage/' . $gallery->image) }}" alt="Gallery Image"
                            class="w-full h-52 md:h-64 object-cover transform group-hover:scale-110 transition-transform duration-700">

                        <!-- Overlay on Hover -->
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-emerald-950/90 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <span class="text-white text-sm font-medium"><i class="fa fa-search-plus me-2"></i> View
                                Post</span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        <!-- Second Carousel (Row 2 - Reverse/Slower Speed) -->
        <div class="owl-carousel rs-carousel" data-loop="true" data-items="4" data-margin="20" data-autoplay="true"
            data-autoplay-timeout="6000" data-smart-speed="2000" data-dots="false" data-nav="false"
            data-mobile-device="2" data-ipad-device="3" data-md-device="4">

            @foreach ($galleries->reverse() as $gallery)
                <div
                    class="group relative overflow-hidden rounded-2xl border-2 border-emerald-700/50 hover:border-emerald-400 transition-all duration-500">
                    <a href="{{ $gallery->link ?? '#' }}" target="_blank" class="block">
                        <img src="{{ asset('storage/' . $gallery->image) }}" alt="Gallery Image"
                            class="w-full h-52 md:h-64 object-cover transform group-hover:scale-110 transition-transform duration-700">

                        <div
                            class="absolute inset-0 bg-gradient-to-t from-emerald-950/90 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <span class="text-white text-sm font-medium"><i class="fa fa-facebook me-2"></i> Facebook
                                Feed</span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
<!-- ========================= FACEBOOK GALLERY SECTION END ========================= -->
