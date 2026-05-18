@extends('layouts.main')

@section('title', 'Admission Form | IT Tech BD')

@section('content')
    <!-- SweetAlert2 for Professional UI -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="max-w-5xl mx-auto px-4 py-12">

        {{-- Error Handling for Duplicate Email or Validation --}}
        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-xl shadow-sm">
                <div class="flex">
                    <i class="fas fa-exclamation-triangle text-red-500 mt-1"></i>
                    <div class="ml-3">
                        <h3 class="text-sm font-black text-red-800 uppercase italic">ভর্তি ফর্মে ভুল আছে!</h3>
                        <ul class="mt-1 text-xs text-red-700 font-bold">
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <div
            class="bg-white dark:bg-dark-card shadow-[0_20px_50px_rgba(0,0,0,0.1)] rounded-[3rem] overflow-hidden border border-slate-100 dark:border-dark-border">

            <!-- Form Header -->
            <div class="bg-gradient-to-r from-primary-600 to-indigo-700 p-10 text-center relative overflow-hidden">
                <div class="relative z-10">
                    <h2 class="text-4xl font-black text-white gap-3 italic tracking-tight uppercase">
                        Student Admission Form
                    </h2>
                    <div class="w-24 h-1 bg-orange-400 mx-auto mt-4 rounded-full"></div>
                    <p class="text-indigo-100 mt-4 font-medium max-w-lg mx-auto">
                        আপনার তথ্যগুলো সঠিক ভাবে প্রদান করুন। একবার সাবমিট করলে আর পরিবর্তন করা যাবে না।
                    </p>
                </div>
                <!-- Decorative Icon -->
                <i class="fas fa-user-graduate absolute -right-10 -bottom-10 text-white/10 text-9xl"></i>
            </div>

            <form action="{{ route('studentadmits.store') }}" method="POST" enctype="multipart/form-data"
                class="p-8 md:p-14">
                @csrf

                <!-- Hidden Fields for Tracking -->
                <input type="hidden" name="name" value="{{ $autoFill['name'] ?? '' }}">
                <input type="hidden" name="email" value="{{ $autoFill['email'] ?? '' }}">
                <input type="hidden" name="phone" value="{{ $autoFill['phone'] ?? '' }}">
                <input type="hidden" name="course" value="{{ $autoFill['course'] ?? '' }}">
                <input type="hidden" name="batch_id" value="{{ $autoFill['batch_id'] ?? '' }}">

                {{-- Section 1: Basic Details --}}
                <div class="mb-14">
                    <div class="flex items-center gap-4 mb-10">
                        <span
                            class="flex items-center justify-center w-10 h-10 bg-primary-100 text-primary-600 rounded-full font-black">01</span>
                        <h4 class="text-2xl font-black text-slate-800 dark:text-white uppercase italic tracking-tighter">
                            Basic Information</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <div class="group">
                            <label class="block text-xs font-black text-slate-500 uppercase mb-2 ml-1">Father's Name</label>
                            <input type="text" name="f_name" placeholder="পিতার নাম লিখুন"
                                class="w-full px-5 py-4 rounded-2xl border-2 border-slate-100 dark:bg-dark-body dark:border-dark-border focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 outline-none transition-all font-medium"
                                required>
                        </div>
                        <div class="group">
                            <label class="block text-xs font-black text-slate-500 uppercase mb-2 ml-1">Mother's Name</label>
                            <input type="text" name="m_name" placeholder="মাতার নাম লিখুন"
                                class="w-full px-5 py-4 rounded-2xl border-2 border-slate-100 dark:bg-dark-body dark:border-dark-border focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 outline-none transition-all font-medium"
                                required>
                        </div>
                        <div class="group">
                            <label class="block text-xs font-black text-slate-500 uppercase mb-2 ml-1">Date of Birth</label>
                            <input type="date" name="date"
                                class="w-full px-5 py-4 rounded-2xl border-2 border-slate-100 dark:bg-dark-body dark:border-dark-border focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 outline-none transition-all font-medium"
                                required>
                        </div>
                        <div class="group">
                            <label class="block text-xs font-black text-slate-500 uppercase mb-2 ml-1">Gender</label>
                            <select name="gender"
                                class="w-full px-5 py-4 rounded-2xl border-2 border-slate-100 dark:bg-dark-body dark:border-dark-border focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 outline-none transition-all font-medium appearance-none"
                                required>
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                            </select>
                        </div>
                        <div class="group">
                            <label class="block text-xs font-black text-slate-500 uppercase mb-2 ml-1">National ID
                                (Optional)</label>
                            <input type="number" name="n_id" placeholder="NID নাম্বার"
                                class="w-full px-5 py-4 rounded-2xl border-2 border-slate-100 dark:bg-dark-body dark:border-dark-border focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 outline-none transition-all font-medium">
                        </div>
                        <div class="group">
                            <label class="block text-xs font-black text-slate-500 uppercase mb-2 ml-1">Guardian
                                Phone</label>
                            <input type="text" name="g_phone" placeholder="জরুরী মোবাইল নাম্বার"
                                class="w-full px-5 py-4 rounded-2xl border-2 border-slate-100 dark:bg-dark-body dark:border-dark-border focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 outline-none transition-all font-medium"
                                required>
                        </div>
                    </div>
                </div>

                {{-- Section 2: Uploads --}}
                <div
                    class="mb-14 p-10 bg-slate-50 dark:bg-slate-900/40 rounded-[3rem] border-2 border-dashed border-slate-200 dark:border-dark-border">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                        <div class="flex flex-col items-center">
                            <h5 class="text-sm font-black text-primary-600 uppercase tracking-widest mb-6 italic">Student
                                Photo (300x300)</h5>
                            <div class="relative group">
                                <div
                                    class="w-44 h-44 bg-white dark:bg-dark-body rounded-[2rem] shadow-2xl overflow-hidden border-4 border-white dark:border-slate-800">
                                    <img id="photoPreview" src="https://via.placeholder.com/300?text=Upload+Photo"
                                        class="w-full h-full object-cover">
                                </div>
                                <label for="photoInput"
                                    class="absolute -bottom-2 -right-2 bg-primary-600 text-white w-10 h-10 rounded-full flex items-center justify-center cursor-pointer shadow-lg hover:bg-primary-700 transition-all">
                                    <i class="fas fa-camera text-sm"></i>
                                </label>
                            </div>
                            <input type="file" name="image" id="photoInput" class="hidden">
                        </div>

                        <div class="flex flex-col items-center">
                            <h5 class="text-sm font-black text-primary-600 uppercase tracking-widest mb-6 italic">Digital
                                Signature</h5>
                            <div class="relative group">
                                <div
                                    class="w-64 h-24 bg-white dark:bg-dark-body rounded-2xl shadow-xl overflow-hidden border-4 border-white dark:border-slate-800 flex items-center justify-center p-2">
                                    <img id="signPreview" src="https://via.placeholder.com/300x100?text=Your+Signature"
                                        class="w-full h-auto max-h-full object-contain">
                                </div>
                                <label for="signInput"
                                    class="absolute -bottom-2 -right-2 bg-primary-600 text-white w-10 h-10 rounded-full flex items-center justify-center cursor-pointer shadow-lg hover:bg-primary-700 transition-all">
                                    <i class="fas fa-pen text-sm"></i>
                                </label>
                            </div>
                            <input type="file" name="image2" id="signInput" class="hidden">
                        </div>
                    </div>
                </div>

                {{-- Section 3: Addresses --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    <!-- Present Address -->
                    <div class="space-y-6">
                        <h4
                            class="text-lg font-black text-slate-800 dark:text-white border-b-4 border-primary-500 pb-2 inline-block italic">
                            Present Address</h4>
                        <select id="pres_div" name="present_division"
                            class="w-full p-4 rounded-2xl border-2 border-slate-100 dark:bg-dark-body dark:border-dark-border outline-none focus:border-primary-500 font-medium"
                            required></select>
                        <select id="pres_dist" name="present_district"
                            class="w-full p-4 rounded-2xl border-2 border-slate-100 dark:bg-dark-body dark:border-dark-border outline-none focus:border-primary-500 font-medium"
                            required></select>
                        <select id="pres_upa" name="present_upazila"
                            class="w-full p-4 rounded-2xl border-2 border-slate-100 dark:bg-dark-body dark:border-dark-border outline-none focus:border-primary-500 font-medium"
                            required></select>
                        <input type="text" id="pres_vill" name="present_village" placeholder="গ্রাম / পাড়া / বাসা নং"
                            class="w-full p-4 rounded-2xl border-2 border-slate-100 dark:bg-dark-body dark:border-dark-border outline-none focus:border-primary-500 font-medium"
                            required>
                    </div>

                    <!-- Permanent Address -->
                    <div class="space-y-6">
                        <div class="flex items-center justify-between border-b-4 border-slate-100 pb-2">
                            <h4 class="text-lg font-black text-slate-800 dark:text-white italic">Permanent Address</h4>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="checkbox" id="same_as_present"
                                    class="w-5 h-5 rounded-lg border-2 border-slate-300 text-primary-600 focus:ring-primary-500 transition-all">
                                <span
                                    class="text-xs font-black text-slate-400 group-hover:text-primary-600 transition-all uppercase tracking-tighter">Same
                                    as Present</span>
                            </label>
                        </div>
                        <select id="perm_div" name="permanent_division"
                            class="w-full p-4 rounded-2xl border-2 border-slate-100 dark:bg-dark-body dark:border-dark-border outline-none focus:border-primary-500 font-medium"
                            required></select>
                        <select id="perm_dist" name="permanent_district"
                            class="w-full p-4 rounded-2xl border-2 border-slate-100 dark:bg-dark-body dark:border-dark-border outline-none focus:border-primary-500 font-medium"
                            required></select>
                        <select id="perm_upa" name="permanent_upazila"
                            class="w-full p-4 rounded-2xl border-2 border-slate-100 dark:bg-dark-body dark:border-dark-border outline-none focus:border-primary-500 font-medium"
                            required></select>
                        <input type="text" id="perm_vill" name="permanent_village"
                            placeholder="গ্রাম / পাড়া / বাসা নং"
                            class="w-full p-4 rounded-2xl border-2 border-slate-100 dark:bg-dark-body dark:border-dark-border outline-none focus:border-primary-500 font-medium"
                            required>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-20 text-center">
                    <button type="submit"
                        class="group relative bg-primary-600 hover:bg-primary-700 text-white font-black py-6 px-20 rounded-[2.5rem] shadow-[0_20px_50px_rgba(79,70,229,0.3)] transition-all transform hover:-translate-y-2 active:scale-95 text-xl uppercase tracking-widest overflow-hidden">
                        <span class="relative z-10 flex items-center justify-center gap-4">
                            Confirm Admission <i class="fas fa-paper-plane animate-bounce-x"></i>
                        </span>
                        <div
                            class="absolute inset-0 bg-white/20 transform -skew-x-12 -translate-x-full group-hover:translate-x-full transition-all duration-700">
                        </div>
                    </button>
                    <p class="mt-6 text-slate-400 text-xs font-bold italic uppercase tracking-tighter">
                        সাবমিট করার পর আপনার ড্যাশবোর্ড থেকে বর্তমান স্ট্যাটাস দেখতে পারবেন।
                    </p>
                </div>
            </form>
        </div>
    </div>

    {{-- Scripts --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        const bdData = @json($locations);

        function initAddress(divId, distId, upaId) {
            const divSel = $(divId),
                distSel = $(distId),
                upaSel = $(upaId);
            divSel.append('<option value="">বিভাগ নির্বাচন করুন</option>');
            bdData.divisions.forEach(d => divSel.append(`<option value="${d.name}">${d.name}</option>`));

            divSel.change(function() {
                distSel.html('<option value="">জেলা নির্বাচন করুন</option>');
                upaSel.html('<option value="">উপজেলা নির্বাচন করুন</option>');
                const div = bdData.divisions.find(d => d.name === $(this).val());
                if (div) div.districts.forEach(dst => distSel.append(
                    `<option value="${dst.name}">${dst.name}</option>`));
            });

            distSel.change(function() {
                upaSel.html('<option value="">উপজেলা নির্বাচন করুন</option>');
                const div = bdData.divisions.find(d => d.name === divSel.val());
                const dist = div.districts.find(dst => dst.name === $(this).val());
                if (dist) dist.upazilas.forEach(u => {
                    const uName = typeof u === 'string' ? u : u.name;
                    upaSel.append(`<option value="${uName}">${uName}</option>`);
                });
            });
        }

        $(document).ready(function() {
            initAddress('#pres_div', '#pres_dist', '#pres_upa');
            initAddress('#perm_div', '#perm_dist', '#perm_upa');

            // Same as Present Address Sync
            $('#same_as_present').on('change', function() {
                if (this.checked) {
                    const div = $('#pres_div').val();
                    const dist = $('#pres_dist').val();
                    const upa = $('#pres_upa').val();
                    const vill = $('#pres_vill').val();

                    $('#perm_div').val(div).trigger('change');
                    setTimeout(() => {
                        $('#perm_dist').val(dist).trigger('change');
                        setTimeout(() => {
                            $('#perm_upa').val(upa);
                            $('#perm_vill').val(vill);
                        }, 100);
                    }, 100);
                }
            });

            // Professional Image Preview
            function setupPreview(inputId, previewId) {
                $(inputId).change(function() {
                    if (this.files && this.files[0]) {
                        const reader = new FileReader();
                        reader.onload = e => $(previewId).attr('src', e.target.result).addClass(
                            'scale-105 transition-transform');
                        reader.readAsDataURL(this.files[0]);
                    }
                });
            }
            setupPreview('#photoInput', '#photoPreview');
            setupPreview('#signInput', '#signPreview');
        });
    </script>

    <style>
        @keyframes bounce-x {

            0%,
            100% {
                transform: translateX(0);
            }

            50% {
                transform: translateX(5px);
            }
        }

        .animate-bounce-x {
            animation: bounce-x 1s infinite;
        }
    </style>
@endsection
