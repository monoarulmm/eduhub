@extends('layouts.admin')

@section('content')
    <div class="container mx-auto p-6">

            {{-- ✅ Message alert block --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <span class="text-success fw-bold">{{ session('success') }}</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Fix the following errors:</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

        <form id="studentForm" action="{{ route('studentadmits.store') }}" method="POST" enctype="multipart/form-data"
            class="space-y-6 bg-white p-6 rounded-lg shadow-md">
            @csrf

            {{-- Student Information --}}
            <h2 class="text-2xl font-bold mb-4 text-gray-700 border-b pb-2">Student Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div>
                    <label for="name" class="block font-medium mb-1">Name</label>
                    <input type="text" name="name" id="name"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200" required>
                </div>

                <div>
                    <label for="email" class="block font-medium mb-1">Email</label>
                    <input type="email" name="email" id="email"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200" required>
                </div>

                <div>
                    <label for="f_name" class="block font-medium mb-1">Father's Name</label>
                    <input type="text" name="f_name" id="f_name"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200" required>
                </div>

                <div>
                    <label for="m_name" class="block font-medium mb-1">Mother's Name</label>
                    <input type="text" name="m_name" id="m_name"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200" required>
                </div>

                {{-- Student Photo --}}
                <div class="flex flex-col items-center">
                    <label for="image" class="block font-medium mb-2">Student Passport Size</label>
                    <div
                        class="w-28 h-36 border border-gray-400 rounded overflow-hidden mb-2 flex items-center justify-center bg-gray-50">
                        <img id="photoPreview" class="w-full h-full object-cover"
                            src="https://via.placeholder.com/150x200?text=Photo" alt="Photo Preview">
                    </div>
                    <input type="file" name="image" id="photoInput" class="w-full text-sm" accept="image/*">
                </div>

                {{-- Student Signature --}}
                <div class="flex flex-col items-center">
                    <label for="image2" class="block font-medium mb-2">Student Signature</label>
                    <div
                        class="w-36 h-20 border border-gray-400 rounded overflow-hidden mb-2 flex items-center justify-center bg-gray-50">
                        <img id="signPreview" class="w-full h-full object-contain"
                            src="https://via.placeholder.com/200x100?text=Signature" alt="Signature Preview">
                    </div>
                    <input type="file" name="image2" id="signInput" class="w-full text-sm" accept="image/*">
                </div>

                <div>
                    <label for="phone" class="block font-medium mb-1">Phone</label>
                    <input type="text" name="phone" id="phone"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                </div>
                <div>
                    <label for="g_phone" class="block font-medium mb-1">Guardian Phone</label>
                    <input type="text" name="g_phone" id="g_phone"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                </div>

                <div>
                    <label for="c_gpa" class="block font-medium mb-1">Latest Result</label>
                    <input type="text" name="c_gpa" id="c_gpa"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2">
                </div>

                <div>
                    <label for="date" class="block font-medium mb-1">Date of Birth</label>
                    <input type="date" name="date" id="date"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                </div>

                <div>
                    <label for="n_id" class="block font-medium mb-1">National ID</label>
                    <input type="number" name="n_id" id="n_id"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2">
                </div>

                <div>
                    <label for="b_id" class="block font-medium mb-1">Birth Certificate ID</label>
                    <input type="number" name="b_id" id="b_id"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2">
                </div>

                {{-- Course --}}
                <div>
                    <label for="course" class="block font-medium mb-1">Course</label>
                    <select name="course_id" id="courseSelect" class="w-full border rounded p-2" required>
                        <option value="">Select Course</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
                {{-- batch --}}
                <div>
                    <label for="batch_id" class="block font-medium mb-1">Batch</label>
                    <select name="batch_id" id="batchSelect" class="w-full border rounded p-2" required>
                        <option value="">Select Batch</option>
                    </select>
                </div>

                  {{-- Gender --}}
            <div>
                <label for="batchSelect" class="block font-medium mb-1">Gender</label>
                <select name="gender" id="batchSelect" class="w-full border rounded p-2" required>
                    <option value="">Select Gender</option>
                
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                
                </select>
            </div>
            </div>


    </div>

    {{-- Present Address --}}
    <h2 class="text-2xl font-bold mt-6 mb-4 text-gray-700 border-b pb-2">Present Address</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <label for="present_division" class="block font-medium mb-1">Division</label>
            <select id="present_division" name="present_division"
                class="w-full border border-gray-300 rounded-lg px-3 py-2"></select>
        </div>
        <div>
            <label for="present_district" class="block font-medium mb-1">District</label>
            <select id="present_district" name="present_district"
                class="w-full border border-gray-300 rounded-lg px-3 py-2"></select>
        </div>
        <div>
            <label for="present_upazila" class="block font-medium mb-1">Upazila</label>
            <select id="present_upazila" name="present_upazila"
                class="w-full border border-gray-300 rounded-lg px-3 py-2"></select>
        </div>
        <div>
            <label for="present_village" class="block font-medium mb-1">Village</label>
            <input type="text" name="present_village" id="present_village"
                class="w-full border border-gray-300 rounded-lg px-3 py-2">
        </div>
        <div>
            <label for="present_post" class="block font-medium mb-1">Post</label>
            <input type="text" name="present_post" id="present_post"
                class="w-full border border-gray-300 rounded-lg px-3 py-2">
        </div>
        <div>
            <label for="present_post_code" class="block font-medium mb-1">Post Code</label>
            <input type="number" name="present_post_code" id="present_post_code"
                class="w-full border border-gray-300 rounded-lg px-3 py-2">
        </div>
    </div>

    {{-- Permanent Address --}}
    <h2 class="text-2xl font-bold mt-6 mb-4 text-gray-700 border-b pb-2">Permanent Address</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <label for="permanent_division" class="block font-medium mb-1">Division</label>
            <select id="permanent_division" name="permanent_division"
                class="w-full border border-gray-300 rounded-lg px-3 py-2"></select>
        </div>
        <div>
            <label for="permanent_district" class="block font-medium mb-1">District</label>
            <select id="permanent_district" name="permanent_district"
                class="w-full border border-gray-300 rounded-lg px-3 py-2"></select>
        </div>
        <div>
            <label for="permanent_upazila" class="block font-medium mb-1">Upazila</label>
            <select id="permanent_upazila" name="permanent_upazila"
                class="w-full border border-gray-300 rounded-lg px-3 py-2"></select>
        </div>
        <div>
            <label for="permanent_village" class="block font-medium mb-1">Village</label>
            <input type="text" name="permanent_village" id="permanent_village"
                class="w-full border border-gray-300 rounded-lg px-3 py-2">
        </div>
        <div>
            <label for="permanent_post" class="block font-medium mb-1">Post</label>
            <input type="text" name="permanent_post" id="permanent_post"
                class="w-full border border-gray-300 rounded-lg px-3 py-2">
        </div>
        <div>
            <label for="permanent_post_code" class="block font-medium mb-1">Post Code</label>
            <input type="number" name="permanent_post_code" id="permanent_post_code"
                class="w-full border border-gray-300 rounded-lg px-3 py-2">
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" id="submitBtn"
            class="bg-blue-600 text-white px-6 py-2 rounded-lg shadow hover:bg-blue-700 transition">Submit</button>
    </div>
    </form>
    </div>


   {{-- jQuery and Address JS --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
{{-- jQuery and JS --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    const bdLocations = @json($locations);

    $(document).ready(function(){

        // Disable double submit
        $('#studentForm').on('submit', function(){
            $('#submitBtn').prop('disabled', true).text('Submitting...');
        });

        // Image Preview
        function previewImage(inputSelector, previewSelector){
            $(inputSelector).change(function(event){
                const file = event.target.files[0];
                if(file){
                    const reader = new FileReader();
                    reader.onload = function(){ $(previewSelector).attr('src', reader.result); }
                    reader.readAsDataURL(file);
                }
            });
        }
        previewImage('#photoInput', '#photoPreview');
        previewImage('#signInput', '#signPreview');

        // Address population
        function populateDivisions(selector){
            const select = $(selector);
            select.html('<option value="">Select Division</option>');
            bdLocations.divisions.forEach(div => {
                select.append(`<option value="${div.name}">${div.name}</option>`);
            });
        }

        function populateDistricts(divisionSelector, districtSelector){
            const divisionName = $(divisionSelector).val();
            const districtSelect = $(districtSelector);
            districtSelect.html('<option value="">Select District</option>');
            if(!divisionName) return;
            const division = bdLocations.divisions.find(d => d.name === divisionName);
            division.districts.forEach(dist => {
                districtSelect.append(`<option value="${dist.name}">${dist.name}</option>`);
            });
        }

        function populateUpazilas(divisionSelector, districtSelector, upazilaSelector){
            const divisionName = $(divisionSelector).val();
            const districtName = $(districtSelector).val();
            const upazilaSelect = $(upazilaSelector);
            upazilaSelect.html('<option value="">Select Upazila</option>');
            if(!divisionName || !districtName) return;
            const division = bdLocations.divisions.find(d => d.name === divisionName);
            const district = division.districts.find(d => d.name === districtName);
            district.upazilas.forEach(upa => {
                const name = typeof upa === 'string' ? upa : upa.name;
                upazilaSelect.append(`<option value="${name}">${name}</option>`);
            });
        }

        // Present
        populateDivisions('#present_division');
        $('#present_division').change(function(){ populateDistricts('#present_division','#present_district'); $('#present_upazila').html('<option value="">Select Upazila</option>'); });
        $('#present_district').change(function(){ populateUpazilas('#present_division','#present_district','#present_upazila'); });

        // Permanent
        populateDivisions('#permanent_division');
        $('#permanent_division').change(function(){ populateDistricts('#permanent_division','#permanent_district'); $('#permanent_upazila').html('<option value="">Select Upazila</option>'); });
        $('#permanent_district').change(function(){ populateUpazilas('#permanent_division','#permanent_district','#permanent_upazila'); });

    
    });
</script>


    <script>
        $('#courseSelect').on('change', function() {
            let courseId = $(this).val();
            $('#batchSelect').html('<option value="">Loading...</option>');

            if (courseId) {
                $.ajax({
                    url: "{{ url('/admin/get-batches-by-course') }}/" + courseId,
                    type: 'GET',
                    success: function(data) {
                        $('#batchSelect').empty().append('<option value="">Select Batch</option>');
                        $.each(data, function(key, batch) {
                            $('#batchSelect').append('<option value="' + batch.id + '">' + batch
                                .name + '</option>');
                        });
                    }
                });
            } else {
                $('#batchSelect').html('<option value="">Select Batch</option>');
            }
        });
    </script>
@endsection
