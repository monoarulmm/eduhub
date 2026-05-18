<!-- ========================= CONTACT SECTION START ========================= -->
<section class="py-16 bg-gray-50" id="contact">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden border border-green-100">
            <div class="row g-0 flex flex-wrap">

                <!-- Left Side: Contact Info (Green Background) -->
                <div class="col-md-4 bg-emerald-800 p-8 text-white">
                    <h3 class="text-2xl font-bold mb-6">Contact Us</h3>
                    <p class="text-emerald-100 mb-8">আমাদের সাথে যোগাযোগ করতে নিচের ফর্মটি পূরণ করুন অথবা সরাসরি কল করুন।
                    </p>

                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="bg-emerald-700 p-3 rounded-lg">
                                <i class="fa fa-phone text-emerald-300"></i>
                            </div>
                            <div>
                                <p class="text-xs uppercase tracking-wider text-emerald-400 font-bold">Phone</p>
                                <p class="font-medium">+880 1408-098261</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="bg-emerald-700 p-3 rounded-lg">
                                <i class="fa fa-envelope text-emerald-300"></i>
                            </div>
                            <div>
                                <p class="text-xs uppercase tracking-wider text-emerald-400 font-bold">Email</p>
                                <p class="font-medium">hanif@duet.ac.bd</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Form -->
                <div class="col-md-8 p-8 md:p-12">
                    <div class="mb-6">
                        <h2 class="text-3xl font-extrabold text-emerald-900">Send us a Message</h2>
                        <div class="h-1 w-20 bg-emerald-500 mt-2 rounded-full"></div>
                    </div>

                    <form id="contact-form" method="POST" action="{{ route('send.contact') }}" class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name*</label>
                                <input name="name" id="name"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-200"
                                    type="text" placeholder="John Doe" required>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Phone Number*</label>
                                <input name="phone" id="phone"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-200"
                                    type="text" placeholder="017XX-XXXXXX" required>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Email Address*</label>
                                <input name="email" id="email"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-200"
                                    type="email" placeholder="example@mail.com" required>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Subject*</label>
                                <select name="subject" id="subject"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-200 appearance-none bg-white"
                                    required>
                                    <option value="">-- Select --</option>
                                    <option value="academic">Admission</option>
                                    <option value="bookshop">Book Shop</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Your Message*</label>
                            <textarea name="msg" id="message"
                                class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-200"
                                rows="4" placeholder="How can we help you?" required></textarea>
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                class="w-full md:w-max px-10 py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg shadow-lg transform hover:-translate-y-1 transition duration-300">
                                SUBMIT NOW <i class="fa fa-paper-plane ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Toast (Tailwind Style) -->
    @if (session('success'))
        <div id="success-toast" class="fixed top-24 right-5 z-[10000] animate-bounce">
            <div class="bg-emerald-600 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3">
                <div class="bg-white/20 p-2 rounded-full">
                    <i class="fa fa-check"></i>
                </div>
                <span class="font-medium">{{ session('success') }}</span>
                <button onclick="this.parentElement.parentElement.remove()"
                    class="text-white/70 hover:text-white ms-4 text-xl">&times;</button>
            </div>
        </div>
    @endif
</section>
<!-- ========================= CONTACT SECTION END ========================= -->

<style>
    /* Custom styles for select arrow and transitions */
    #subject {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23374151'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 1.5em;
    }
</style>
