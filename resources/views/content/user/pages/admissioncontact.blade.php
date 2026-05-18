@extends('layouts.main')
<base href="/public">
@section('title', 'Hanif English Academy - Admission Now')
@section('content')

    <div class="min-h-screen bg-slate-50 dark:bg-[#0f172a] py-12 transition-colors duration-300">
        <div class="container mx-auto px-4 max-w-7xl">

            <!-- ===== Header Section ===== -->
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-5xl font-extrabold text-slate-800 dark:text-white mb-4">
                    🎓 Apply for <span class="text-blue-600 dark:text-blue-500">Admission</span>
                </h2>
                <p class="text-slate-600 dark:text-slate-400 max-w-2xl mx-auto text-lg">
                    আপনার উজ্জ্বল ভবিষ্যৎ গড়তে আজই হানিফ ইংলিশ একাডেমিতে যুক্ত হোন। নিচের ফর্মটি নির্ভুলভাবে পূরণ করুন।
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                <!-- ===== Left Sidebar: Info & Contact ===== -->
                <div class="lg:col-span-4 space-y-6">
                    <!-- Contact Info Card -->
                    <div
                        class="bg-white dark:bg-slate-800 p-8 rounded-[2rem] shadow-sm border border-slate-200 dark:border-slate-700">
                        <h5 class="text-xl font-bold text-blue-600 dark:text-blue-400 mb-6 flex items-center gap-2">
                            <i class="fas fa-address-card"></i> যোগাযোগের তথ্য
                        </h5>

                        <div class="space-y-6">
                            <div class="flex items-start gap-4">
                                <div
                                    class="bg-blue-100 dark:bg-blue-900/30 p-3 rounded-xl text-blue-600 dark:text-blue-400">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-500 uppercase">ঠিকানা</p>
                                    <p class="text-slate-700 dark:text-slate-300">
                                        {{ $page->address ?? 'Hanif English Academy, Bangladesh' }}</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4">
                                <div
                                    class="bg-blue-100 dark:bg-blue-900/30 p-3 rounded-xl text-blue-600 dark:text-blue-400">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-500 uppercase">ইমেইল</p>
                                    <p class="text-slate-700 dark:text-slate-300 break-all">
                                        {{ $page->email ?? 'info@HanifEnglishAcademy.com' }}</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4">
                                <div
                                    class="bg-blue-100 dark:bg-blue-900/30 p-3 rounded-xl text-blue-600 dark:text-blue-400">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-500 uppercase">ফোন</p>
                                    <p class="text-slate-700 dark:text-slate-300">{{ $page->phone ?? '+880123456789' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Map Container -->
                        <div
                            class="mt-8 rounded-2xl overflow-hidden shadow-inner border border-slate-100 dark:border-slate-700 grayscale hover:grayscale-0 transition-all duration-500 h-52">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3648.927726214814!2d90.41506007533288!3d24.01953740234982!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755db002d2fe02b%3A0x68f56825bfed6e32!2sHanif%20English%20Academy!5e0!3m2!1sen!2sbd!4v1737200000000!5m2!1sen!2sbd"
                                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                            </iframe>
                        </div>
                    </div>

                    <!-- Guidance Note -->
                    <div
                        class="bg-gradient-to-br from-blue-600 to-indigo-700 p-8 rounded-[2rem] text-white shadow-xl shadow-blue-200 dark:shadow-none">
                        <h6 class="text-lg font-bold mb-3 flex items-center gap-2">
                            <i class="fas fa-lightbulb text-yellow-300"></i> নির্দেশনা
                        </h6>
                        <p class="text-sm text-blue-50 opacity-90 leading-relaxed">
                            ভর্তি ফরমটি ইংরেজিতে পূরণ করুন। প্রয়োজনীয় সব ডকুমেন্ট এবং সচল ফোন নাম্বার ব্যবহার করুন যাতে
                            আমাদের প্রতিনিধি আপনার সাথে যোগাযোগ করতে পারে।
                        </p>
                    </div>
                </div>

                <!-- ===== Right Side: Admission Form ===== -->
                <div class="lg:col-span-8">
                    <div
                        class="bg-white dark:bg-slate-800 rounded-[2rem] shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">

                        <form action="{{ route('studentadmits.store') }}" method="POST" enctype="multipart/form-data"
                            class="p-8 md:p-12 space-y-10">
                            @csrf

                            <!-- Section 1: Basic Info -->
                            <div>
                                <div
                                    class="flex items-center gap-3 mb-8 border-b border-slate-100 dark:border-slate-700 pb-4">
                                    <span
                                        class="bg-blue-600 text-white w-10 h-10 flex items-center justify-center rounded-full text-lg">1</span>
                                    <h4 class="text-xl font-bold text-slate-800 dark:text-white">ব্যক্তিগত তথ্য (Student
                                        Details)</h4>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Full
                                            Name *</label>
                                        <input type="text" name="name" required placeholder="John Doe"
                                            class="w-full px-5 py-3.5 rounded-2xl border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-700/50 dark:text-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Email
                                            Address *</label>
                                        <input type="email" name="email" required placeholder="example@mail.com"
                                            class="w-full px-5 py-3.5 rounded-2xl border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-700/50 dark:text-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all">
                                    </div>
                                    <div class="space-y-2">
                                        <label
                                            class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Father's
                                            Name *</label>
                                        <input type="text" name="f_name" required
                                            class="w-full px-5 py-3.5 rounded-2xl border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-700/50 dark:text-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all">
                                    </div>
                                    <div class="space-y-2">
                                        <label
                                            class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Mother's
                                            Name *</label>
                                        <input type="text" name="m_name" required
                                            class="w-full px-5 py-3.5 rounded-2xl border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-700/50 dark:text-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Phone
                                            Number *</label>
                                        <input type="text" name="phone" required placeholder="017xxxxxxxx"
                                            class="w-full px-5 py-3.5 rounded-2xl border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-700/50 dark:text-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Gender
                                            *</label>
                                        <select name="gender" required
                                            class="w-full px-5 py-3.5 rounded-2xl border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-700/50 dark:text-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all appearance-none">
                                            <option value="">Select Gender</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Section 2: Educational & Course Info -->
                            <div>
                                <div
                                    class="flex items-center gap-3 mb-8 border-b border-slate-100 dark:border-slate-700 pb-4">
                                    <span
                                        class="bg-green-600 text-white w-10 h-10 flex items-center justify-center rounded-full text-lg">2</span>
                                    <h4 class="text-xl font-bold text-slate-800 dark:text-white">শিক্ষা ও কোর্স তথ্য</h4>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label
                                            class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Education
                                            Level *</label>
                                        <select name="dept" required
                                            class="w-full px-5 py-3.5 rounded-2xl border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-700/50 dark:text-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none appearance-none transition-all">
                                            <option value="">-- Select --</option>
                                            <optgroup label="University">
                                                <option value="BSc in CSE">BSc in CSE</option>
                                                <option value="BSc in EEE">BSc in EEE</option>
                                                <option value="BSc in Others">BSc Others</option>
                                            </optgroup>
                                            <optgroup label="College/School">
                                                <option value="HSC">HSC</option>
                                                <option value="SSC">SSC</option>
                                                <option value="Diploma">Diploma</option>
                                            </optgroup>
                                        </select>
                                    </div>
                                    <div class="space-y-2">
                                        <label
                                            class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Admission
                                            Topic *</label>
                                        <select name="subject" required
                                            class="w-full px-5 py-3.5 rounded-2xl border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-700/50 dark:text-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none appearance-none transition-all">
                                            <option value="">-- Select Topic --</option>
                                            <option value="Spoken English">Spoken English</option>
                                            <option value="IELTS Care">IELTS Care</option>
                                            <option value="Grammar Master">Grammar Master</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Section 3: Media Upload -->
                            <div
                                class="p-6 bg-blue-50/50 dark:bg-slate-900/40 rounded-3xl border border-dashed border-blue-200 dark:border-slate-600">
                                <h6
                                    class="text-center font-bold text-slate-700 dark:text-slate-200 mb-6 uppercase text-sm tracking-widest">
                                    ফাইল আপলোড (Photos)</h6>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <div class="flex flex-col items-center">
                                        <div
                                            class="w-32 h-32 rounded-2xl border-2 border-white dark:border-slate-700 shadow-lg overflow-hidden bg-white mb-4">
                                            <img id="photoPreview" src="https://via.placeholder.com/300?text=Profile"
                                                class="w-full h-full object-cover">
                                        </div>
                                        <input type="file" name="image" id="photoInput" required
                                            class="text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer">
                                    </div>
                                    <div class="flex flex-col items-center">
                                        <div
                                            class="w-48 h-20 rounded-xl border-2 border-white dark:border-slate-700 shadow-lg overflow-hidden bg-white mb-4">
                                            <img id="signPreview" src="https://via.placeholder.com/300x100?text=Signature"
                                                class="w-full h-full object-contain p-2">
                                        </div>
                                        <input type="file" name="image2" id="signInput" required
                                            class="text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:bg-slate-600 file:text-white hover:file:bg-slate-700 cursor-pointer">
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="pt-6 text-center">
                                <button type="submit"
                                    class="group relative inline-flex items-center justify-center px-10 py-4 font-bold text-white transition-all duration-200 bg-blue-600 font-pj rounded-2xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 shadow-xl shadow-blue-500/20 hover:bg-blue-700 w-full md:w-auto">
                                    <span class="flex items-center gap-2">
                                        Submit Final Application
                                        <i class="fas fa-arrow-right transition-transform group-hover:translate-x-1"></i>
                                    </span>
                                </button>
                                <p class="mt-4 text-xs text-slate-400">By submitting, you agree to our Terms & Conditions.
                                </p>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- jQuery & SweetAlert & Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Image Preview Logic
            function readURL(input, target) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $(target).attr('src', e.target.result);
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }

            $("#photoInput").change(function() {
                readURL(this, '#photoPreview');
            });
            $("#signInput").change(function() {
                readURL(this, '#signPreview');
            });

            // Success Alert
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'অভিনন্দন!',
                    text: "{{ session('success') }}",
                    background: document.documentElement.classList.contains('dark') ? '#1e293b' : '#fff',
                    color: document.documentElement.classList.contains('dark') ? '#fff' : '#000',
                    confirmButtonColor: '#2563eb'
                });
            @endif
        });
    </script>

@endsection
