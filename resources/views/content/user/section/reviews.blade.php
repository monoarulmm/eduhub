<!-- Success Stories Section Start -->
<section class="py-16 md:py-24 bg-slate-50 dark:bg-dark-body">
    <div class="container mx-auto px-4 max-w-7xl">

        <!-- Section Title -->
        <div class="text-center mb-12">
            <span
                class="inline-block bg-primary-600/10 text-primary-600 text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest mb-4">
                Success Stories
            </span>
            <h2 class="text-3xl md:text-4xl font-black text-slate-800 dark:text-white italic">
                শিক্ষার্থীদের সাফল্যগাথা
            </h2>
            <div class="mx-auto w-12 h-1 bg-primary-600 rounded-full mt-4 opacity-50"></div>
        </div>

        <!-- Review Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6 items-stretch">
            @foreach ($studentreviews as $studentreview)
                <div class="group flex">
                    <div
                        class="relative w-full bg-white dark:bg-dark-card rounded-[2rem] p-5 md:p-6 border border-slate-100 dark:border-dark-border shadow-sm transition-all duration-300 hover:-translate-y-2 hover:shadow-xl hover:shadow-primary-600/10 flex flex-column h-full">

                        <!-- Profile Image with Glow -->
                        <div class="relative mb-4 flex justify-center">
                            <div
                                class="absolute inset-0 bg-primary-600 blur-2xl opacity-0 group-hover:opacity-20 transition-opacity duration-500 rounded-full">
                            </div>
                            <div class="relative">
                                <img src="{{ $studentreview->image ? asset('storage/' . $studentreview->image) : asset('images/profile.jpg') }}"
                                    class="w-16 h-16 md:w-20 md:h-20 rounded-full object-cover border-2 border-primary-600/30 p-1 bg-white dark:bg-dark-card"
                                    alt="{{ $studentreview->name }}">

                                <!-- Quote Badge -->
                                <div
                                    class="absolute -bottom-1 -right-1 bg-primary-600 text-white w-6 h-6 rounded-full flex items-center justify-center text-[10px] shadow-lg">
                                    <i class="fa-solid fa-quote-right"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Name & Rating -->
                        <div class="text-center mb-4">
                            <h6 class="font-black text-slate-800 dark:text-slate-200 text-sm md:text-base line-clamp-1">
                                {{ $studentreview->name }}
                            </h6>
                            <div class="flex justify-center gap-0.5 mt-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="fa-solid fa-star text-[9px] md:text-[10px] text-amber-400"></i>
                                @endfor
                            </div>
                        </div>

                        <!-- Review Text -->
                        <div class="flex-grow flex flex-col justify-center text-center">
                            <div
                                class="text-slate-500 dark:text-slate-400 italic text-xs md:text-[13px] leading-relaxed font-medium content-text">
                                @php $text = $studentreview->title; @endphp

                                @if (strlen($text) > 60)
                                    <span class="visible-text">{{ Str::limit($text, 60) }}</span>
                                    <span class="hidden-text hidden">{{ $text }}</span>
                                    <button
                                        class="more-link text-primary-600 font-black block mt-2 mx-auto uppercase text-[10px] tracking-tighter hover:underline">
                                        Read More
                                    </button>
                                @else
                                    {{ $text }}
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if ($studentreviews->hasPages())
            <div class="mt-12 flex justify-center custom-tailwind-pagination">
                {{ $studentreviews->links() }}
            </div>
        @endif

    </div>
</section>

<script>
    document.querySelectorAll('.more-link').forEach(link => {
        link.addEventListener('click', function(e) {
            const container = this.closest('.content-text');
            const visibleText = container.querySelector('.visible-text');
            const hiddenText = container.querySelector('.hidden-text');

            if (hiddenText.classList.contains('hidden')) {
                hiddenText.classList.remove('hidden');
                visibleText.classList.add('hidden');
                this.textContent = 'Show Less';
            } else {
                hiddenText.classList.add('hidden');
                visibleText.classList.remove('hidden');
                this.textContent = 'Read More';
            }
        });
    });
</script>

<style>
    /* Pagination Styling for Tailwind */
    .custom-tailwind-pagination nav div div span,
    .custom-tailwind-pagination nav div div a {
        border-radius: 12px !important;
        margin: 0 3px;
        font-weight: 700;
    }

    .custom-tailwind-pagination .active span {
        background-color: #ea580c !important;
        /* primary-600 */
        border-color: #ea580c !important;
    }
</style>
