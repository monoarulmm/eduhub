@php
    use Carbon\Carbon;
    $activeOffers = $offers->filter(function ($offer) {
        $duration = (int) ($offer->duration_days ?? 0);
        $endDate = Carbon::parse($offer->created_at)->addDays($duration);
        return now()->lt($endDate);
    });
@endphp

@if ($activeOffers->isNotEmpty())
    <section id="offer-section" class="py-16 md:py-24 bg-slate-50 dark:bg-dark-body overflow-hidden">
        <div class="container mx-auto px-4 max-w-7xl">

            <!-- Section Header -->
            <div class="text-center mb-12">
                <span
                    class="bg-primary-600/10 text-primary-600 text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest mb-4 inline-block">
                    Exclusive Deals
                </span>
                <h2 class="text-3xl md:text-4xl font-black text-slate-800 dark:text-white italic">
                    🎉 Limited Time Offers
                </h2>
                <p class="text-slate-500 dark:text-slate-400 mt-3 font-medium">Grab your special discount before it
                    expires!</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                @foreach ($activeOffers as $offer)
                    @php
                        $offerEndTime = Carbon::parse($offer->created_at)->addDays($offer->duration_days ?? 0);
                    @endphp

                    <!-- Countdown & Info Column -->
                    <div class="lg:col-span-7 flex">
                        <div
                            class="w-full bg-white dark:bg-dark-card p-6 md:p-8 rounded-[2.5rem] border border-slate-100 dark:border-dark-border shadow-sm flex flex-col items-center text-center">

                            @if ($offer->image)
                                <div class="relative w-full mb-6 group">
                                    <div
                                        class="absolute inset-0 bg-primary-600 blur-3xl opacity-10 group-hover:opacity-20 transition-opacity">
                                    </div>
                                    <img src="{{ asset('storage/' . $offer->image) }}"
                                        alt="{{ $offer->title ?? 'Offer Image' }}"
                                        class="relative w-full h-64 md:h-80 object-cover rounded-[2rem] shadow-lg">
                                </div>
                            @endif

                            <h4 class="text-2xl font-black text-slate-800 dark:text-slate-200 mb-3 italic">
                                {{ $offer->title ?? 'Special Offer' }}
                            </h4>

                            <p class="text-primary-600 dark:text-primary-500 font-bold mb-8 leading-relaxed px-4">
                                {{ $offer->description ?? 'Register now and get exclusive access!' }}
                            </p>

                            <!-- Countdown Timer Boxes -->
                            <div id="countdown-timer-{{ $offer->id }}"
                                class="flex justify-center gap-3 md:gap-5 flex-wrap">
                                <!-- JS will inject content here -->
                            </div>
                        </div>
                    </div>

                    <!-- Registration Form Column -->
                    <div class="lg:col-span-5 flex">
                        <div
                            class="w-full bg-white dark:bg-dark-card p-8 md:p-10 rounded-[2.5rem] border border-slate-100 dark:border-dark-border shadow-sm flex flex-col">
                            <div class="text-center mb-8">
                                <div
                                    class="w-16 h-16 bg-primary-600/10 text-primary-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-bolt text-2xl"></i>
                                </div>
                                <h5
                                    class="text-xl font-black text-slate-800 dark:text-slate-200 italic uppercase tracking-tighter">
                                    Claim This Offer</h5>
                                <p class="text-slate-500 text-sm mt-1">Fill up the form to get instant access.</p>
                            </div>

                            <form method="POST" action="{{ route('usercourses.store') }}" class="space-y-4">
                                @csrf
                                <input type="hidden" name="offer_id" value="{{ $offer->id }}">
                                <input type="hidden" name="batch_id" value="{{ $offer->batch_id }}">

                                <div>
                                    <input type="text" name="name"
                                        class="w-full bg-slate-50 dark:bg-slate-800/50 border-0 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-primary-600 text-slate-800 dark:text-white transition-all outline-none"
                                        placeholder="Full Name" required>
                                </div>

                                <div class="flex gap-4">
                                    <input type="text"
                                        class="w-1/2 bg-slate-100 dark:bg-slate-900/50 border-0 rounded-2xl px-5 py-4 text-slate-500 dark:text-slate-400 font-bold text-center text-sm"
                                        value="{{ $offer->batch->name ?? 'Batch' }}" readonly title="Selected Batch">

                                    @if ($offer->batch)
                                        <input type="text"
                                            class="w-1/2 bg-green-50 dark:bg-green-900/20 border-0 rounded-2xl px-5 py-4 text-green-600 dark:text-green-400 font-black text-center text-sm"
                                            value="{{ $offer->batch->offer_price }} ৳" readonly title="Offer Price">
                                    @endif
                                </div>

                                <div>
                                    <input type="email" name="email"
                                        class="w-full bg-slate-50 dark:bg-slate-800/50 border-0 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-primary-600 text-slate-800 dark:text-white transition-all outline-none"
                                        placeholder="Email Address" required>
                                </div>

                                <div>
                                    <input type="number" name="phone"
                                        class="w-full bg-slate-50 dark:bg-slate-800/50 border-0 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-primary-600 text-slate-800 dark:text-white transition-all outline-none"
                                        placeholder="Phone Number" required>
                                </div>

                                <button type="submit"
                                    class="group relative w-full bg-primary-600 hover:bg-primary-700 text-white font-black py-4 rounded-2xl shadow-xl shadow-primary-600/20 transition-all active:scale-95 flex items-center justify-center gap-3 overflow-hidden uppercase tracking-widest text-sm mt-6">
                                    <span class="relative z-10">Get It Now</span>
                                    <i
                                        class="fas fa-arrow-right relative z-10 group-hover:translate-x-1 transition-transform"></i>
                                    <div
                                        class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700">
                                    </div>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- JavaScript Countdown Logic -->
                    <script>
                        document.addEventListener("DOMContentLoaded", function() {
                            const endTime{{ $offer->id }} = new Date("{{ $offerEndTime->toIso8601String() }}").getTime();
                            const timerElement{{ $offer->id }} = document.getElementById(
                            "countdown-timer-{{ $offer->id }}");

                            const updateTimer{{ $offer->id }} = () => {
                                const now = new Date().getTime();
                                const distance = endTime{{ $offer->id }} - now;

                                if (distance <= 0) {
                                    timerElement{{ $offer->id }}.innerHTML =
                                        "<span class='text-red-500 font-black uppercase tracking-widest animate-pulse'>Offer Expired</span>";
                                    return;
                                }

                                const d = Math.floor(distance / (1000 * 60 * 60 * 24));
                                const h = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                const m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                                const s = Math.floor((distance % (1000 * 60)) / 1000);

                                const createBox = (num, label) => `
                                <div class="group flex flex-col items-center">
                                    <div class="w-16 h-16 md:w-20 md:h-20 bg-primary-600 text-white rounded-2xl md:rounded-3xl flex flex-col justify-center items-center shadow-lg shadow-primary-600/30 group-hover:-translate-y-1 transition-transform duration-300">
                                        <span class="text-xl md:text-2xl font-black leading-none">${num}</span>
                                        <span class="text-[9px] md:text-[10px] uppercase font-black opacity-80 mt-1">${label}</span>
                                    </div>
                                </div>
                            `;

                                timerElement{{ $offer->id }}.innerHTML = createBox(d, 'Days') + createBox(h, 'Hours') +
                                    createBox(m, 'Mins') + createBox(s, 'Secs');
                            };

                            setInterval(updateTimer{{ $offer->id }}, 1000);
                            updateTimer{{ $offer->id }}();
                        });
                    </script>
                @endforeach
            </div>
        </div>
    </section>
@endif
