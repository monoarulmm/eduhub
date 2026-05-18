@extends('layouts.main')
@section('title', 'HEA-Contact')

@section('content')

    {{-- Breadcrumbs Section --}}
    <div class="relative bg-slate-900 py-20 overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute -left-10 -top-10 w-64 h-64 bg-primary-600 rounded-full blur-3xl"></div>
            <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-indigo-600 rounded-full blur-3xl"></div>
        </div>
        <div class="container mx-auto px-4 relative z-10 text-center">
            <h1 class="text-4xl md:text-5xl font-black text-white uppercase tracking-tighter mb-4 italic">Contact Us</h1>
            <nav class="flex justify-center items-center gap-3 text-sm font-bold uppercase tracking-widest">
                <a href="{{ url('/') }}" class="text-primary-400 hover:text-primary-300 transition-colors">Home</a>
                <span class="text-slate-600">/</span>
                <span class="text-slate-400">Hanif English Academy</span>
            </nav>
        </div>
    </div>

    <section class="bg-slate-50 dark:bg-dark-body py-16 md:py-24" id="contact">
        <div class="container mx-auto px-4">

            <!-- Google Map Card -->
            <div class="max-w-6xl mx-auto mb-16">
                <div
                    class="bg-white dark:bg-dark-card p-2 rounded-[2.5rem] shadow-2xl shadow-slate-200 dark:shadow-none border border-slate-100 dark:border-dark-border overflow-hidden h-[400px]">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3648.927726214814!2d90.41506007533288!3d24.01953740234982!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755db002d2fe02b%3A0x68f56825bfed6e32!2sHanif%20English%20Academy!5e0!3m2!1sen!2sbd!4v1737200000000!5m2!1sen!2sbd"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                        class="rounded-[2.2rem]" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            <!-- Contact Info Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto mb-20">
                <!-- Address -->
                <div
                    class="bg-white dark:bg-dark-card p-8 rounded-[2rem] border border-slate-100 dark:border-dark-border text-center group hover:border-primary-600 transition-all duration-300">
                    <div
                        class="w-16 h-16 bg-primary-50 dark:bg-primary-900/20 text-primary-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-map-marker-alt text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-black text-slate-800 dark:text-white uppercase mb-3">Address</h4>
                    <p class="text-slate-500 dark:text-slate-400 font-medium">Monir Chemical Road Front of DUET School,
                        Gazipur-1707</p>
                </div>

                <!-- Phone -->
                <div
                    class="bg-white dark:bg-dark-card p-8 rounded-[2rem] border border-slate-100 dark:border-dark-border text-center group hover:border-emerald-600 transition-all duration-300">
                    <div
                        class="w-16 h-16 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-phone-alt text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-black text-slate-800 dark:text-white uppercase mb-3">Phone Number</h4>
                    <p class="text-slate-500 dark:text-slate-400 font-medium">+880 1408-098261</p>
                    <p class="text-slate-500 dark:text-slate-400 font-medium">+880 1601612745</p>
                </div>

                <!-- Email -->
                <div
                    class="bg-white dark:bg-dark-card p-8 rounded-[2rem] border border-slate-100 dark:border-dark-border text-center group hover:border-indigo-600 transition-all duration-300">
                    <div
                        class="w-16 h-16 bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-envelope text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-black text-slate-800 dark:text-white uppercase mb-3">Email & Web</h4>
                    <a href="mailto:info@hanifenglishacademy.com"
                        class="block text-slate-500 dark:text-slate-400 font-medium hover:text-primary-600">info@hanifenglishacademy.com</a>
                    <a href="https://www.hanifenglishacademy.com" target="_blank"
                        class="block text-slate-500 dark:text-slate-400 font-medium hover:text-primary-600">www.hanifenglishacademy.com</a>
                </div>
            </div>

            <!-- Contact Form Section -->
            <div class="max-w-4xl mx-auto">
                <div
                    class="bg-white dark:bg-dark-card p-8 md:p-12 rounded-[3rem] shadow-2xl shadow-primary-600/5 border border-slate-100 dark:border-dark-border">
                    <div class="text-center mb-10">
                        <span class="text-primary-600 font-black uppercase tracking-[0.3em] text-xs">Get In Touch</span>
                        <h2 class="text-3xl font-black text-slate-800 dark:text-white uppercase mt-2">Send Us a Message</h2>
                    </div>

                    <form id="contact-form" method="POST" action="{{ route('send.contact') }}" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase ml-2 tracking-widest">Full
                                    Name*</label>
                                <input name="name" type="text" required
                                    class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-2xl px-6 py-4 text-slate-800 dark:text-white font-bold focus:ring-4 focus:ring-primary-600/10 focus:border-primary-600 outline-none transition-all"
                                    placeholder="John Doe">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase ml-2 tracking-widest">Phone
                                    Number*</label>
                                <input name="phone" type="text" required
                                    class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-2xl px-6 py-4 text-slate-800 dark:text-white font-bold focus:ring-4 focus:ring-primary-600/10 focus:border-primary-600 outline-none transition-all"
                                    placeholder="01XXXXXXXXX">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase ml-2 tracking-widest">Email
                                    Address*</label>
                                <input name="email" type="email" required
                                    class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-2xl px-6 py-4 text-slate-800 dark:text-white font-bold focus:ring-4 focus:ring-primary-600/10 focus:border-primary-600 outline-none transition-all"
                                    placeholder="example@mail.com">
                            </div>
                            <div class="space-y-2">
                                <label
                                    class="text-[10px] font-black text-slate-400 uppercase ml-2 tracking-widest">Subject*</label>
                                <select name="subject" required
                                    class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-2xl px-6 py-4 text-slate-800 dark:text-white font-bold focus:ring-4 focus:ring-primary-600/10 focus:border-primary-600 outline-none transition-all appearance-none cursor-pointer">
                                    <option value="">-- Select Subject --</option>
                                    <option value="academic">Admission</option>
                                    <option value="bookshop">Book Shop</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase ml-2 tracking-widest">Your
                                Message*</label>
                            <textarea name="msg" rows="5" required
                                class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-[2rem] px-6 py-4 text-slate-800 dark:text-white font-bold focus:ring-4 focus:ring-primary-600/10 focus:border-primary-600 outline-none transition-all"
                                placeholder="Write your message here..."></textarea>
                        </div>

                        <div class="text-center pt-4">
                            <button type="submit"
                                class="bg-primary-600 hover:bg-primary-700 text-white font-black py-5 px-12 rounded-2xl shadow-xl shadow-primary-600/20 transition-all active:scale-95 uppercase tracking-[0.2em] text-sm inline-flex items-center gap-3">
                                <i class="fas fa-paper-plane"></i> Submit Now
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Success Toast (Tailwindized) -->
            @if (session('success'))
                <div id="success-toast" class="fixed top-5 right-5 z-[1050] animate-bounce">
                    <div
                        class="bg-emerald-600 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-3 border border-white/20">
                        <i class="fas fa-check-circle text-xl"></i>
                        <span class="font-bold">{{ session('success') }}</span>
                    </div>
                </div>
                <script>
                    setTimeout(() => {
                        document.getElementById('success-toast').style.display = 'none';
                    }, 5000);
                </script>
            @endif
        </div>
    </section>


@endsection
