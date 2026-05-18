@extends('layouts.main')
<base href="/public">

@section('content')
    <div class="min-h-screen py-8 md:py-12 bg-slate-50 dark:bg-dark-body">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="flex flex-col lg:flex-row gap-8">

                <!-- ===== Left Side: Product Details & Tabs ===== -->
                <div class="lg:w-2/3 space-y-8">

                    <!-- Product Card -->
                    <div
                        class="bg-white dark:bg-dark-card rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-dark-border overflow-hidden transition-all duration-300">
                        <div class="flex flex-col md:flex-row">
                            <!-- Product Image -->
                            <div class="md:w-1/2 p-6 bg-slate-50 dark:bg-slate-900/50 flex items-center justify-center">
                                <div
                                    class="w-full aspect-square bg-white dark:bg-dark-body rounded-3xl border border-slate-100 dark:border-dark-border overflow-hidden shadow-inner flex items-center justify-center p-6 group">
                                    @if ($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}"
                                            class="max-w-full max-h-full object-contain group-hover:scale-110 transition-transform duration-500">
                                    @else
                                        <img src="https://via.placeholder.com/400x400?text=No+Image" alt="No Image"
                                            class="max-w-full max-h-full object-contain">
                                    @endif
                                </div>
                            </div>

                            <!-- Product Info -->
                            <div class="md:w-1/2 p-8 flex flex-col justify-center">
                                <nav class="text-xs text-primary-600 font-black tracking-widest uppercase mb-3">Product
                                    Details</nav>
                                <h2 class="text-3xl font-black text-slate-800 dark:text-white mb-4 leading-tight">
                                    {{ $product->title }}
                                </h2>

                                <p
                                    class="text-slate-600 dark:text-slate-400 mb-6 leading-relaxed font-['Hind_Siliguri'] text-base">
                                    {{ $product->description ?? 'No description available.' }}
                                </p>

                                <div class="text-3xl font-black text-primary-600 mb-8">
                                    ৳{{ number_format($product->price, 2) }}
                                </div>

                                <!-- Add to Cart Form -->
                                <form action="{{ route('cart.add') }}" method="POST"
                                    class="flex flex-wrap items-center gap-4">
                                    @csrf
                                    <div class="relative">
                                        <input type="number" name="quantity" value="1" min="1"
                                            class="w-20 px-4 py-3 bg-slate-100 dark:bg-slate-800 border-none rounded-2xl text-center font-bold text-slate-800 dark:text-white focus:ring-2 focus:ring-primary-600 transition-all">
                                    </div>
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit"
                                        class="flex-1 bg-primary-600 hover:bg-primary-700 text-white font-bold py-4 px-8 rounded-2xl shadow-lg shadow-primary-600/20 transition-all active:scale-95 flex items-center justify-center gap-2">
                                        <i class="fa fa-shopping-cart"></i> Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Tabs Section -->
                    <div class="bg-white dark:bg-dark-card rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-dark-border p-8"
                        x-data="{ tab: 'description' }">
                        <!-- Tab Navigation -->
                        <div class="flex border-b border-slate-100 dark:border-dark-border mb-8 gap-8">
                            <button @click="tab = 'description'"
                                :class="tab === 'description' ? 'border-primary-600 text-primary-600' :
                                    'border-transparent text-slate-400 hover:text-slate-600'"
                                class="pb-4 border-b-4 font-black transition-all uppercase tracking-tight text-sm">Description</button>
                            <button @click="tab = 'comments'"
                                :class="tab === 'comments' ? 'border-primary-600 text-primary-600' :
                                    'border-transparent text-slate-400 hover:text-slate-600'"
                                class="pb-4 border-b-4 font-black transition-all uppercase tracking-tight text-sm">Comments
                                ({{ $product->comments->count() }})</button>
                        </div>

                        <!-- Tab Content -->
                        <div class="py-2">
                            <div x-show="tab === 'description'" x-transition x-cloak
                                class="text-slate-600 dark:text-slate-400 leading-relaxed font-['Hind_Siliguri']">
                                {{ $product->description }}
                            </div>

                            <div x-show="tab === 'comments'" x-transition x-cloak>
                                <div class="space-y-6">
                                    @forelse ($product->comments as $comment)
                                        <div
                                            class="p-6 bg-slate-50 dark:bg-slate-900/50 rounded-3xl border border-slate-100 dark:border-dark-border group hover:bg-white dark:hover:bg-dark-card hover:shadow-md transition-all">
                                            <div class="flex gap-4">
                                                <img src="{{ $comment->user->avatar ?? asset('images/user_avatar.png') }}"
                                                    class="w-12 h-12 rounded-2xl object-cover shadow-sm border-2 border-white dark:border-slate-800"
                                                    alt="Avatar">
                                                <div class="flex-1">
                                                    <div class="flex justify-between items-start">
                                                        <h6 class="font-bold text-slate-800 dark:text-white">
                                                            {{ $comment->name }}</h6>
                                                        <span
                                                            class="text-[10px] bg-slate-200 dark:bg-slate-800 text-slate-500 px-2 py-1 rounded-lg uppercase font-bold tracking-tighter">{{ $comment->created_at->diffForHumans() }}</span>
                                                    </div>
                                                    <p class="text-slate-600 dark:text-slate-400 mt-2 text-sm">
                                                        {{ $comment->comment_text }}</p>
                                                </div>
                                            </div>

                                            @if ($comment->replies->count())
                                                <div class="mt-4 ml-12 space-y-3">
                                                    @foreach ($comment->replies as $reply)
                                                        <div
                                                            class="flex gap-3 p-4 bg-white/50 dark:bg-dark-body/50 rounded-2xl border border-slate-50 dark:border-dark-border">
                                                            <img src="{{ $reply->user->avatar ?? asset('images/hea.png') }}"
                                                                class="w-10 h-10 rounded-xl object-cover"
                                                                alt="Reply Avatar">
                                                            <div>
                                                                <h6
                                                                    class="text-sm font-bold text-slate-700 dark:text-slate-200">
                                                                    {{ $reply->name }}</h6>
                                                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                                                    {{ $reply->reply_text }}</p>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="text-center py-8 text-slate-400 italic">No comments yet. Be the first to
                                            share your thoughts!</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===== Right Side: Sidebar ===== -->
                <div class="lg:w-1/3 space-y-8">

                    <!-- Latest Products Sidebar Card -->
                    <div
                        class="bg-white dark:bg-dark-card rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-dark-border p-8">
                        <h5 class="text-xl font-black text-slate-800 dark:text-white mb-8 flex items-center gap-3 italic">
                            <span
                                class="p-2 bg-primary-100 dark:bg-primary-900/30 text-primary-600 rounded-xl text-sm">🛍️</span>
                            Latest Products
                        </h5>
                        <div class="space-y-6">
                            @foreach ($latestProducts as $latest)
                                <div class="flex items-center gap-4 group cursor-pointer">
                                    <a href="{{ route('products.show', $latest) }}"
                                        class="shrink-0 overflow-hidden rounded-2xl border border-slate-100 dark:border-dark-border shadow-sm">
                                        <img src="{{ asset('storage/' . $latest->image) }}" alt="{{ $latest->title }}"
                                            class="w-16 h-16 object-cover group-hover:scale-110 transition-transform duration-500">
                                    </a>
                                    <div class="flex-1">
                                        <a href="{{ route('products.show', $latest) }}"
                                            class="block font-bold text-slate-800 dark:text-slate-200 hover:text-primary-600 transition-colors line-clamp-1 text-sm">
                                            {{ $latest->title }}
                                        </a>
                                        <div class="text-primary-600 font-black mt-1 text-sm">
                                            ৳{{ number_format($latest->price, 2) }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Comment Form Sidebar Card -->
                    <div
                        class="bg-white dark:bg-dark-card rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-dark-border p-8 sticky top-28">
                        <h5 class="text-xl font-black text-slate-800 dark:text-white mb-8 flex items-center gap-3 italic">
                            <span
                                class="p-2 bg-primary-100 dark:bg-primary-900/30 text-primary-600 rounded-xl text-sm">💬</span>
                            Leave a Comment
                        </h5>

                        @if (session('success'))
                            <div
                                class="bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 p-4 rounded-2xl mb-6 text-sm font-bold border border-emerald-100 dark:border-emerald-800/30 flex items-center gap-2">
                                <i class="fas fa-check-circle"></i> {{ session('success') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('comments.store', $product->id) }}" class="space-y-4">
                            @csrf
                            <div class="space-y-1">
                                <label class="text-xs font-black text-slate-400 uppercase ml-2 tracking-widest">Full
                                    Name</label>
                                <input type="text" name="name" placeholder="John Doe" required
                                    class="w-full px-5 py-3.5 bg-slate-50 dark:bg-slate-900/50 border-transparent dark:border-dark-border rounded-2xl focus:bg-white dark:focus:bg-dark-body focus:ring-2 focus:ring-primary-600 transition-all outline-none text-slate-800 dark:text-white text-sm">
                            </div>

                            <div class="space-y-1">
                                <label class="text-xs font-black text-slate-400 uppercase ml-2 tracking-widest">Email
                                    Address</label>
                                <input type="email" name="email" placeholder="example@mail.com" required
                                    class="w-full px-5 py-3.5 bg-slate-50 dark:bg-slate-900/50 border-transparent dark:border-dark-border rounded-2xl focus:bg-white dark:focus:bg-dark-body focus:ring-2 focus:ring-primary-600 transition-all outline-none text-slate-800 dark:text-white text-sm">
                            </div>

                            <div class="space-y-1">
                                <label class="text-xs font-black text-slate-400 uppercase ml-2 tracking-widest">Phone
                                    Number</label>
                                <input type="text" name="phone" placeholder="017xx-xxxxxx"
                                    class="w-full px-5 py-3.5 bg-slate-50 dark:bg-slate-900/50 border-transparent dark:border-dark-border rounded-2xl focus:bg-white dark:focus:bg-dark-body focus:ring-2 focus:ring-primary-600 transition-all outline-none text-slate-800 dark:text-white text-sm">
                            </div>

                            <div class="space-y-1">
                                <label class="text-xs font-black text-slate-400 uppercase ml-2 tracking-widest">Your
                                    Message</label>
                                <textarea name="comment_text" placeholder="Tell us what you think..." required rows="4"
                                    class="w-full px-5 py-3.5 bg-slate-50 dark:bg-slate-900/50 border-transparent dark:border-dark-border rounded-2xl focus:bg-white dark:focus:bg-dark-body focus:ring-2 focus:ring-primary-600 transition-all outline-none resize-none text-slate-800 dark:text-white text-sm"></textarea>
                            </div>

                            <button type="submit"
                                class="w-full bg-slate-900 dark:bg-primary-600 hover:bg-black dark:hover:bg-primary-700 text-white font-black py-4 rounded-2xl shadow-xl shadow-slate-200 dark:shadow-none transition-all active:scale-95 flex items-center justify-center gap-2 uppercase tracking-widest text-xs">
                                <i class="fas fa-paper-plane"></i> Submit Comment
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
@endsection
