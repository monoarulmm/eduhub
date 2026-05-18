<!-- Courses Start -->
<div id="courses" class="rs-courses sec-spacer py-5">
    <div class="container">
        <div class="sec-title mb-50 text-center">
            <h2 class="fw-bold text-uppercase text-primary" style="font-family: 'Vrinda', sans-serif;">
                আমাদের জনপ্রিয় কোর্সসমূহ
            </h2>
            <p class="text-muted">যে কোর্সগুলো আপনার ক্যারিয়ার উন্নতিতে সহায়ক হবে</p>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="rs-carousel owl-carousel" data-loop="true" data-items="4" data-margin="25"
                    data-autoplay="true" data-autoplay-timeout="5000" data-smart-speed="1000" data-dots="true"
                    data-nav="false" data-mobile-device="1" data-mobile-device-nav="false"
                    data-mobile-device-dots="true" data-ipad-device="3" data-ipad-device-nav="false"
                    data-ipad-device-dots="true" data-md-device="4" data-md-device-nav="false"
                    data-md-device-dots="true">

                    @forelse ($courses as $course)
                        <div class="course-item card border-0 shadow-sm rounded overflow-hidden">

                            <div class="course-img position-relative overflow-hidden bg-white d-flex align-items-center justify-content-center"
                                style="height: 230px;">

                                <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->name }}"
                                    class="img-fluid w-auto h-100" style="object-fit: contain;">

                                <a href="{{ route('courses.show', $course->id) }}"
                                    class="course-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center text-decoration-none">
                                    <span class="bistarito-btn text-white fw-bold">বিস্তারিত দেখুন</span>
                                </a>
                            </div>

                            <div class="course-body p-3">
                                <span class="badge bg-success mb-2">
                                    {{ $course->category ?? 'সাধারণ' }}
                                </span>
                                <h4 class="course-title mb-2">
                                    <a href="{{ route('courses.show', $course->id) }}"
                                        class="text-dark fw-semibold text-decoration-none">
                                        {{ $course->name }}
                                    </a>
                                </h4>
                                <p class="text-muted small mb-0">
                                    <i class="fas fa-clock me-1"></i>{{ $course->length ?? '' }}
                                    &nbsp;|&nbsp;
                                    <i class="fas fa-book me-1"></i>{{ $course->lesson ?? '' }} টি লেসন
                                </p>
                            </div>

                        </div>
                    @empty
                        <div class="text-center text-muted py-5">
                            <p>কোনো কোর্স পাওয়া যায়নি।</p>
                        </div>
                    @endforelse

                </div>
            </div>
        </div>
    </div>
</div>
<!-- Courses End -->

<style>
    .course-item {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 10px;
    }

    .course-item:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
    }

    .course-img img {
        transition: transform 0.4s ease;
    }

    .course-item:hover .course-img img {
        transform: scale(1.05);
    }

    .course-overlay {
        background: rgba(0, 0, 0, 0);
        transition: background 0.3s ease;
    }

    .course-item:hover .course-overlay {
        background: rgba(0, 0, 0, 0.45);
    }

    .bistarito-btn {
        opacity: 0;
        background: rgba(0, 0, 0, 0.55);
        padding: 8px 20px;
        border-radius: 30px;
        font-size: 15px;
        transition: opacity 0.3s ease, background 0.3s ease;
        pointer-events: none;
    }

    .course-item:hover .bistarito-btn {
        opacity: 1;
        pointer-events: auto;
        background: #198754;
    }
</style>
