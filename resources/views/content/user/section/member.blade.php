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
                            <h3 class="text-xl font-bold text-slate-800 dark:text-white truncate">{{ $member->name }}
                            </h3>
                            <p class="text-primary-600 text-sm font-bold uppercase tracking-tighter">
                                {{ $member->title }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
